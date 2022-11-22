<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_payment extends CI_Model{ 
 
    function __construct(){ 
 
        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Submit_Payment(){  

        $data = array('ERROR' => '', 'SUCCESS'=> array());  
 
        $this->load->library('form_validation');  
        $this->form_validation->set_rules('ORDEREDBY','Ordered By','trim');
        $this->form_validation->set_rules('RECEIVEDDATE','Received Date','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('TOTALAMOUNT','Total Amount','trim');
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
                'ORDEREDBY'    => $this->input->post('ORDEREDBY'),
                'RECEIVEDDATE' => $this->input->post('RECEIVEDDATE'),
                'POSTED'       => (Boolean)$this->input->post('POSTED'),
                'REMARKS'      => $this->input->post('REMARKS'),
                'TOTALAMOUNT'  => $this->input->post('TOTALAMOUNT'),
                'CANCELLED'    => (Boolean)$this->input->post('CANCELLED')  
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
 
            // for cancelled
            if ( $this->input->post('CANCELLED') == "true"){ 

                $FORM['CANCELLED'] = 1;
                $FORM['CANCELLEDBY'] = $this->session->ID;
                $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{

                $FORM['CANCELLED'] = 0;
                $FORM['CANCELLEDBY'] = 0;
                $FORM['CANCELLEDDATETIME'] = null; 
            }
            
            // execute update or create
            if( $this->input->post('ID') > 0 ){

                // execute update
                $FORM['UPDATEDBY']       = $this->session->ID; 
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('payment',$FORM, array( 
                    'ID' => $this->input->post('ID')
                )); 

                if ( $this->input->post('POSTED') == "true"){
                    $this->Send_Push_Notification_Update(
                        $this->input->post('ORDEREDBY'),
                        $this->input->post('TOTALAMOUNT'),
                        $this->input->post('ID')
                    );
                }
            }
            else{

                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('payment', $FORM);
                $data['ID'] = $this->db->insert_id();

                if ( $this->input->post('POSTED') == "true"){
                    $this->Send_Push_Notification_New(
                        $this->input->post('ORDEREDBY'),
                        $this->input->post('TOTALAMOUNT'),
                        $data['ID']
                    );
                }
            }

            // for paymentdetail
            foreach ( json_decode($this->input->post('DETAILS') ) as $value) {
 
                // execute if checkdatetime is empty
                if( date("Y-m-d", strtotime( $value->CHEQUEDATETIME )) == "1970-01-01"){
                    $CHEQUEDATETIME = null;
                }
                else{
                    $CHEQUEDATETIME =  date("Y-m-d", strtotime( $value->CHEQUEDATETIME ));
                }

                if ( $value->ID > 0 ){

                    // for new save and additional orders
                    $this->db->update('paymentdetails', array(
                        'PAYMENTID'             => $_POST['ID'],
                        'ORNO'                  => $value->ORNO,
                        'CUSTOMERID'            => $value->CUSTOMERID,
                        'RECEIPTPOSTEDDATETIME' => date("Y-m-d", strtotime( $value->RECEIPTPOSTEDDATETIME )),
                        'PAY'                   => $value->PAY,
                        'EWT'                   => $value->EWT,
                        'NETAMOUNT'             => $value->NETAMOUNT,
                        'CHEQUE'                => $value->CHEQUE,
                        'CHEQUENO'              => $value->CHEQUENO,
                        'CHEQUEDATETIME'        => $CHEQUEDATETIME

                   ), array('ID' => $value->ID ));

                }
                else{

                   // for new save and additional orders
                    $this->db->insert('paymentdetails', array(
                        'PAYMENTID'             => ( isset($data['ID']) ? $data['ID'] : $_POST['ID'] ),
                        'ORNO'                  => $value->ORNO,
                        'CUSTOMERID'            => $value->CUSTOMERID,
                        'RECEIPTPOSTEDDATETIME' => date("Y-m-d", strtotime( $value->RECEIPTPOSTEDDATETIME )),
                        'PAY'                   => $value->PAY,
                        'EWT'                   => $value->EWT,
                        'NETAMOUNT'             => $value->NETAMOUNT,
                        'CHEQUE'                => $value->CHEQUE,
                        'CHEQUENO'              => $value->CHEQUENO,
                        'CHEQUEDATETIME'        => $CHEQUEDATETIME,
                        'CANCELLED'             => 0,
                        'CANCELLEDBY'           => 0,
                        'CANCELLEDDATETIME'     => null
                    ));

                }
            }

            // cancelled the remove item
            if($this->input->post('ID') > 0){ 
                if(json_decode($this->input->post('REMOVEITEM')) != null) {
                    foreach ( json_decode($this->input->post('REMOVEITEM')) as $value){
                        $this->db->update('paymentdetails', array(
                            'CANCELLED'         => 1,
                            'CANCELLEDBY'       => $this->session->ID,
                            'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            if( $this->input->post('POSTED') == "true" ){

                $sales = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
                    $this->input->post('ORDEREDBY')
                ))->result();

                // users with active on invoicing
                $msg_priviledge = $this->db->query('SELECT ID, NAME, MOBILENO FROM users WHERE MSGPAYMENT=1 AND CANCELLED=0')->result();
                foreach ($msg_priviledge as $key => $value){

                    // execute sms to sales 
                    $msgmobileno = $value->MOBILENO;
                    $msgmobileno = preg_replace('/\D/', '', $msgmobileno);
                    $date        = new DateTime();

                    if( strlen($msgmobileno) == 11){

                        $sms = array(
                            'CLIENT'        => "Sales Management System",
                            'TITLE'         => "New Payment" . "-" . $date->format("Y-m-d H:i:s.v"),
                            'HEADERID'      => $this->input->post('ID'),
                            'MOBILENO'      => $msgmobileno, 
                            'BODY'          => "You have received a new payment." .
                                               " \n\nPAYMENT REFERENCE" .
                                               " \n Sales Rep:" . $sales[0]->NAME .
                                               " \n Total Amount:" . $this->input->post('TOTALAMOUNT'),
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
    public function Send_Push_Notification_New($ORDEREDBY,$TOTALAMOUNT,$NEWID){ 

        // get the user token list from all devices logged in based on MSGPAYMENT=1
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGPAYMENT=1 AND UT.CANCELLED=0')->result();

        foreach ($check_token as $key => $value){

            $sales_rep = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
                $ORDEREDBY
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new Payment from ' . $sales_rep[0]->NAME .
                                      ' with total amount of ' . $TOTALAMOUNT . ', and Payment ID ' . $NEWID . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/payment/" . $NEWID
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
    public function Send_Push_Notification_Update($ORDEREDBY,$TOTALAMOUNT,$UPDATEID){ 

        // get the user token list from all devices logged in based on MSGPAYMENT=1 
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGPAYMENT=1 AND UT.CANCELLED=0')->result();

        foreach($check_token as $key => $value){

            $sales_rep = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
                $ORDEREDBY
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new Payment from ' . $sales_rep[0]->NAME .
                                      ' with total amount of ' . $TOTALAMOUNT . ', and Payment ID ' . $UPDATEID . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/payment/" . $UPDATEID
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
                $this->db->update('payment',$FORM, array(
                    'ID' => $this->input->post('ID')
                )); 
            }

        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Payment_List(){ 

        $sql = $this->db->query("SELECT P.ID, P.RECEIVEDDATE, U.NAME, P.TOTALAMOUNT,
            (SELECT DISTINCT D.ID FROM deposit D WHERE D.PAYMENTID = P.ID AND D.POSTED=1 AND D.CANCELLED=0) AS DEPOSITID,
            P.POSTED
            FROM payment P
            INNER JOIN users U ON P.ORDEREDBY = U.ID
            WHERE P.CANCELLED=0 AND 
            P.RECEIVEDDATE IN ( SELECT RECEIVEDDATE FROM payment WHERE RECEIVEDDATE>=? and RECEIVEDDATE<=? )
            AND (P.ID LIKE? or U.NAME LIKE? or P.TOTALAMOUNT LIKE? or P.RECEIVEDDATE LIKE?) 
            ORDER BY P.ID DESC",array(
                $_POST['DATE_FROM'], 
                $_POST['DATE_TO'],
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%' 
        ))->result(); 

        return array('LIST'=>$sql);         
    }

    public function Get_Form_Payment_Info(){

        $sql = $this->db->query("SELECT * FROM payment WHERE ID=? AND CANCELLED=0", array($_POST['ID']))->row();

        $sql->DETAILS = $this->db->query("SELECT PD.*, CAST(PD.RECEIPTPOSTEDDATETIME AS DATE) AS RECEIPTPOSTEDDATETIME, C.CUSTOMERNAME 
            FROM paymentdetails PD
            INNER JOIN customers C ON PD.CUSTOMERID = C.ID
            WHERE PD.PAYMENTID=? AND PD.CANCELLED=0 ORDER BY PD.ID DESC",array($_POST['ID']))->result();

        return array('FORM' => $sql);
    } 
     
    public function Get_Form_Dropdown_OR_No(){

        $sql = $this->db->query("SELECT DISTINCT R.ORNO, R.CUSTOMERID, C.CUSTOMERNAME, CAST(R.POSTEDDATETIME AS DATE) AS POSTEDDATETIME, R.TOTAL AS PAY, R.EWTTOTAL AS EWT, R.NETAMOUNT, R.CHEQUE, R.CHEQUENO, CAST(R.CHEQUEDATETIME AS DATE) AS CHEQUEDATETIME
            FROM receipt R
            INNER JOIN customers C ON R.CUSTOMERID = C.ID
            INNER JOIN receiptdetails RD ON R.ID = RD.RECEIPTID
            INNER JOIN invoicingdetails INV ON RD.INVOICEID = INV.INVOICEID
            WHERE INV.ORDEREDBY=? AND R.CANCELLED=0 AND R.POSTED=1
            AND ( EXISTS (SELECT PD.ID FROM paymentdetails PD INNER JOIN payment P ON PD.PAYMENTID=P.ID WHERE PD.ORNO=R.ORNO AND P.CANCELLED=0 AND PD.CANCELLED=0 AND PD.PAYMENTID=?) 
            OR NOT EXISTS (SELECT PD.ID FROM paymentdetails PD INNER JOIN payment P ON PD.PAYMENTID=P.ID WHERE PD.ORNO=R.ORNO AND P.CANCELLED=0 AND PD.CANCELLED=0) )
            GROUP BY R.ID
            ORDER BY R.ID DESC
            ",array(
                $_POST['FORM']['ORDEREDBY'],
                $_POST['FORM']['ID']
            ))->result();
   
        return array('RECEIPT' => $sql);
    }

    public function Get_Form_Dropdown_Sales(){

        $sql = $this->db->query("SELECT U.*, UC.CATEGORYNAME
            FROM users U
            INNER JOIN usercategories UC ON U.USERCATEGORIESID = UC.ID
            WHERE U.CANCELLED=0")->result();

        return array('SALES'=>$sql);              
    }

    public function Get_Form_Dropdown_Bank(){

        $sql = $this->db->query("SELECT * FROM bank WHERE CANCELLED=0")->result();

        return array('BANK' => $sql);
    }

    public function Indentify_OR_No(){

        $sql = $this->db->query("SELECT DISTINCT ID, PAYMENTID, ORNO FROM paymentdetails WHERE PAYMENTID=? AND CANCELLED=0",array( 
            $_POST['ID']
        ))->result();

        return array('LIST'=>$sql);        
    }

    public function Payment_Detail_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
        
            $this->db->update('paymentdetails', array(
                'CANCELLEDBY'        => $this->session->ID, 
                'CANCELLEDDATETIME'  => date('Y-m-d H:i:s', time()), 
                'CANCELLED'          => 1
            ), array('ID'=>$_POST['ID']) );
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

}