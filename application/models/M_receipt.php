<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_receipt extends CI_Model{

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
            $salesRep = " AND R.SALESREPID=? ";
        }
        else{ $salesRep = ""; }
        
        if( $_POST['status'] == 'ALL' ){ $status = ""; }
        else { 
            // $arrayData[] = $_POST['status'] == 'RECEIVED' ? 1 : 0;
            // $status = " AND R.ISRECEIVED=? "; 

            if( $_POST['status'] == 'RECEIVED' ){ $status = " AND R.TOTALDEPOSITEDAMOUNT > 0 "; }
            else{ $status = " AND (R.TOTALDEPOSITEDAMOUNT = 0 or R.TOTALDEPOSITEDAMOUNT IS NULL) "; }
        }


        $sql = $this->db->query("SELECT R.ID, R.SALESREPID,  R.ORNO, R.RECEIPTDATE, R.PAYMENTTYPE, R.CHEQUENO, R.TOTALAMOUNT, R.TOTALEWTAMOUNT, R.TOTALNETAMOUNT, R.TOTALDEPOSITEDAMOUNT, R.ISRECEIVED, R.POSTED, R.POSTEDDATETIME, R.UPLOAD, R.DEPOSITEDDATE,
                C.CUSTOMERNAME,
                U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION, U.FLCHAR
            FROM receipt R
            INNER JOIN customers C ON C.ID = R.CUSTOMERID
            INNER JOIN users U ON U.ID = R.SALESREPID 
            WHERE  R.RECEIPTDATE BETWEEN ? AND ? 
            AND (R.ID=? OR R.ORNO LIKE ? OR C.CUSTOMERNAME LIKE ? OR U.NAME LIKE ?) 
            AND R.CANCELLED=0
            $salesRep
            $status
            ORDER BY R.RECEIPTDATE DESC, R.ID DESC ", $arrayData)->result();

        return $sql;

    }

    // public function List(){
        
    // }

    


    public function List_Customer_Invoice(){

        $sql = $this->db->query("SELECT I.ID, I.CSINO, I.DELIVERYDATE, I.TOTALAMOUNT, 

                (select SUM(D.NETAMOUNT) 
                    FROM receipt R 
                    INNER JOIN receiptdetails D ON D.RECEIPTID = R.ID 
                    WHERE R.CANCELLED=0 AND D.INVOICEID=I.ID AND D.CANCELLED=0 LIMIT 1) AS PAIDAMOUNT

            FROM invoicing I
            WHERE I.CUSTOMERID=? AND I.POSTED=1 
            ORDER BY  I.DELIVERYDATE DESC 
            LIMIT ? OFFSET ?", array( +
                $_POST['CUSTOMERID'],
                $_POST['LIMIT'],
                $_POST['ROW']
            ))->result();

        foreach ($sql as $key => $value) {
            $diff = date_diff( date_create(date('Y-m-d',strtotime($value->DELIVERYDATE))), date_create(date('Y-m-d', time())) );
            $value->AGING = $diff->format("%a");
        }

        return $sql;
    }


    public function List_Invoice_OR_Logs($INVOICEID){
    
        $sql = $this->db->query("SELECT R.ID, R.ORNO, R.RECEIPTDATE, R.PAYMENTTYPE, R.BANKNAME, R.CHEQUENO, R.CHEQUEDATETIME, RD.EWTAMOUNT, RD.NETAMOUNT, R.ISRECEIVED,
                U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION, U.FLCHAR
            FROM receipt R
            INNER JOIN receiptdetails RD ON RD.RECEIPTID = R.ID
            INNER JOIN users U ON U.ID = R.SALESREPID
            WHERE R.POSTED=1 AND RD.INVOICEID=? AND R.CANCELLED=0 AND RD.CANCELLED=0
            ORDER BY R.RECEIPTDATE DESC, R.ID DESC", array($INVOICEID))->result();

        return $sql;
    }


    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM receipt WHERE ID=? AND CANCELLED=0", array($ID))->row();

        if( $sql ){

            $sql->DETAILS = $this->db->query("SELECT D.ID, D.RECEIPTID, D.INVOICEID, D.INVOICENO, D.INVOICEDATE, D.INVOICEAMOUNT, D.AGING, D.EWTAMOUNT, D.PAYAMOUNT, D.NETAMOUNT, D.CANCELLED,
                    (select SUM(D1.NETAMOUNT) 
                        FROM receipt R1
                        INNER JOIN receiptdetails D1 ON D1.RECEIPTID = R1.ID 
                        WHERE R1.CANCELLED=0 AND D1.ID!= D.ID AND D1.INVOICEID= D.INVOICEID AND D1.CANCELLED=0 LIMIT 1) AS PAIDAMOUNT

                FROM receiptdetails D
                WHERE D.RECEIPTID=? AND D.CANCELLED=0",array($sql->ID))->result();

            $sql->CHEQUES = $this->db->query("SELECT * FROM receiptcheques WHERE RECEIPTID=? AND CANCELLED=0 ", array($sql->ID))->result();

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
        $this->form_validation->set_rules('ORNO','OR No','trim|required');
        $this->form_validation->set_rules('RECEIPTDATE','OR Date','trim|required');
        $this->form_validation->set_rules('PAYMENTTYPE','Payment Type','trim|required');
        $this->form_validation->set_rules('BANKNAME','BANKNAME','trim');
        $this->form_validation->set_rules('CHEQUENO','Cheque No','trim');
        $this->form_validation->set_rules('CHEQUEDATETIME','Cheque Date','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('TOTALAMOUNT','Total Amount','trim');
        $this->form_validation->set_rules('TOTALEWTAMOUNT','Total Ewt Amount','trim');
        $this->form_validation->set_rules('TOTALNETAMOUNT','Total Net Amount','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
        $this->form_validation->set_rules('POSTEDBY','Posted By','trim');
        $this->form_validation->set_rules('POSTEDDATETIME','Posted','trim');
        $this->form_validation->set_rules('DETAILS[]','DETAILS','trim');
        $this->form_validation->set_rules('CHEQUES[]','CHEQUES','trim');
        $this->form_validation->set_rules('REMOVE_DETAILS[]','REMOVED DETAILS','trim');


        if ( $this->form_validation->run() ) {   

            $FORM = array(
                'CUSTOMERID'        => $this->input->post('CUSTOMERID'),
                'SALESREPID'        => $this->input->post('SALESREPID'),
                'ORNO'              => $this->input->post('ORNO'),
                'RECEIPTDATE'       =>  date('Y-m-d H:i:s',strtotime($this->input->post('RECEIPTDATE'))),
                'PAYMENTTYPE'       => $this->input->post('PAYMENTTYPE'),
                'BANKNAME'          => $this->input->post('BANKNAME'),
                'CHEQUENO'          => $this->input->post('CHEQUENO'),
                'CHEQUEDATETIME'    => $this->input->post('CHEQUENO') ? date('Y-m-d H:i:s',strtotime($this->input->post('CHEQUEDATETIME'))) : null,
                'CHEQUEAMOUNT'      => $this->input->post('CHEQUEAMOUNT'),
                'TOTALAMOUNT'       => $this->input->post('TOTALAMOUNT'),
                'TOTALEWTAMOUNT'    => $this->input->post('TOTALEWTAMOUNT'),
                'TOTALNETAMOUNT'    => $this->input->post('TOTALNETAMOUNT'),
                'REMARKS'           => $this->input->post('REMARKS'),
                'POSTED'            => (Boolean)$this->input->post('POSTED'),
                'POSTEDBY'          => $this->input->post('POSTEDBY'),
                'POSTEDDATETIME'    => (Boolean)$this->input->post('POSTED') ? date('Y-m-d H:i:s',strtotime($this->input->post('POSTEDDATETIME'))) : NULL,
            );


            $sql = $this->db->query("SELECT ID, ORNO FROM receipt WHERE ID!=? AND CUSTOMERID=? AND ORNO=? AND CANCELLED=0",array(
                $this->input->post('ID'),
                $this->input->post('CUSTOMERID'),
                $this->input->post('ORNO')
            ))->row();

            if( $sql ){
                $data['ERROR'] = 'OR No.'.$sql->ORNO.' is already used by Official Receipt ID: '.$sql->ID;
            }
            else{

                if( $this->input->post('ID') > 0 ){
                    $FORM['ID'] = $this->input->post('ID');
                    $this->db->update('receipt', $FORM, array('ID' => $FORM['ID']));
                }
                else{
                    
                    $FORM['TOTALDEPOSITEDAMOUNT'] = 0;
                    $FORM['ISRECEIVED'] = 0;
                    $FORM['CANCELLED'] = 0;
                    $FORM['CREATEDBY'] = $this->session->ID;
                    $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());
    
                    $this->db->insert('receipt', $FORM);
    
                    $FORM['ID'] = $this->db->insert_id();
                }
    
                foreach ($this->input->post('REMOVE_DETAILS[]') as $key => $value) {
                    $this->db->update('receiptdetails', array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ),array('ID' => $value['ID'], 'CANCELLED' => 0));
                }
    
                foreach ($this->input->post('DETAILS[]') as $key => $value) {
    
                    $DETAIL = array(
                        'RECEIPTID'     => $FORM['ID'],
    
                        'INVOICEID'    => $value['INVOICEID'],
                        'INVOICENO'    => $value['INVOICENO'],
                        'INVOICEDATE'  => date('Y-m-d',strtotime($value['INVOICEDATE'])),
                        'INVOICEAMOUNT'=> $value['INVOICEAMOUNT'],
                        'AGING'        => $value['AGING'],
                        'PAIDAMOUNT'   => $value['PAIDAMOUNT'],
                        'EWTAMOUNT'    => $value['EWTAMOUNT'],
                        'PAYAMOUNT'    => $value['PAYAMOUNT'],
                        'NETAMOUNT'    => $value['NETAMOUNT'],
                        'CANCELLED'    => (Boolean)$value['CANCELLED'] ? 1 : 0,
                    );
                    
                    if( $value['ID'] > 0){
                        $this->db->update('receiptdetails', $DETAIL, array('ID' => $value['ID']));
                    }
                    else{

                        $DETAIL['CREATEDBY'] = $this->session->ID;
                        $DETAIL['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());                        
                        $this->db->insert('receiptdetails', $DETAIL);
                    }

                    // update status
                    $this->Invoice_Paid($value['INVOICEID']);
                }



                foreach ($this->input->post('CHEQUES[]') as $key => $value) {
    
                    $DETAIL = array(
                        'RECEIPTID'     => $FORM['ID'],    
                        'BANKNAME'      => $value['BANKNAME'],
                        'CHEQUENO'      => $value['CHEQUENO'],
                        'CHEQUEDATE'    => date('Y-m-d',strtotime($value['CHEQUEDATE'])),
                        'CHEQUEAMOUNT'  => $value['CHEQUEAMOUNT'],
                        'CANCELLED'     => (Boolean)$value['CANCELLED'] ? 1 : 0,
                    );
                    
                    if( $value['ID'] > 0){
                        $DETAIL['UPDATEDBY'] = $this->session->ID;
                        $DETAIL['UPDATEDDATETIME'] = date('Y-m-d H:i:s',time());    
                        
                        $this->db->update('receiptcheques', $DETAIL, array('ID' => $value['ID']));
                    }
                    else{
                        $DETAIL['CREATEDBY'] = $this->session->ID;
                        $DETAIL['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());                        
                        $this->db->insert('receiptcheques', $DETAIL);
                    }
                }
    
                $data['SUCCESS']['ID'] = $FORM['ID'];
            }
            

        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }


    public function Upload_File($RECEIPTID){

        $response = '';

        $webPath = 'uploads/receipt';
        if ( !is_dir($webPath) ) {

            $mkdirErrorArray = array();

            if(! @mkdir($webPath, 0777, $recursive = true)){
                $mkdirErrorArray = error_get_last();
                var_dump($mkdirErrorArray);
            }
        }

        $webPath = $webPath.'/'.$RECEIPTID;
        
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

            $this->db->update('receipt', array('UPLOAD' => $webPath), array('ID'=> $RECEIPTID));
            
            clearstatcache();

            $response = array('UPLOAD' => $webPath);             
        }

        return $response;
    }


    public function Submit_Deposited(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','required');
        $this->form_validation->set_rules('CHEQUEAMOUNT','Cheque Amount');
        $this->form_validation->set_rules('ISRECEIVED','Is Deposited');
        $this->form_validation->set_rules('DEPOSITEDDATE','Deposite Date');
        $this->form_validation->set_rules('CHEQUES[]','CHEQUES','trim');

        if ( $this->form_validation->run() ) {  

            $totalDeposited = 0;
            $depositedDate = NULL;
            $isReceived = (boolean)$this->input->post('ISRECEIVED');

            if( !is_null($this->input->post('DEPOSITEDDATE')) ){
                $totalDeposited = (float)$this->input->post('CHEQUEAMOUNT');
                $depositedDate = date('Y-m-d H:i:s',strtotime($this->input->post('DEPOSITEDDATE')));
            }

            foreach ($this->input->post('CHEQUES[]') as $key => $value) {
    
                if( (int)$value['ID'] > 0 ){

                    if( ! is_null($value['DEPOSITEDDATE']) ) {
                        $totalDeposited += (float)$value['CHEQUEAMOUNT'];
    
                        $this->db->update('receiptcheques', array(
                            'ISDEPOSITED'   => 1,
                            'DEPOSITEDDATE' => date('Y-m-d H:i:s',strtotime($value['DEPOSITEDDATE'])),
                            'CANCELLED'     => (Boolean)$value['CANCELLED'] ? 1 : 0
                        ), array('ID' => $value['ID']));
                    }  
                    else{
                        $this->db->update('receiptcheques', array(
                            'ISDEPOSITED'   => 0,
                            'DEPOSITEDDATE' => NULL,
                            'CANCELLED'     => (Boolean)$value['CANCELLED'] ? 1 : 0
                        ), array('ID' => $value['ID']));
                    }            
                }
                else{

                    $DETAIL = array(
                        'RECEIPTID'     => $value['RECEIPTID'],    
                        'BANKNAME'      => $value['BANKNAME'],
                        'CHEQUENO'      => $value['CHEQUENO'],
                        'CHEQUEDATE'    => date('Y-m-d',strtotime($value['CHEQUEDATE'])),
                        'CHEQUEAMOUNT'  => $value['CHEQUEAMOUNT'],
                        'CREATEDBY'     => $this->session->ID,
                        'CREATEDDATETIME' => date('Y-m-d H:i:s',time()),
                        'CANCELLED'       => 0
                    );

                    if( ! is_null($value['DEPOSITEDDATE']) ) {
                        $totalDeposited += (float)$value['CHEQUEAMOUNT'];
                        $DETAIL['ISDEPOSITED'] = 1;
                        $DETAIL['DEPOSITEDDATE'] = date('Y-m-d H:i:s',strtotime($value['DEPOSITEDDATE']));
                    }
                    else{
                        $DETAIL['ISDEPOSITED'] = 0;
                        $DETAIL['DEPOSITEDDATE'] = null;
                    }                    
                    
                    
                    $this->db->insert('receiptcheques', $DETAIL);
                }
            }



            $this->db->update('receipt',array(
                'ISRECEIVED'            => $isReceived,
                'CHEQUEAMOUNT'          => (float)$this->input->post('CHEQUEAMOUNT'),
                'TOTALDEPOSITEDAMOUNT'  => $totalDeposited,
                'DEPOSITEDDATE'         => $depositedDate,
            ), array('ID'=> $this->input->post('ID')));


            $data['SUCCESS']['ISRECEIVED'] = $isReceived ? 1 : 0;
            $data['SUCCESS']['TOTALDEPOSITEDAMOUNT'] = $totalDeposited;
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }


    public function Submit_Delete(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','required');

        if ( $this->form_validation->run() ) {   

            $sql = $this->db->query("SELECT ID, POSTED FROM receipt WHERE ID=? AND CANCELLED=0", array($this->input->post('ID')))->row();

            if( $sql ){
                if( $sql->POSTED  == 1){
                    $data['ERROR'] = 'Sorry, transaction is already posted.';
                }
                else{

                    $details = $this->db->query("SELECT INVOICEID FROM receiptdetails WHERE RECEIPTID=? AND CANCELLED=0", array($this->input->post('ID')))->result();


                    $this->db->update('receiptdetails',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('RECEIPTID'=> $this->input->post('ID'), 'CANCELLED' => 0));

                    $this->db->update('receipt',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('ID'=> $this->input->post('ID')));

                    // update status
                    foreach ($details as $key => $value) {
                        $this->Invoice_Paid($value->INVOICEID);
                    }
                }
            }
            else{
                $data['ERROR'] = 'Invalid Data.';
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }
   

    private function Invoice_Paid($INVOICEID){

        $sql = $this->db->query("SELECT I.ID, I.TOTALAMOUNT, 
                    (SELECT SUM(RD.NETAMOUNT) 
                        FROM receipt R
                        LEFT JOIN receiptdetails RD ON RD.RECEIPTID = R.ID
                        WHERE R.POSTED=1 AND RD.INVOICEID=I.ID AND RD.CANCELLED=0 LIMIT 1) AS PAIDAMOUNT

                FROM invoicing I
                WHERE I.ID=? AND I.CANCELLED=0 
                LIMIT 1",array($INVOICEID))->row();

        if( $sql ){
            $this->db->update('invoicing', array(
                'ISPAID' => $sql->TOTALAMOUNT == $sql->PAIDAMOUNT ? 1 : 0,
                'ISPARTIAL' => $sql->PAIDAMOUNT != 0 ? 1 : 0
            ),array('ID' => $sql->ID));
        }
    }


    
 

 





}
