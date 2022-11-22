<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_deposit extends CI_Model{ 
 
    function __construct(){ 
 
        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Submit_Deposit(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array());   
 
        $this->load->library('form_validation');
        $this->form_validation->set_rules('PAYMENTID','Payment ID','trim'); 
        $this->form_validation->set_rules('DEPOSITBY','Deposit By','trim');
        $this->form_validation->set_rules('DEPOSITDATE','Deposit Date','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
        $this->form_validation->set_rules('AMOUNT','Amount','trim');
        $this->form_validation->set_rules('BANKRECEIPT','Bank Receipt','trim');
        $this->form_validation->set_rules('BANKID','Bank ID','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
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
                'PAYMENTID'   => $this->input->post('PAYMENTID'),
                'DEPOSITBY'   => $this->input->post('DEPOSITBY'),
                'DEPOSITDATE' => $this->input->post('DEPOSITDATE'),
                'POSTED'      => (Boolean)$this->input->post('POSTED'),
                'AMOUNT'      => $this->input->post('AMOUNT'),
                'BANKRECEIPT' => $this->input->post('BANKRECEIPT'),
                'BANKID'      => $this->input->post('BANKID'),
                'REMARKS'     => $this->input->post('REMARKS'),
                'CANCELLED'   => (Boolean)$this->input->post('CANCELLED')  
            );

            // identify if there is image in upload file
            if ($uploadData) {
                $FORM['UPLOAD'] = 'uploads/' . $file_name .'.'. $extension;
            }

            // for posted
            if($this->input->post('POSTED') == "true"){ 

                $FORM['POSTED'] = 1;
                $FORM['POSTEDBY'] = $this->session->ID;
                $FORM['POSTEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{

                $FORM['POSTED'] = 0;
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
                $this->db->update('deposit',$FORM, array( 
                    'ID' => $this->input->post('ID')
                )); 

                if ( $this->input->post('POSTED') == "true"){
                    $this->Send_Push_Notification_Update(
                        $this->input->post('DEPOSITBY'),
                        $this->input->post('BANKID'),
                        $this->input->post('BANKRECEIPT'),
                        $this->input->post('AMOUNT'),
                        $this->input->post('ID')
                    );
                }
            }
            else{

                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('deposit', $FORM);
                $data['ID'] = $this->db->insert_id();

                if ( $this->input->post('POSTED') == "true"){
                    $this->Send_Push_Notification_New(
                        $this->input->post('DEPOSITBY'),
                        $this->input->post('BANKID'),
                        $this->input->post('BANKRECEIPT'),
                        $this->input->post('AMOUNT'),
                        $data['ID']
                    );
                }
            }

            if( $this->input->post('POSTED') == "true" ){

                $depositby = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
                    $this->input->post('DEPOSITBY')
                ))->result();

                $bank = $this->db->query('SELECT DISTINCT ID, BANKNAME FROM bank WHERE ID=? AND CANCELLED=0',array(
                    $this->input->post('BANKID')
                ))->result();

                // users with active on invoicing
                $msg_priviledge = $this->db->query('SELECT ID, NAME, MOBILENO FROM users WHERE MSGDEPOSIT=1 AND CANCELLED=0')->result();
                foreach ($msg_priviledge as $key => $value){

                    // execute sms to sales 
                    $msgmobileno = $value->MOBILENO;
                    $msgmobileno = preg_replace('/\D/', '', $msgmobileno);
                    $date        = new DateTime();

                    if( strlen($msgmobileno) == 11){

                        $sms = array(
                            'CLIENT'        => "Sales Management System",
                            'TITLE'         => "New Deposit" . "-" . $date->format("Y-m-d H:i:s.v"),
                            'HEADERID'      => $this->input->post('ID'),
                            'MOBILENO'      => $msgmobileno, 
                            'BODY'          => "New account deposit." .
                                               " \n\nDEPOSIT REFERENCE" .
                                               " \n Deposit By:" . $depositby[0]->NAME .
                                               " \n Deposit To:" . $bank[0]->BANKNAME .
                                               " \n Bank Receipt:" . $this->input->post('BANKRECEIPT') .
                                               " \n Amount:" . $this->input->post('AMOUNT'),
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
    public function Send_Push_Notification_New($DEPOSITBY,$DEPOSITTO,$BANKRECEIPT,$AMOUNT,$NEWID){ 

        // get the user token list from all devices logged in based on MSGDEPOSIT=1  
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGDEPOSIT=1 AND UT.CANCELLED=0')->result();

        foreach ($check_token as $key => $value){

            $deposit_by = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
                $DEPOSITBY
            ))->result();

            $deposit_to = $this->db->query('SELECT DISTINCT ID, BANKNAME FROM bank WHERE ID=? AND CANCELLED=0',array(
                $DEPOSITTO
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new Bank Deposit from ' . $deposit_by[0]->NAME .
                                      ' to ' . $deposit_to[0]->BANKNAME . 
                                      ' on the bank Receipt of ' . $BANKRECEIPT . 
                                      ', and has an Amount of ' . $AMOUNT . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/deposit/" . $NEWID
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
    public function Send_Push_Notification_Update($DEPOSITBY,$DEPOSITTO,$BANKRECEIPT,$AMOUNT,$UPDATEID){

        // get the user token list from all devices logged in based on MSGDEPOSIT=1 
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGDEPOSIT=1 AND UT.CANCELLED=0')->result();

        foreach($check_token as $key => $value){

            $deposit_by = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
                $DEPOSITBY
            ))->result();

            $deposit_to = $this->db->query('SELECT DISTINCT ID, BANKNAME FROM bank WHERE ID=? AND CANCELLED=0',array(
                $DEPOSITTO
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new Bank Deposit from ' . $deposit_by[0]->NAME .
                                      ' to ' . $deposit_to[0]->BANKNAME . 
                                      ' on the bank Receipt of ' . $BANKRECEIPT . 
                                      ', and has an Amount of ' . $AMOUNT . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/deposit/" . $UPDATEID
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

                $this->db->update('deposit',$FORM, array( 
                    'ID' => $this->input->post('ID')
                )); 
            }

        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Deposit_List(){

        $sql = $this->db->query("SELECT D.ID, D.DEPOSITBY, U.NAME, D.DEPOSITDATE, D.AMOUNT, D.POSTED 
            FROM deposit D
            INNER JOIN users U ON D.DEPOSITBY = U.ID
            WHERE D.CANCELLED=0 AND 
            D.DEPOSITDATE IN ( SELECT DEPOSITDATE FROM deposit WHERE DEPOSITDATE>=? and DEPOSITDATE<=? )
            AND (D.ID LIKE? or D.DEPOSITDATE LIKE? or U.NAME LIKE? or D.AMOUNT LIKE?) 
            ORDER BY ID DESC",array(
                $_POST['DATE_FROM'],
                $_POST['DATE_TO'],
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%' 
        ))->result();

        return array('LIST'=>$sql);        
    }

    public function Get_Form_Deposit_Info(){

        $sql = $this->db->query("SELECT * FROM deposit WHERE ID=? AND CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql);
    }

    public function Get_Payment_Amount(){

        $sql = $this->db->query("SELECT ID, TOTALAMOUNT FROM payment WHERE ID=? AND CANCELLED=0", array(
            $_POST['PAYMENTID']
        ))->row();

        return array('FORM' => $sql);
    }

    public function Get_Form_Dropdown_OR_No(){

        $sql = $this->db->query("SELECT * FROM receipt WHERE CANCELLED=0 AND POSTED=1")->result();

        return array('RECEIPT' => $sql);
    }

    public function Get_Form_Dropdown_Sales(){

        $sql = $this->db->query("SELECT * FROM users WHERE CANCELLED = 0 ")->result();

        return array('SALES'=>$sql);        
    }

    public function Payment_No_List(){

        $sql = $this->db->query("SELECT DISTINCT P.ID 
        FROM payment P
        WHERE P.ID NOT IN (SELECT DISTINCT PAYMENTID FROM deposit WHERE ID!=? AND CANCELLED=0) AND P.POSTED=1 AND P.CANCELLED=0 ", array(
            $_POST['FORM']['ID']
        ))->result();

        return array('PAYMENTNO' => $sql);
    }

    public function Get_Form_Dropdown_Users(){

        $sql = $this->db->query("SELECT * FROM users WHERE CANCELLED=0")->result();

        return array('USERS' => $sql);
    }

}