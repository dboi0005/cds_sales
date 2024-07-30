<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_invoicing extends CI_Model{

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
            '%'.$_POST['name'].'%',  
            '%'.$_POST['name'].'%',  
            '%'.$_POST['name'].'%'
        );

        if( $this->session->isSales ){
            $arrayData[] = $this->session->ID;
            $salesRep = " AND I.SALESREPID=? ";
        }
        else{ $salesRep = ""; }
        
        if( $_POST['status'] == 'ALL' ){ $status = ""; }
        else { 
            $arrayData[] = $_POST['status'] == 'PAID' ? 1 : 0;
            $status = " AND I.ISPAID=? "; 
        }


        $sql = $this->db->query("SELECT I.ID, I.CSINO, I.DELIVERYDATE, I.TOTALVATAMOUNT, I.TOTALNETOFVAT, I.TOTALAMOUNT, I.ISPAID, I.ISPARTIAL, I.POSTED, I.POSTEDDATETIME, I.UPLOAD,
                C.CUSTOMERNAME,
                U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION, U.FLCHAR,
                (SELECT SUM(RD.NETAMOUNT) 
                    FROM receipt R
                    LEFT JOIN receiptdetails RD ON RD.RECEIPTID = R.ID
                    WHERE R.POSTED=1 AND RD.INVOICEID=I.ID AND RD.CANCELLED=0  LIMIT 1) AS PAIDAMOUNT
                    
            FROM invoicing I
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            INNER JOIN users U ON U.ID = I.SALESREPID 
            WHERE  I.DELIVERYDATE BETWEEN ? AND ? 
            AND (I.ID=? OR I.CSINO LIKE ? OR C.CUSTOMERNAME LIKE ? OR U.NAME LIKE ?) 
            AND I.CANCELLED=0
            $salesRep
            $status
            ORDER BY I.DELIVERYDATE DESC, I.ID DESC ", $arrayData)->result();

        return $sql;
    }


    // public function List(){

    // }


    public function List_Customer_SO(){

        $sql = $this->db->query("SELECT O.ID AS SOID, O.PONO,
                D.ITEMID, D.PRICE, D.VAT,
                SD.ID AS STDID, SD.QUANTITY,
                S.ID AS STID, S.STOCKDATE,
                I.ITEM_NAME,
                U.UNIT, U.CODE,
                (select SUM(ID.QUANTITY) FROM invoicingdetails ID WHERE ID.STID=S.ID AND ID.STDID=SD.ID AND ID.CANCELLED=0 LIMIT 1) AS INVOICE_QTY

            FROM orders O 
            INNER JOIN orderdetails D ON D.HEADERID = O.ID
            INNER JOIN stockoutdetails SD ON SD.SODID = D.ID
            INNER JOIN stockout S ON S.ID = SD.HEADERID
            INNER JOIN items I ON I.ID = D.ITEMID
            LEFT JOIN unit U ON U.ID = I.UNITID 
            WHERE O.CUSTOMERID=? AND S.SALESREPID=? AND S.POSTED=1 AND SD.CANCELLED=0
            ORDER BY  O.ID DESC 
            LIMIT ? OFFSET ?", array(
                $_POST['CUSTOMERID'],
                $_POST['SALESREPID'],
                $_POST['LIMIT'],
                $_POST['ROW']
            ))->result();

        return $sql;
    }


    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM invoicing WHERE ID=? AND CANCELLED=0", array($ID))->row();

        if( $sql ){

            $sql->DETAILS = $this->db->query("SELECT D.ID, D.INVOICEID, D.SOID, D.STID, D.STDID, D.ITEMID, D.QUANTITY, D.STOCKOUTQUANTITY, D.PRICE, D.VAT, D.NETOFVAT, D.VATAMOUNT, D.AMOUNT ,
                    I.ITEM_NAME,
                    U.UNIT, U.CODE,
                    (select SUM(ID.QUANTITY) FROM invoicingdetails ID WHERE ID.ID!= D.ID AND ID.SOID=D.SOID AND ID.STID=D.STID AND ID.STDID=D.STDID AND ID.CANCELLED=0 LIMIT 1) AS INVOICEQUANTITY

                FROM invoicingdetails D 
                LEFT JOIN items I ON I.ID = D.ITEMID
                LEFT JOIN unit U ON U.ID = I.UNITID
                WHERE D.INVOICEID=? AND D.CANCELLED=0",array($sql->ID))->result();

            $sql->REMOVE_DETAILS = array();
        }
        
        return $sql;
    }


    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim|required');
        $this->form_validation->set_rules('SALESREPID','Invoice Sales Rep','trim|required');
        $this->form_validation->set_rules('SOURCETYPE','Source Type','trim|required');
        $this->form_validation->set_rules('CSINO','CSI No','trim|required');
        $this->form_validation->set_rules('DELIVERYDATE','Delivery Date','trim|required');
        $this->form_validation->set_rules('TERMS','Terms','trim|required');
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
                'SALESREPID'        => $this->input->post('SALESREPID'),
                'SOURCETYPE'        => $this->input->post('SOURCETYPE'),
                'CSINO'             => $this->input->post('CSINO'),
                'DELIVERYDATE'      =>  date('Y-m-d H:i:s',strtotime($this->input->post('DELIVERYDATE'))),
                'TERMS'             => $this->input->post('TERMS'),
                'TOTALVATAMOUNT'    => $this->input->post('TOTALVATAMOUNT'),
                'TOTALNETOFVAT'     => $this->input->post('TOTALNETOFVAT'),
                'TOTALAMOUNT'       => $this->input->post('TOTALAMOUNT'),
                'REMARKS'           => $this->input->post('REMARKS'),
                'POSTED'            => (Boolean)$this->input->post('POSTED'),
                'POSTEDBY'          => $this->input->post('POSTEDBY'),
                'POSTEDDATETIME'    => (Boolean)$this->input->post('POSTED') ? date('Y-m-d H:i:s',strtotime($this->input->post('POSTEDDATETIME'))) : NULL,
            );


            $sql = $this->db->query("SELECT ID, CSINO FROM invoicing WHERE ID!=? AND CSINO=? AND CANCELLED=0",array(
                $this->input->post('ID'),
                $this->input->post('CSINO')
            ))->row();

            if( $sql ){
                $data['ERROR'] = 'Sales Invoice No.'.$sql->CSINO.' is already used by Invoice ID: '.$sql->ID;
            }
            else{

                if( $this->input->post('ID') > 0 ){
                    $FORM['ID'] = $this->input->post('ID');
                    $this->db->update('invoicing', $FORM, array('ID' => $FORM['ID']));
                }
                else{
                    
                    $FORM['ISPAID'] = 0;
                    $FORM['ISPARTIAL'] = 0;
                    $FORM['CANCELLED'] = 0;
                    $FORM['CREATEDBY'] = $this->session->ID;
                    $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());
    
                    $this->db->insert('invoicing', $FORM);
    
                    $FORM['ID'] = $this->db->insert_id();
                }
    
                foreach ($this->input->post('REMOVE_DETAILS[]') as $key => $value) {
                    $this->db->update('invoicingdetails', array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ),array('ID' => $value['ID'], 'CANCELLED' => 0));
                }
    
                foreach ($this->input->post('DETAILS[]') as $key => $value) {
    
                    $DETAIL = array(
                        'INVOICEID'     => $FORM['ID'],    
                        'SOID'          => $value['SOID'],
                        'STID'          => $value['STID'],
                        'STDID'         => $value['STDID'],
                        'ITEMID'        => $value['ITEMID'],
                        'STOCKOUTQUANTITY'  => $value['STOCKOUTQUANTITY'],
                        'INVOICEQUANTITY'   => $value['INVOICEQUANTITY'],
                        'QUANTITY'      => $value['QUANTITY'],
                        'PRICE'         => $value['PRICE'],
                        'VAT'           => (Boolean)$value['VAT'],
                        'NETOFVAT'      => $value['NETOFVAT'],
                        'VATAMOUNT'     => $value['VATAMOUNT'],
                        'AMOUNT'        => $value['AMOUNT'],
                        'CANCELLED'     => (Boolean)$value['CANCELLED'] ? 1 : 0,
                    );
                    
                    if( $value['ID'] > 0){
                        $this->db->update('invoicingdetails', $DETAIL, array('ID' => $value['ID']));
                    }
                    else{
                        $this->db->insert('invoicingdetails', $DETAIL);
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

        $webPath = 'uploads/invoice';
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

            $this->db->update('invoicing', array('UPLOAD' => $webPath), array('ID'=> $INVOICEID));
            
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

            $sql = $this->db->query("SELECT ID, POSTED FROM invoicing WHERE ID=? AND CANCELLED=0", array($this->input->post('ID')))->row();

            if( $sql ){
                if( $sql->POSTED  == 1){
                    $data['ERROR'] = 'Sorry, transaction is already posted.';
                }
                else{

					$so = $this->db->query("SELECT SOID FROM invoicingdetails WHERE INVOICEID=? AND SOID > 0 AND CANCELLED=0 GROUP BY SOID ", array($this->input->post('ID')))->result();
					
					$this->load->model('M_logs');
					foreach ($so as $key => $value) {
						$this->M_logs->Direct_Log_Form($value->SOID, 'SO', $this->session->ID, 'UPDATE INVOICE');
					}

                    $this->db->update('invoicingdetails',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('INVOICEID'=> $this->input->post('ID'), 'CANCELLED' => 0));

                    $this->db->update('invoicing',array(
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


    public function Pending_Invoice_Items(){

		$data = array();

		$sql = $this->db->query("SELECT O.ID, OD.ITEMID, O.PONO, O.PODATE, 
                C.ACRONYM, C.CUSTOMERNAME,
                I.ITEM_NAME, U.UNIT, U.CODE,
                OD.QUANTITY, OD.AMOUNT AS AMOUNT,
				SUM(SD.QUANTITY) AS STOCK_QTY,
				(select SUM(ID.QUANTITY) FROM invoicingdetails ID WHERE ID.SOID=O.ID AND ID.ITEMID=OD.ITEMID AND ID.CANCELLED=0 LIMIT 1) AS INVOICE_QTY,
                (select SUM(ID.AMOUNT) FROM invoicingdetails ID WHERE ID.SOID=O.ID AND ID.ITEMID=OD.ITEMID AND ID.CANCELLED=0 LIMIT 1) AS INVOICE_AMOUNT

            FROM orders O 
            INNER JOIN customers C ON C.ID = O.CUSTOMERID
            INNER JOIN orderdetails OD ON OD.HEADERID = O.ID 
            INNER JOIN items I ON I.ID = OD.ITEMID
            LEFT JOIN unit U ON U.ID = I.UNITID 
			LEFT JOIN stockoutdetails SD ON SD.SODID = OD.ID AND SD.CANCELLED=0
			INNER JOIN stockout S ON S.ID = SD.HEADERID AND S.POSTED=1
            WHERE O.POSTED=1 AND O.PODATE BETWEEN ? AND ? AND OD.CANCELLED=0 
            
            GROUP BY OD.ID, OD.ITEMID
            ORDER BY O.PODATE DESC",array(
                date('Y-m-d',strtotime($_POST['dateFrom'])),  
                date('Y-m-d',strtotime($_POST['dateTo'])),
            ))->result();

		foreach ($sql as $key => $value) {

            if( $value->QUANTITY != $value->INVOICE_QTY){
                $data[] = $value;
            }
        }
		
		return $data;


       

        // $sql = $this->db->query("SELECT O.ID, OD.ITEMID, O.PONO, O.PODATE, 
        //         C.ACRONYM, C.CUSTOMERNAME,
        //         I.ITEM_NAME, U.UNIT, U.CODE,
        //         sum(OD.QUANTITY) AS QUANTITY, SUM(OD.AMOUNT) AS AMOUNT
        //     FROM orders O 
        //     INNER JOIN customers C ON C.ID = O.CUSTOMERID
        //     INNER JOIN orderdetails OD ON OD.HEADERID = O.ID 
        //     INNER JOIN items I ON I.ID = OD.ITEMID
        //     LEFT JOIN unit U ON U.ID = I.UNITID 
        //     WHERE O.POSTED=1 AND O.PODATE BETWEEN ? AND ? AND OD.CANCELLED=0 
        //     AND NOT EXISTS(SELECT ID.ID FROM invoicingdetails ID WHERE ID.SOID=O.ID AND ID.ITEMID=OD.ITEMID AND ID.CANCELLED=0 ) 
        //     GROUP BY OD.ID, OD.ITEMID
        //     ORDER BY O.PODATE DESC",array(
        //         date('Y-m-d',strtotime($_POST['dateFrom'])),  
        //         date('Y-m-d',strtotime($_POST['dateTo'])),
        //     ))->result();

        // foreach ($sql as $key => $value) {
        //     $value->INVOICE_QTY = 0;
        //     $value->INVOICE_AMOUNT = 0;

        //     $data[] = $value;
        // }

        // $sql1 = $this->db->query("SELECT O.ID, OD.ITEMID, O.PONO, O.PODATE, 
        //         C.ACRONYM, C.CUSTOMERNAME,
        //         I.ITEM_NAME, U.UNIT, U.CODE,
        //         sum(OD.QUANTITY) AS QUANTITY, SUM(OD.AMOUNT) AS AMOUNT,

        //         (select SUM(ID.QUANTITY) FROM invoicingdetails ID WHERE ID.SOID=O.ID AND ID.ITEMID=OD.ITEMID AND ID.CANCELLED=0 LIMIT 1) AS INVOICE_QTY,
        //         (select SUM(ID.AMOUNT) FROM invoicingdetails ID WHERE ID.SOID=O.ID AND ID.ITEMID=OD.ITEMID AND ID.CANCELLED=0 LIMIT 1) AS INVOICE_AMOUNT

        //     FROM orders O 
        //     INNER JOIN customers C ON C.ID = O.CUSTOMERID
        //     INNER JOIN orderdetails OD ON OD.HEADERID = O.ID 
        //     INNER JOIN items I ON I.ID = OD.ITEMID
        //     LEFT JOIN unit U ON U.ID = I.UNITID 
        //     WHERE O.POSTED=1 AND O.PODATE BETWEEN ? AND ? AND OD.CANCELLED=0 
        //     AND EXISTS(SELECT ID.ID FROM invoicingdetails ID WHERE ID.SOID=O.ID AND ID.ITEMID=OD.ITEMID AND ID.CANCELLED=0 ) 
        //     GROUP BY OD.ID, OD.ITEMID
        //     ORDER BY O.PODATE DESC",array(
        //         date('Y-m-d',strtotime($_POST['dateFrom'])),  
        //         date('Y-m-d',strtotime($_POST['dateTo'])),
        //     ))->result();

        // foreach ($sql1 as $key => $value) {

        //     // only incomplete invoice
        //     if( $value->QUANTITY != $value->INVOICE_QTY){
        //         $data[] = $value;
        //     }
        // }

        // return $data;        
    }


	
}
