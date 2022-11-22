<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_activity extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Submit_File_Upload($ACTIVITYID,$FILES){

        if(isset($FILES)){

            $location = 'uploads/';

            // Count total files
            $countfiles = count($FILES);
            $filename_arr = array();

            // Looping all files
            for ( $i = 0; $i < $countfiles; $i++ ){

                $array = explode('.', $FILES[$i]); 
                $extension = end($array);

                $file_name = basename($_FILES['file']['tmp_name'][$i]);
                $file_name = str_replace('.tmp','',$file_name);
 
                $config['allowed_types'] = 'jpg|jpeg|png'; 
                $config['max_size']      = 10000;
                $config['file_name']     = $file_name .'.'. $extension;

                $filename = $file_name .'.'. $extension;
                 
                // Upload file    
                if(move_uploaded_file($_FILES['file']['tmp_name'][$i],$location.$filename)){      
                   $filename_arr[] = $location . $filename;
                }
            }

            $arr = array('name' => $filename_arr);

            foreach($filename_arr as $value){
        
                $FORM['UPLOAD']     = $value;
                $FORM['ACTIVITYID'] = $ACTIVITYID;
                $FORM['CANCELLED']  = 0;
                $this->db->insert('activityuploads', $FORM);
                $data['ID'] = $this->db->insert_id();
            }  

        }
        else{ 
            $uploadData = array();  
        }

    }

    public function Submit_Activity(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('REPID','Rep ID','trim');
        $this->form_validation->set_rules('ACTIVITYVISITID','Activity Visit ID','trim');
        $this->form_validation->set_rules('TERRITORY','Territory','trim');
        $this->form_validation->set_rules('HOSPITALID','HospitalID','trim');
        $this->form_validation->set_rules('CLIENTNAME','Client Name','trim');
        $this->form_validation->set_rules('CLIENTPOSITION','Client Position','trim');
        $this->form_validation->set_rules('TELEPHONE','Telephone','trim');
        $this->form_validation->set_rules('ACTIVITY','Activity','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('REVIEW','Review','trim');
        $this->form_validation->set_rules('SIGNATURE','E-signature','trim');
        $this->form_validation->set_rules('CANCELLED','Cancelled','trim'); 

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'REPID'           => $this->input->post('REPID'),
                'ACTIVITYVISITID' => $this->input->post('ACTIVITYVISITID'),
                'TERRITORY'       => $this->input->post('TERRITORY'),
                'HOSPITALID'      => $this->input->post('HOSPITALID'),
                'CLIENTNAME'      => $this->input->post('CLIENTNAME'),
                'CLIENTPOSITION'  => $this->input->post('CLIENTPOSITION'),
                'TELEPHONE'       => $this->input->post('TELEPHONE'),
                'ACTIVITY'        => $this->input->post('ACTIVITY'),
                'REMARKS'         => $this->input->post('REMARKS'),
                'POSTED'          => (Boolean)$this->input->post('POSTED'),
                'REVIEW'          => (Boolean)$this->input->post('REVIEW'),
                'CANCELLED'       => (Boolean)$this->input->post('CANCELLED')
            );

            if($this->input->post('SIGNATURE') == "null" || $this->input->post('SIGNATURE') == ''){ 
                $FORM['SIGNATURE'] = null;
            }
            else{
                $FORM['SIGNATURE'] = $this->input->post('SIGNATURE');
                $FORM['SIGNATUREDATETIME'] = date('Y-m-d H:i:s', time());
            }

            // for posted
            if($this->input->post('POSTED') == "true"){ 

                $FORM['POSTED'] = 1;
                $FORM['POSTEDBY'] = $this->session->ID;
                $FORM['POSTEDDATETIME'] = date('Y-m-d H:i:s', time());

                $this->Send_Message(
                    $this->input->post('REPID'),
                    $this->input->post('ACTIVITYVISITID'), 
                    $this->input->post('HOSPITALID')
                );
            }
            else{
                $FORM['POSTED'] = 0;
            }

            // for review
            if($this->input->post('REVIEW') == "true"){ 

                $FORM['REVIEW'] = 1;
                $FORM['REVIEWBY'] = $this->session->ID;
                $FORM['REVIEWDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{

                $FORM['REVIEW'] = 0;
            }

            // for cancelled
            if($this->input->post('CANCELLED') == "true"){ 

                $FORM['CANCELLED'] = 1;
                $FORM['CANCELLEDBY'] = $this->session->ID;
                $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{

                $FORM['CANCELLED'] = 0;
            }
            
            if( $this->input->post('ID') > 0 ){

                // execute update
                $FORM['UPDATEDBY']       = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('activity',$FORM, array( 
                    'ID' => $this->input->post('ID')
                ));

                if(isset($_FILES['file']['name'])){
                    $this->Submit_File_Upload(
                        $this->input->post('ID'),
                        $_FILES['file']['name']
                    );
                }

                if($this->input->post('POSTED') == "true"){ 
                    $this->Send_Push_Notification_Update(
                        $this->input->post('REPID'),
                        $this->input->post('ACTIVITYVISITID'), 
                        $this->input->post('HOSPITALID'),
                        $this->input->post('ID')
                    );
                }                  
            }
            else{

                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $FORM['DATECOVERED']     = date('Y-m-d H:i:s', time());
                $this->db->insert('activity', $FORM);
                $data['ID'] = $this->db->insert_id();

                if(isset($_FILES['file']['name'])){
                    $this->Submit_File_Upload(
                        $data['ID'],
                        $_FILES['file']['name']
                    );
                }

                if($this->input->post('POSTED') == "true"){ 
                    $this->Send_Push_Notification_New(
                        $this->input->post('REPID'),
                        $this->input->post('ACTIVITYVISITID'), 
                        $this->input->post('HOSPITALID'),
                        $data['ID']
                    );
                } 
            }
        }

        // remove file upload
        if($this->input->post('ID') > 0){ 
            if(json_decode($this->input->post('REMOVEUPLOAD')) != null) {
                foreach ( json_decode($this->input->post('REMOVEUPLOAD')) as $value){
                    $this->db->update('activityuploads', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

    public function Send_Message($SALESREP, $TOV, $TOVHOSPITAL){

        $sales_rep = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
            $SALESREP
        ))->result();

        $type_of_visit = $this->db->query('SELECT DISTINCT ID, TYPEOFVISIT FROM activityvisit WHERE ID=? AND CANCELLED=0',array(
            $TOV
        ))->result();

        $hospital_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
            $TOVHOSPITAL
        ))->result();

        // users with active on activity
        $msg_priviledge = $this->db->query('SELECT ID, NAME, MOBILENO FROM users WHERE MSGACTIVITY=1 AND CANCELLED=0')->result();
        foreach ($msg_priviledge as $key => $value){

            // execute sms to sales 
            $msgmobileno = $value->MOBILENO;
            $msgmobileno = preg_replace('/\D/', '', $msgmobileno);
            $date        = new DateTime();

            if( strlen($msgmobileno) == 11){

                $sms = array(
                    'CLIENT'        => "Sales Management System",
                    'TITLE'         => "New Daily Activity" . "-" . $date->format("Y-m-d H:i:s.v"),
                    'HEADERID'      => $this->input->post('ID'),
                    'MOBILENO'      => $msgmobileno, 
                    'BODY'          => "You have received a new daily activity from " . $sales_rep[0]->NAME . 
                                       " for " . $type_of_visit[0]->TYPEOFVISIT .
                                       " at " . $hospital_name[0]->CUSTOMERNAME . ".",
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

    // firebase send push notification
    public function Send_Push_Notification_New($SALESREP, $TOV, $TOVHOSPITAL, $NEWID){ 

        // get the user token list from all devices logged in based on U.MSGACTIVITY=1 
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGACTIVITY=1 AND UT.CANCELLED=0')->result(); 
 
        foreach ($check_token as $key => $value){

            $sales_rep = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
                $SALESREP
            ))->result();

            $type_of_visit = $this->db->query('SELECT DISTINCT ID, TYPEOFVISIT FROM activityvisit WHERE ID=? AND CANCELLED=0',array(
                $TOV
            ))->result();

            $hospital_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                $TOVHOSPITAL
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new daily activity from ' . $sales_rep[0]->NAME . 
                                      ' for ' . $type_of_visit[0]->TYPEOFVISIT .
                                      ' at ' . $hospital_name[0]->CUSTOMERNAME . 
                                      ' with Activity ID ' . $NEWID . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/activity/" . $NEWID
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
    public function Send_Push_Notification_Update($SALESREP, $TOV, $TOVHOSPITAL, $UPDATEID){ 

        // get the user token list from all devices logged in based on U.MSGACTIVITY=1 
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGACTIVITY=1 AND UT.CANCELLED=0')->result(); 

        foreach ($check_token as $key => $value){

            $sales_rep = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
                $SALESREP
            ))->result();

            $type_of_visit = $this->db->query('SELECT DISTINCT ID, TYPEOFVISIT FROM activityvisit WHERE ID=? AND CANCELLED=0',array(
                $TOV
            ))->result();

            $hospital_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                $TOVHOSPITAL
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new daily activity from ' . $sales_rep[0]->NAME . 
                                      ' for ' . $type_of_visit[0]->TYPEOFVISIT .
                                      ' at ' . $hospital_name[0]->CUSTOMERNAME . 
                                      ' with Activity ID ' . $UPDATEID . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/activity/" . $UPDATEID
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

    public function Activity_List(){

        $usercategories = intval($this->session->USER_CATEGORIES);
        $userid         = intval($this->session->ID);

        if($usercategories !=2 && $usercategories !=3){

            $sql = $this->db->query("SELECT A.*,
                (SELECT CUSTOMERNAME FROM customers WHERE ID=A.HOSPITALID AND CANCELLED=0) AS HOSPITAL,
                U.NAME, AC.CLASSIFICATION, AV.TYPEOFVISIT
                FROM activity A
                INNER JOIN users U ON A.REPID = U.ID
                LEFT JOIN activityvisit AV ON A.ACTIVITYVISITID = AV.ID 
                LEFT JOIN activityclassification AC ON A.CLASSIFICATIONID = AC.ID  
                WHERE A.CANCELLED=0 AND A.REPID=? AND
                A.DATECOVERED IN ( SELECT DATECOVERED FROM activity WHERE DATECOVERED>=? and DATECOVERED<=? )
                AND (A.ID LIKE? or U.NAME LIKE? or A.TERRITORY LIKE? or A.CLIENTNAME LIKE? or A.CLIENTPOSITION LIKE? or AC.CLASSIFICATION LIKE? or AV.TYPEOFVISIT LIKE?) ORDER BY A.ID DESC",array(
                    $userid,
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%'
            ))->result();

        }
        else{

            $sql = $this->db->query("SELECT A.*,
                (SELECT CUSTOMERNAME FROM customers WHERE ID=A.HOSPITALID AND CANCELLED=0) AS HOSPITAL,
                U.NAME, AC.CLASSIFICATION, AV.TYPEOFVISIT 
                FROM activity A
                INNER JOIN users U ON A.REPID = U.ID
                LEFT JOIN activityvisit AV ON A.ACTIVITYVISITID = AV.ID 
                LEFT JOIN activityclassification AC ON A.CLASSIFICATIONID = AC.ID  
                WHERE A.CANCELLED=0 AND
                A.DATECOVERED IN ( SELECT DATECOVERED FROM activity WHERE DATECOVERED>=? and DATECOVERED<=? )
                AND (A.ID LIKE? or U.NAME LIKE? or A.TERRITORY LIKE? or A.CLIENTNAME LIKE? or A.CLIENTPOSITION LIKE? or AC.CLASSIFICATION LIKE? or AV.TYPEOFVISIT LIKE?) ORDER BY A.ID DESC",array(
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
                    '%'.$_POST['name'].'%', 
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

    public function Get_Form_Activity_Info(){

        $sql = $this->db->query("SELECT A.*, U.NAME, 
            (SELECT ID FROM customers WHERE ID=A.HOSPITALID AND CANCELLED=0) AS CUSTOMERNAME, 
            AC.CLASSIFICATION, AV.TYPEOFVISIT, count(AM.ASSESSMENTDATE) AS CHECKASSESSMENT, AM.ASSESSMENTDATE, 
            DATEDIFF(CURDATE(), AM.ASSESSMENTDATE) AS ASSESSMENTDAYS, AU.UPLOAD AS FILEUPLOAD
            FROM activity A
            INNER JOIN users U ON A.REPID = U.ID
            LEFT JOIN activityvisit AV ON A.ACTIVITYVISITID = AV.ID 
            LEFT JOIN activityclassification AC ON A.CLASSIFICATIONID = AC.ID
            LEFT JOIN assessment AM ON A.HOSPITALID = AM.CUSTOMERID 
            LEFT JOIN activityuploads AU ON A.ID = AU.ACTIVITYID  
            WHERE A.ID=? AND A.CANCELLED=0", array(
                $_POST['ID'] 
            ))->row();

        $sql->FILEUPLOADS = $this->db->query("SELECT AU.*
            FROM activityuploads AU
            WHERE AU.ACTIVITYID=? AND AU.CANCELLED=0",array($_POST['ID']))->result();

        return array('FORM' => $sql);
    }

    public function Get_Activity_Visit_List(){

        $sql = $this->db->query("SELECT * FROM activityvisit WHERE CANCELLED=0")->result();

        return array('ACTIVITYVISIT' => $sql);
    }

    public function Get_Classification_List(){

        $sql = $this->db->query("SELECT * FROM activityclassification WHERE CANCELLED=0")->result();

        return array('CLASSIFICATION' => $sql);
    }

    public function Get_Hospital_List(){

        $sql = $this->db->query("SELECT * FROM customers WHERE CANCELLED=0")->result();

        return array('HOSPITAL' => $sql);
    }

}