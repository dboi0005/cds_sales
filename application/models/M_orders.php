<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_orders extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    } 

    public function Search(){

        $arrayData = array(
            date('Y-m-d',strtotime($_POST['dateFrom'])),  
            date('Y-m-d',strtotime($_POST['dateTo'])),
            $_POST['name'],  
            $_POST['name'],    
            '%'.$_POST['name'].'%',  
            '%'.$_POST['name'].'%'
        );

        if( $this->session->isSales ){
            $arrayData[] = $this->session->ID;
            $salesRep = " AND O.ORDEREDBY=? ";
        }
        else{ $salesRep = ""; }


        if( $_POST['invoiceFilter'] == 'INVOICE' ){
            // $invoiceFilter = " AND EXISTS (SELECT OD.ID FROM orderdetails OD 
            //                                 INNER JOIN stockoutdetails ST ON ST.SODID = OD.ID
            //                                 INNER JOIN invoicingdetails RD ON RD.STDID = ST.ID
            //                                 WHERE OD.HEADERID=O.ID AND OD.CANCELLED=0 AND RD.CANCELLED=0 LIMIT 1)";
			$invoiceFilter = " 	AND EXISTS (SELECT II.ID FROM invoicing II 
								INNER JOIN invoicingdetails DD ON DD.INVOICEID = II.ID
								WHERE DD.SOID=O.ID AND II.POSTED=1 AND II.CANCELLED=0 AND DD.CANCELLED=0 LIMIT 1)";
        }


        else if( $_POST['invoiceFilter'] == 'UNINVOICE' ){
            // $invoiceFilter = " AND NOT EXISTS (SELECT OD.ID FROM orderdetails OD 
            //                                 INNER JOIN invoicingdetails RD ON RD.ITEMID = OD.ITEMID AND RD.UNITID=OD.UNITID
            //                                 WHERE OD.HEADERID=O.ID AND RD.SOID=O.ID AND OD.CANCELLED=0 AND RD.CANCELLED=0 LIMIT 1)";

            $invoiceFilter = " 	AND NOT EXISTS (SELECT II.ID FROM invoicing II 
								INNER JOIN invoicingdetails DD ON DD.INVOICEID = II.ID
								WHERE DD.SOID=O.ID AND II.POSTED=1 AND II.CANCELLED=0 AND DD.CANCELLED=0 LIMIT 1)";
        }

        else if ($_POST['invoiceFilter'] == 'STOCKOUT') {
            $invoiceFilter = "
                AND EXISTS (
                    SELECT 1
                    FROM stockout ST
                    INNER JOIN stockoutdetails SD ON SD.HEADERID = ST.ID
                    WHERE SD.SOID = O.ID
                    AND ST.POSTED = 1
                    AND ST.CANCELLED = 0
                    AND SD.CANCELLED = 0
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM invoicing II
                    INNER JOIN invoicingdetails DD ON DD.INVOICEID = II.ID
                    WHERE II.POSTED = 1
                    AND II.CANCELLED = 0
                    AND DD.CANCELLED = 0
                    AND DD.STDID IN (
                        SELECT SD2.ID
                        FROM stockoutdetails SD2
                        WHERE SD2.SOID = O.ID
                    )
                )
                AND COALESCE(
                    (SELECT L.LOGSTATUS
                    FROM logs L
                    WHERE L.REFID = O.ID AND L.LOGSOURCE = 'SO'
                    ORDER BY L.LOGDATE DESC, L.ID DESC
                    LIMIT 1), ''
                ) = 'STOCK-OUT'
            ";
        }

        else if ($_POST['invoiceFilter'] == 'UNSTOCKOUT') {
            $invoiceFilter = "AND NOT EXISTS (
                    SELECT 1
                    FROM stockout ST
                    INNER JOIN stockoutdetails SD ON SD.HEADERID = ST.ID
                    WHERE SD.SOID = O.ID 
                    AND ST.POSTED = 1 
                    AND ST.CANCELLED = 0 
                    AND SD.CANCELLED = 0
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM invoicing II
                    INNER JOIN invoicingdetails DD ON DD.INVOICEID = II.ID
                    WHERE DD.SOID = O.ID 
                    AND II.POSTED = 1 
                    AND II.CANCELLED = 0 
                    AND DD.CANCELLED = 0
                )
                AND (
                    SELECT L.LOGSTATUS
                    FROM logs L 
                    WHERE L.REFID = O.ID AND L.LOGSOURCE='SO'
                    ORDER BY L.LOGDATE DESC, L.ID DESC LIMIT 1
                ) = 'POST ORDER'
            ";
        }


        else{
            $invoiceFilter = "";
        }
        
        $sql = $this->db->query("SELECT O.ID, O.ORDEREDBY, O.PONO, O.PODATE, O.TERMS, O.TARGETDELIVERY, O.TOTALVATAMOUNT, O.TOTALNETOFVAT, O.TOTALAMOUNT, O.ISCLOSED, O.POSTED, O.POSTEDDATETIME, O.UPLOAD,
                C.CUSTOMERNAME,
                U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION, U.FLCHAR,
                (SELECT L.LOGSTATUS FROM logs L WHERE L.REFID=O.ID AND L.LOGSOURCE='SO' ORDER BY L.LOGDATE DESC, L.ID DESC LIMIT 1 ) AS LOGSTATUS            
                    
            FROM orders O
            INNER JOIN customers C ON C.ID = O.CUSTOMERID
            INNER JOIN users U ON U.ID = O.ORDEREDBY 
            WHERE  O.PODATE BETWEEN ? AND ? 
            AND (O.ID=? OR O.PONO = ? OR C.CUSTOMERNAME LIKE ? OR U.NAME LIKE ?) 
            AND O.CANCELLED=0
            $salesRep
            $invoiceFilter
            ORDER BY O.PODATE DESC, O.ID DESC ", $arrayData)->result();

        return $sql;
    }

    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM orders WHERE ID=? AND CANCELLED=0", array($ID))->row();

        if( $sql ){

            $sql->DETAILS = $this->db->query("SELECT D.*,
                    I.ITEM_NAME,
                    U.CODE, U.UNIT
                FROM orderdetails D  
                INNER JOIN items I ON I.ID = D.ITEMID
                LEFT JOIN unit U ON U.ID = I.UNITID
                WHERE D.HEADERID=? AND D.CANCELLED=0 ",array($sql->ID))->result();

            $sql->LOGS = $this->db->query("SELECT L.*, 
                    U.NAME AS LOGNAME, U.AVATAR, U.DESIGNATION, U.FLCHAR
                FROM logs L
                INNER JOIN users U ON U.ID = L.LOGBY
                WHERE L.REFID=? AND L.LOGSOURCE='SO'
                ORDER BY L.LOGDATE DESC, L.ID DESC", $sql->ID)->result();

            $sql->REMOVE_DETAILS = array();
        }
        
        return $sql;
    }


    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim|required');
        $this->form_validation->set_rules('ORDEREDBY','Sales Rep','trim|required');
        $this->form_validation->set_rules('PONO','PO No','trim|required');
        $this->form_validation->set_rules('PODATE','Po Date','trim|required');
        $this->form_validation->set_rules('TERMS','Terms','trim|required');
        $this->form_validation->set_rules('TARGETDELIVERY','Target Delivery','trim|required');
        $this->form_validation->set_rules('TOTALVATAMOUNT','Total VAT Amount','trim');
        $this->form_validation->set_rules('TOTALNETOFVAT','Total Net of Vat','trim');
        $this->form_validation->set_rules('TOTALAMOUNT','Total Amount','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
        $this->form_validation->set_rules('POSTEDBY','Posted By','trim');
        $this->form_validation->set_rules('POSTEDDATETIME','Posted','trim');
        $this->form_validation->set_rules('DETAILS[]','DETAILS','trim');
        $this->form_validation->set_rules('REMOVE_DETAILS[]','REMOVED DETAILS','trim');


        if ( $this->form_validation->run() ) {   

            $FORM = array(
                'CUSTOMERID'        => $this->input->post('CUSTOMERID'),
                'ORDEREDBY'         => $this->input->post('ORDEREDBY'),
                'PONO'              => $this->input->post('PONO'),
                'PODATE'            =>  date('Y-m-d H:i:s',strtotime($this->input->post('PODATE'))),
                'TERMS'             => $this->input->post('TERMS'),
                'TARGETDELIVERY'    =>  date('Y-m-d H:i:s',strtotime($this->input->post('TARGETDELIVERY'))),
                'TOTALVATAMOUNT'    => $this->input->post('TOTALVATAMOUNT'),
                'TOTALNETOFVAT'     => $this->input->post('TOTALNETOFVAT'),
                'TOTALAMOUNT'       => $this->input->post('TOTALAMOUNT'),
                'REMARKS'           => $this->input->post('REMARKS'),
                'POSTED'            => (Boolean)$this->input->post('POSTED'),
                'POSTEDBY'          => $this->input->post('POSTEDBY'),
                'POSTEDDATETIME'    => (Boolean)$this->input->post('POSTED') ? date('Y-m-d H:i:s',strtotime($this->input->post('POSTEDDATETIME'))) : NULL,
            );


            $sql = $this->db->query("SELECT ID, PONO FROM orders WHERE ID!=? AND CUSTOMERID=? AND PONO=? AND PONO!='0' AND CANCELLED=0",array(
                $this->input->post('ID'),
                $this->input->post('CUSTOMERID'),
                $this->input->post('PONO')
            ))->row();

            if( $sql ){
                $data['ERROR'] = 'PO No.'.$sql->PONO.' is already used by Sales Order ID: '.$sql->ID;
            }
            else{

                if( $this->input->post('ID') > 0 ){
                    $FORM['ID'] = $this->input->post('ID');
                    $this->db->update('orders', $FORM, array('ID' => $FORM['ID']));
                }
                else{                    
                    
                    $FORM['ISCLOSED'] = 0;
                    $FORM['CANCELLED'] = 0;
                    $FORM['CREATEDBY'] = $this->session->ID;
                    $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());
    
                    $this->db->insert('orders', $FORM);
    
                    $FORM['ID'] = $this->db->insert_id();
                }
    
                foreach ($this->input->post('REMOVE_DETAILS[]') as $key => $value) {
                    $this->db->update('orderdetails', array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ),array('ID' => $value['ID'], 'CANCELLED' => 0));
                }
    
                foreach ($this->input->post('DETAILS[]') as $key => $value) {
    
                    $DETAIL = array(
                        'HEADERID'     => $FORM['ID'],
                        'ITEMID'        => $value['ITEMID'],
                        'QUANTITY'      => $value['QUANTITY'],
                        'PRICE'         => $value['PRICE'],
                        'VAT'           => (Boolean)$value['VAT'],
                        'NETOFVAT'      => $value['NETOFVAT'],
                        'VATAMOUNT'     => $value['VATAMOUNT'],
                        'AMOUNT'        => $value['AMOUNT'],
                        'CANCELLED'     => (Boolean)$value['CANCELLED'] ? 1 : 0,
                    );
                    
                    if( $value['ID'] > 0){
                        $this->db->update('orderdetails', $DETAIL, array('ID' => $value['ID']));
                    }
                    else{                        

						$sqlD = $this->db->query("SELECT ID FROM orderdetails WHERE HEADERID=? AND ITEMID=? AND QUANTITY=? AND CANCELLED=0", array(
							$FORM['ID'],
							$value['ITEMID'],
							$value['QUANTITY']
						))->row();

						if( ! $sqlD ){
							$DETAIL['ISOUT'] = 0;
							$this->db->insert('orderdetails', $DETAIL);
						}

                    }
                }
    
                $data['SUCCESS']['ID'] = $FORM['ID'];
            }            

        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }


    public function Upload_File($INVOICEID){

        $response = '';

        $webPath = 'uploads/salesorder';
        if ( !is_dir($webPath) ) {

            $mkdirErrorArray = array();

            if(! @mkdir($webPath, 0777, $recursive = true)){
                $mkdirErrorArray = error_get_last();
                var_dump($mkdirErrorArray);
            }
        }

        $webPath = $webPath.'/'.$INVOICEID;
        
        if ( !is_dir($webPath) ) {

            $mkdirErrorArray = array();

            if(! @mkdir($webPath, 0777, $recursive = true)){
                $mkdirErrorArray = error_get_last();
                var_dump($mkdirErrorArray);
            }
        }

        $webPath = $webPath.'/';

        $config['upload_path'] = $webPath;
        $config['allowed_types'] = '*';
        $config['overwrite'] = FALSE;
        $config['remove_spaces'] = TRUE;
        $config['max_size'] = 6000;

        $fileName = str_replace(array('Ñ','ñ',),'N', $_FILES["file"]['name']);

        $config['file_name'] = $fileName;


        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ( ! $this->upload->do_upload('file')) {
            $response = $this->upload->display_errors(' ',' ');
        }
        else {

            $data = $this->upload->data();

            $webPath = $webPath.$data['file_name'];

            $this->db->update('orders', array('UPLOAD' => $webPath), array('ID'=> $INVOICEID));
            
            clearstatcache();

            $response = array('UPLOAD' => $webPath);          
        }

        return $response;
    }


    public function Submit_Delete(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {   

            $sql = $this->db->query("SELECT ID, POSTED FROM orders WHERE ID=? AND CANCELLED=0", array($this->input->post('ID')))->row();

            if( $sql ){
                if( $sql->POSTED  == 1){
                    $data['ERROR'] = 'Sorry, transaction is already posted.';
                }
                else{

                    $this->db->update('orderdetails',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('HEADERID'=> $this->input->post('ID'), 'CANCELLED' => 0));

                    $this->db->update('orders',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('ID'=> $this->input->post('ID')));
                }
            }
            else{
                $data['ERROR'] = 'Invalid Data.';
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

    
    public function Is_Available_Unpost($ID){

        $sql = $this->db->query("SELECT GROUP_CONCAT(S.ID) AS CAPTIONS
            FROM stockout S
            WHERE S.CANCELLED=0  AND EXISTS( SELECT SD.ID FROM stockoutdetails SD WHERE SD.HEADERID=S.ID AND SD.SOID=? AND SD.CANCELLED=0)
            LIMIT 1", array($ID))->row();

        if( $sql ){
            if( $sql->CAPTIONS){
                return array('MSG' => 'Sorry, Stock Out# '. $sql->CAPTIONS .' is already used this order.');
            }
            else{
                return array('MSG' => '');
            }
        }
        else{
            return array('MSG' => '');
        }

    }
 
}
