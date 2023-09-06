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
            $arrayData[] = $_POST['status'] == 'RECEIVED' ? 1 : 0;
            $status = " AND R.ISRECEIVED=? "; 
        }


        $sql = $this->db->query("SELECT R.ID, R.SALESREPID,  R.ORNO, R.RECEIPTDATE, R.PAYMENTTYPE, R.CHEQUENO, R.TOTALAMOUNT, R.TOTALEWTAMOUNT, R.TOTALNETAMOUNT, R.ISRECEIVED, R.POSTED, R.POSTEDDATETIME, R.UPLOAD,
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

    public function List(){

        
    }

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


    public function Submit_Delete(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');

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

    // ================================ below is deprecated
    

    // receipt saving
    public function Submit_Receipt(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array());  
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim'); 
        $this->form_validation->set_rules('RECEIPTDATE','Receipt Date','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
        $this->form_validation->set_rules('ORNO','OR No','trim');
        $this->form_validation->set_rules('CHEQUE','Cheque','trim');
        $this->form_validation->set_rules('CHEQUENO','Cheque No','trim');
        $this->form_validation->set_rules('CHEQUEDATETIME','Cheque Date','trim');
        $this->form_validation->set_rules('BANKID','Bank ID','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('SUBTOTAL','Sub Total','trim');
        $this->form_validation->set_rules('EWT','EWT','trim');
        $this->form_validation->set_rules('NETAMOUNT','Net Amount','trim');
        $this->form_validation->set_rules('CANCELLED','Cancelled','trim'); 

        if ( $this->form_validation->run() ) {  

            if(isset($_FILES['file']['name'])){  
                $array = explode('.', $_FILES['file']['name']); 
                $extension = end($array);

                $file_name = basename($_FILES['file']['tmp_name']);
                $file_name = str_replace('.tmp','',$file_name); 

                $config['upload_path']   = 'uploads';
                $config['allowed_types'] = 'jpg|jpeg|png|pdf|xlsx';
                $config['max_size']      = 10000;
                $config['file_name']     = $file_name .'.'. $extension;

                $this->load->library('upload',$config);
                if($this->upload->do_upload('file')){
                    $uploadData = $this->upload->data();
                }
            } 
            else{
                $uploadData = array(); 
            } 

            $FORM = array(
                'CUSTOMERID'     => $this->input->post('CUSTOMERID'),
                'RECEIPTDATE'    => $this->input->post('RECEIPTDATE'), 
                'POSTED'         => (Boolean)$this->input->post('POSTED'),
                'ORNO'           => $this->input->post('ORNO'),
                'REMARKS'        => $this->input->post('REMARKS'), 
                'TOTAL'          => $this->input->post('TOTAL'), 
                'EWTTOTAL'       => $this->input->post('EWTTOTAL'),
                'NETAMOUNT'      => $this->input->post('NETAMOUNT'),
                'CANCELLED'      => (Boolean)$this->input->post('CANCELLED')  
            );

            // identify if there is image in upload file
            if ($uploadData) {
                $FORM['UPLOAD'] = 'uploads/' . $file_name .'.'. $extension;
            }

            // for posted
            if ( $this->input->post('POSTED') == "true"){ 
                $FORM['POSTED'] = 1;
                $FORM['POSTEDBY'] = $this->session->ID;
                $FORM['POSTEDDATETIME'] = date('Y-m-d H:i:s', time()); 
            }
            else{ 
                $FORM['POSTED'] = 0;
                $FORM['POSTEDBY'] = null;
                $FORM['POSTEDDATETIME'] = null; 
            }

            // for cheque
            if ( $this->input->post('CHEQUE') == "true"){ 
                $FORM['CHEQUE']         = 1;
                $FORM['CHEQUENO']       = $this->input->post('CHEQUENO');
                $FORM['CHEQUEDATETIME'] = $this->input->post('CHEQUEDATETIME');
                $FORM['BANKID']         = $this->input->post('BANKID');
            }
            else{
                $FORM['CHEQUE'] = 0;
            }

            // for cancelled
            if ( $this->input->post('CANCELLED') == "true"){ 
                $FORM['CANCELLED'] = 1;
                $FORM['CANCELLEDBY'] = $this->session->ID;
                $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{
                $FORM['CANCELLED'] = 0;
            }
            
            // execute update or create
            if( $this->input->post('ID') > 0 ){

                // execute update
                $FORM['UPDATEDBY']       = $this->session->ID; 
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('receipt',$FORM, array( 
                    'ID' => $this->input->post('ID')
                ));

                if ( $this->input->post('POSTED') == "true"){
                    $this->Send_Push_Notification_Update(
                        $this->input->post('CUSTOMERID'),
                        $this->input->post('ORNO'),
                        $this->input->post('EWTTOTAL'),
                        $this->input->post('NETAMOUNT'),
                        $this->input->post('ID')
                    );
                } 
            }
            else{

                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('receipt', $FORM);
                $data['ID'] = $this->db->insert_id();

                if ( $this->input->post('POSTED') == "true"){
                    $this->Send_Push_Notification_New(
                        $this->input->post('CUSTOMERID'),
                        $this->input->post('ORNO'),
                        $this->input->post('EWTTOTAL'),
                        $this->input->post('NETAMOUNT'),
                        $data['ID']
                    );
                }
            }

            // for receiptdetail
            foreach ( json_decode($this->input->post('DETAILS') ) as $value) {
 
                if ( $value->ID == 0 ) {

                    // for new save and additional orders
                    $this->db->insert('receiptdetails', array(
                        'RECEIPTID'    => ( isset($data['ID']) ? $data['ID'] : $_POST['ID'] ),
                        'CUSTOMERID'   => $this->input->post('CUSTOMERID'),
                        'INVOICEID'    => $value->INVOICEID,
                        'CSINO'        => $value->CSINO,
                        'DELIVERYDATE' => $value->DELIVERYDATE,
                        'NOOFDAYS'     => $value->NOOFDAYS,
                        'AMOUNT'       => $value->AMOUNT,
                        'PAY'          => $value->PAY,
                        'EWT'          => $value->EWT,
                        'SUBTOTAL'     => $value->SUBTOTAL,
                        'CANCELLED'    => 0
                    ));
                }
                else{

                    // update only
                    $this->db->update('receiptdetails', array(
                        'RECEIPTID'    => $_POST['ID'],
                        'INVOICEID'    => $value->INVOICEID,
                        'CSINO'        => $value->CSINO,
                        'DELIVERYDATE' => $value->DELIVERYDATE,
                        'NOOFDAYS'     => $value->NOOFDAYS,
                        'AMOUNT'       => $value->AMOUNT,
                        'PAY'          => $value->PAY,
                        'EWT'          => $value->EWT,
                        'SUBTOTAL'     => $value->SUBTOTAL

                    ), array('ID' => $value->ID ));

                }
            }

            // cancelled the remove item
            if($this->input->post('ID') > 0){
                if(json_decode($this->input->post('REMOVEITEM')) != null) { 
                    foreach ( json_decode($this->input->post('REMOVEITEM')) as $value){
                        $this->db->update('receiptdetails', array(
                            'CANCELLED'         => 1,
                            'CANCELLEDBY'       => $this->session->ID,
                            'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            } 

            if( $this->input->post('POSTED') == "true" ){

                $customername = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                    $this->input->post('CUSTOMERID')
                ))->result();

                // users with active on invoicing
                $msg_priviledge = $this->db->query('SELECT ID, NAME, MOBILENO FROM users WHERE MSGRECEIPT=1 AND CANCELLED=0')->result();
                foreach ($msg_priviledge as $key => $value){

                    // execute sms to sales 
                    $msgmobileno = $value->MOBILENO;
                    $msgmobileno = preg_replace('/\D/', '', $msgmobileno);
                    $date        = new DateTime();

                    if( strlen($msgmobileno) == 11){

                        $sms = array(
                            'CLIENT'        => "Sales Management System",
                            'TITLE'         => "New Receipt" . "-" . $date->format("Y-m-d H:i:s.v"),
                            'HEADERID'      => $this->input->post('ID'),
                            'MOBILENO'      => $msgmobileno, 
                            'BODY'          => "You have received a new receipt." .
                                               "\n\nRECEIPT REFERENCE" .
                                               "\n Customer:" . $customername[0]->CUSTOMERNAME .
                                               "\n OR No.:" . $this->input->post('ORNO') . 
                                               "\n EWT:" . $this->input->post('EWTTOTAL') .
                                               "\n Net Amount:" . $this->input->post('NETAMOUNT'),
                            'DATETOPROCESS' => $date->format("Y-m-d H:i:s.v"),
                            'DATECREATED'   => $date->format("Y-m-d H:i:s.v"),
                            'STATUS'        => 'QUEUE',
                            'PRIORITYLEVEL' => 2
                        );

                        $options = array(
                            'http' => array(
                                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                                'method'  => 'POST',
                                'content' => http_build_query($sms)
                            )
                        ); 

                        if( @fsockopen("www.example.com",80) ){

                            $url = 'http://sms.solarestech.com/api/insert';

                            $context  = stream_context_create($options);
                            $result = file_get_contents($url, false, $context);

                            // if ($result === FALSE) { 
                            //     return false;
                            // }
                            // else{  
                            //     return true;
                            // }
                        }
                    }else{
                        // return false;
                    }

                }

            } 


        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

    // firebase send push notification
    public function Send_Push_Notification_New($CUSTOMERID,$ORNO,$EWT,$NETAMOUNT,$NEWID){ 

        // get the user token list from all devices logged in based on MSGRECEIPT=1
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGRECEIPT=1 AND UT.CANCELLED=0')->result();

        foreach ($check_token as $key => $value){

            $customer_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                $CUSTOMERID
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new Receipt from' . $customer_name[0]->CUSTOMERNAME .
                                      ' with OR NO ' . $ORNO . ', EWT ' . $EWT . ', and Net Amount of ' . $NETAMOUNT . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/receipt/" . $NEWID
                )
            );

            $headers = array(
                'Authorization: key=AAAAYSL42JY:APA91bHdSkSa_ITCj9yyTvvKkgUGkWDYQCqK7EvuWHnybr1rMHlIxMTKO3U9ZjVXAmtyz_Kj2VF3iEv1O7Kmct7S1RXNIKq-6Qmzo7yxc_vU1smYfsAukfDW3p7Hr029iT7XiD52i5_g',
                'Content-Type:application/json'
            );

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

            $result = curl_exec($ch);
            if ($result === FALSE) {
            die('Problem occurred: ' . curl_error($ch));
            }

            curl_close($ch);
        }
    }

    // firebase send push notification
    public function Send_Push_Notification_Update($CUSTOMERID,$ORNO,$EWT,$NETAMOUNT,$UPDATEID){

        // get the user token list from all devices logged in based on MSGRECEIPT=1 
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGRECEIPT=1 AND UT.CANCELLED=0')->result();

        foreach($check_token as $key => $value){

            $customer_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                $CUSTOMERID
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new Receipt from' . $customer_name[0]->CUSTOMERNAME .
                                      ' with OR NO ' . $ORNO . ', EWT ' . $EWT . ', and Net Amount of ' . $NETAMOUNT . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/receipt/" . $UPDATEID
                )
            );

            $headers = array(
                'Authorization: key=AAAAYSL42JY:APA91bHdSkSa_ITCj9yyTvvKkgUGkWDYQCqK7EvuWHnybr1rMHlIxMTKO3U9ZjVXAmtyz_Kj2VF3iEv1O7Kmct7S1RXNIKq-6Qmzo7yxc_vU1smYfsAukfDW3p7Hr029iT7XiD52i5_g',
                'Content-Type:application/json'
            );

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

            $result = curl_exec($ch);
            if ($result === FALSE) {
            die('Problem occurred: ' . curl_error($ch));
            }

            curl_close($ch);
        }
    }

    public function Submit_File_Upload(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array()); 
 
        $this->load->library('form_validation');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');

        if ( $this->form_validation->run() ) {  

            if(isset($_FILES['file']['name'])){  
                $array = explode('.', $_FILES['file']['name']);
                $extension = end($array);

                $file_name = basename($_FILES['file']['tmp_name']);
                $file_name = str_replace('.tmp','',$file_name);

                $config['upload_path']   = 'uploads';
                $config['allowed_types'] = 'jpg|jpeg|png|pdf|xlsx';
                $config['max_size']      = 10000;
                $config['file_name']     = $file_name .'.'. $extension;

                $this->load->library('upload',$config);
                if($this->upload->do_upload('file')){
                    $uploadData = $this->upload->data();
                }
            }
            else{
                $uploadData = array(); 
            }

            $FORM = array(
                'REMARKS' => $this->input->post('REMARKS') 
            );

            // identify if there is image in upload file
            if ($uploadData) {
                $FORM['UPLOAD'] = 'uploads/' . $file_name .'.'. $extension;
            }

            // execute update
            if( $this->input->post('ID') > 0 ){

                $this->db->update('receipt',$FORM, array( 
                    'ID' => $this->input->post('ID')
                )); 
            }

        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }
 
    public function Receipt_List(){

        $usercategories = intval($this->session->USER_CATEGORIES);
        $userid         = intval($this->session->ID);

        // display result per user created and based on categories
        if($usercategories !=2 && $usercategories !=3){

            $sql = $this->db->query("SELECT R.ID, R.RECEIPTDATE, R.CUSTOMERID, C.CUSTOMERNAME, R.ORNO, R.EWTTOTAL, R.NETAMOUNT, 
                (SELECT DISTINCT PD.PAYMENTID FROM paymentdetails PD INNER JOIN payment P ON PD.PAYMENTID=P.ID WHERE PD.ORNO=R.ORNO AND P.POSTED=1 AND P.CANCELLED=0 AND PD.CANCELLED=0) AS PAYMENTRECEIVED,
                (SELECT DISTINCT P.RECEIVEDDATE FROM paymentdetails PD INNER JOIN payment P ON PD.PAYMENTID=P.ID WHERE PD.ORNO=R.ORNO AND P.POSTED=1 AND P.CANCELLED=0 AND PD.CANCELLED=0) AS PAYMENTPOSTEDDATE, R.POSTED 
                FROM receipt R
                INNER JOIN customers C ON R.CUSTOMERID = C.ID
                WHERE R.CANCELLED=0 AND R.CREATEDBY=$userid AND 
                R.RECEIPTDATE IN ( SELECT RECEIPTDATE FROM receipt WHERE RECEIPTDATE>=? and RECEIPTDATE<=? )
                AND (R.ID LIKE? or R.RECEIPTDATE LIKE? or C.CUSTOMERNAME LIKE? or R.ORNO LIKE? or R.EWTTOTAL LIKE? or R.NETAMOUNT LIKE?) 
                ORDER BY R.ID DESC",array(
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%' 
            ))->result();

        }
        else{ 

            $sql = $this->db->query("SELECT R.ID, R.RECEIPTDATE, R.CUSTOMERID, C.CUSTOMERNAME, R.ORNO, R.EWTTOTAL, R.NETAMOUNT, 
                (SELECT DISTINCT PD.PAYMENTID FROM paymentdetails PD INNER JOIN payment P ON PD.PAYMENTID=P.ID WHERE PD.ORNO=R.ORNO AND P.POSTED=1 AND P.CANCELLED=0 AND PD.CANCELLED=0 ) AS PAYMENTRECEIVED,
                (SELECT DISTINCT P.RECEIVEDDATE FROM paymentdetails PD INNER JOIN payment P ON PD.PAYMENTID=P.ID WHERE PD.ORNO=R.ORNO AND P.POSTED=1 AND P.CANCELLED=0 AND PD.CANCELLED=0) AS PAYMENTPOSTEDDATE, R.POSTED 
                FROM receipt R
                INNER JOIN customers C ON R.CUSTOMERID = C.ID
                WHERE R.CANCELLED=0 AND 
                R.RECEIPTDATE IN ( SELECT RECEIPTDATE FROM receipt WHERE RECEIPTDATE>=? and RECEIPTDATE<=? )
                AND (R.ID LIKE? or R.RECEIPTDATE LIKE? or C.CUSTOMERNAME LIKE? or R.ORNO LIKE? or R.EWTTOTAL LIKE? or R.NETAMOUNT LIKE?) 
                ORDER BY R.ID DESC",array(
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%' 
            ))->result();

        }
 
        return array('LIST'=>$sql);        
    }

    // new details
    public function ID_Invoice_Details_List(){

       $sql = $this->db->query("SELECT ID as INVOICEID, DELIVERYDATE, PONO, TOTALAMOUNT as AMOUNT 
            FROM invoicing
            WHERE CUSTOMERID=? AND ID=? AND CANCELLED=0",array(
                $_POST['CUSTOMERID'],
                $_POST['INVOICENO']
            ))->result(); 

        return array('LIST' => $sql); 
    }

    // edit details
    public function ID_Invoice_Details_Sumarry_List(){

        $sql = $this->db->query("SELECT ID, RECEIPTID, INVOICEID, DELIVERYDATE, PONO, NOOFDAYS, AMOUNT, PAY, EWT, SUBTOTAL
            FROM receiptdetails
            WHERE RECEIPTID=?",array(
                $_POST['ID']
            ))->result(); 

        return array('LIST' => $sql);
    }

    public function Official_Receipt_List(){ 

        $sql = $this->db->query("SELECT ORNO FROM receipt WHERE CANCELLED=0")->result();

        return array('LIST' => $sql);
    }

    public function Get_Form_Receipt_Info(){

        $sql = $this->db->query("SELECT R.ID, R.CUSTOMERID, C.CUSTOMERNAME, R.RECEIPTDATE, R.POSTED, R.POSTEDDATETIME, R.ORNO, R.CHEQUE, R.CHEQUENO, R.CHEQUEDATETIME, R.BANKID, R.REMARKS, R.UPLOAD, R.TOTAL, R.EWTTOTAL, R.NETAMOUNT
            FROM receipt R
            INNER JOIN customers C ON R.CUSTOMERID = C.ID
            WHERE R.ID=? AND R.CANCELLED=0", array($_POST['ID']))->row();

        $sql->DETAILS = $this->db->query("SELECT R.*, 
            (SELECT SUM(SUBTOTAL) FROM `receiptdetails`
                    WHERE CUSTOMERID = R.CUSTOMERID AND RECEIPTID != R.RECEIPTID AND INVOICEID = R.INVOICEID AND CANCELLED = 0 ) as PAID,
                    I.TERMS AS INVOICETERMS,
                    (SELECT GROUP_CONCAT(DISTINCT O.TERMS) FROM invoicing I
                    INNER JOIN invoicingdetails INV ON I.ID = INV.INVOICEID
                    INNER JOIN stockout S ON INV.STOCKOUTID = S.ID
                    INNER JOIN stockoutdetails SD ON S.ID = SD.STOCKOUTID
                    INNER JOIN orders O ON SD.ORDERID = O.ID
                    INNER JOIN receiptdetails RD ON RD.INVOICEID = I.ID
                    WHERE RD.RECEIPTID=R.ID) AS ORDERTERMS
            FROM receiptdetails R
            INNER JOIN invoicing I ON R.INVOICEID = I.ID
            WHERE R.RECEIPTID=? AND R.CANCELLED=0 ORDER BY R.ID DESC",array(
                $_POST['ID']
            ))->result();  

        return array('FORM' => $sql);
    }

    // select invoice based on customer
    public function Get_Form_Dropdown_Invoice_No(){

        $items = [];

        if( isset($_POST['FORM']['CUSTOMERID']) ){

            // new invoice which not exists in reciept details
            $sql_new_invoice = $this->db->query("SELECT DISTINCT I.* 
                FROM invoicing I 
                WHERE I.ID NOT IN(SELECT INVOICEID FROM receiptdetails WHERE CUSTOMERID=? AND CANCELLED=0) AND I.CUSTOMERID=? AND I.POSTED=1 AND I.CANCELLED=0 
                ORDER BY I.ID DESC",array(
                    $_POST['FORM']['CUSTOMERID'],
                    $_POST['FORM']['CUSTOMERID']
                ))->result();

            foreach($sql_new_invoice as $value){
                $new_invoice = array(
                    'ID'           => $value->ID,
                    'CSINO'        => $value->CSINO,
                    'CUSTOMERID'   => $value->CUSTOMERID,
                    'DELIVERYDATE' => $value->DELIVERYDATE,
                    'TOTALAMOUNT'  => $value->TOTALAMOUNT
                );
                array_push($items,$new_invoice);
            }

            // id invoice amount not already paid 
            $sql_unpaid = $this->db->query("SELECT I.*, 
                    (SELECT DISTINCT SUM(RD.SUBTOTAL) FROM receiptdetails RD where RD.INVOICEID = I.ID AND RD.CANCELLED=0 ) as PAID
                    FROM invoicing I
                    WHERE I.TOTALAMOUNT != (SELECT DISTINCT SUM(RD.SUBTOTAL) FROM receiptdetails RD where RD.INVOICEID = I.ID AND RD.CANCELLED=0 )
                    AND I.CUSTOMERID=? AND I.POSTED=1 ORDER BY I.ID DESC",array(
                    $_POST['FORM']['CUSTOMERID']
                ))->result();

            foreach($sql_unpaid as $value){
                $unpaid = array(
                    'ID'           => $value->ID,
                    'CSINO'        => $value->CSINO,
                    'CUSTOMERID'   => $value->CUSTOMERID,
                    'DELIVERYDATE' => $value->DELIVERYDATE,
                    'TOTALAMOUNT'  => $value->TOTALAMOUNT,
                    'PAID'         => $value->PAID
                );
                array_push($items,$unpaid);
            }

            // current invoice id based on certain receipt id
            $sql_current_invoice = $this->db->query("SELECT DISTINCT I.*, 
                (SELECT DISTINCT SUM(RD.SUBTOTAL) FROM receiptdetails RD where RD.INVOICEID = I.ID AND RD.CANCELLED=0 ) as PAID
                FROM invoicing I 
                INNER JOIN receiptdetails RD ON I.ID=RD.INVOICEID 
                WHERE RD.RECEIPTID=? AND RD.CUSTOMERID=? AND RD.CANCELLED=0",array(
                $_POST['FORM']['ID'],
                $_POST['FORM']['CUSTOMERID']
            ))->result();

            foreach($sql_current_invoice as $value){
                $current_invoice = array(
                    'ID'           => $value->ID,
                    'CSINO'        => $value->CSINO,
                    'CUSTOMERID'   => $value->CUSTOMERID,
                    'DELIVERYDATE' => $value->DELIVERYDATE,
                    'TOTALAMOUNT'  => $value->TOTALAMOUNT,
                    'PAID'         => $value->PAID
                );
                array_push($items,$current_invoice);
            }

            $set_items = array_unique($items, SORT_REGULAR); 
            return array('INVOICEID'=> $set_items );  
        }
               
    }

    public function Get_Form_Dropdown_Users_Info(){

        $sql = $this->db->query("SELECT * FROM users WHERE CANCELLED=0 ORDER BY NAME ASC")->result();

        return array('USERS' => $sql);
    }

    // customer dropdown filter
    public function Get_Form_Dropdown_Customer_Receipt_Items(){

        if(isset($_POST['CUSTOMERID'])){
            $sql = $this->db->query("SELECT P.ID, P.ITEMID, I.ITEM_NAME, P.CUSTOMERID, P.PRICE
            FROM price P
            INNER JOIN items I ON P.ITEMID = I.ID
            WHERE P.CANCELLED=0 AND P.CUSTOMERID =? ORDER BY P.ID DESC",array(
                $_POST['CUSTOMERID']
            ))->result();

            return array('CUSTOMER_ITEMS'=>$sql); 
        }
               
    }

    public function Receipt_Detail_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
        
            $this->db->update('receiptdetails', array(
                'CANCELLEDBY'        => $this->session->ID, 
                'CANCELLEDDATETIME'  => date('Y-m-d H:i:s', time()), 
                'CANCELLED'          => 1
            ), array('ID'=>$_POST['ID']) );
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

}