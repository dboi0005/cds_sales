<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_unit extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }


    public function Search(){

        $sql = $this->db->query("SELECT  ID, CODE, UNIT, DESCRIPTION, ACTIVE
                    
            FROM unit 
            WHERE  (CODE LIKE ? OR UNIT LIKE ?) AND CANCELLED=0
            ORDER BY UNIT
            LIMIT ? OFFSET ?", array(
            '%'.$_POST['name'].'%',
            '%'.$_POST['name'].'%',
            $_POST['LIMIT'],
            $_POST['ROW']
        ))->result();

        return $sql;
    }

    public function List(){

        $sql = $this->db->query("SELECT ID, UNIT, CODE, ACTIVE
            FROM unit 
            WHERE CANCELLED=0  
            ORDER BY UNIT ASC")->result();

        return $sql; 
    }


    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM unit WHERE ID=? AND CANCELLED=0", array($ID))->row();        
        
        return $sql;
    }


    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CODE','Code','trim|required');
        $this->form_validation->set_rules('UNIT','Unit','trim|required');
        $this->form_validation->set_rules('DESCRIPTION','Description','trim');
        $this->form_validation->set_rules('ACTIVE','Active','trim');


        if ( $this->form_validation->run() ) {   

            $FORM = array(
                'CODE'          => $this->input->post('CODE'),
                'UNIT'          => $this->input->post('UNIT'),
                'DESCRIPTION'   => $this->input->post('DESCRIPTION'),
                'ACTIVE'        => (Boolean)$this->input->post('ACTIVE') ? 1 : 0
            );

            if( $this->input->post('ID') > 0 ){
                $FORM['ID'] = $this->input->post('ID');
                $FORM['UPDATEDBY'] = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->update('unit', $FORM, array('ID' => $FORM['ID']));
            }
            else{
                
                $FORM['CANCELLED'] = 0;
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->insert('unit', $FORM);

                $FORM['ID'] = $this->db->insert_id();

            }

            $data['SUCCESS']['ID'] = $FORM['ID'];

        }

        $data['ERROR'] .= validation_errors();
        return $data;

    }


    public function Submit_Delete(){

    }


    // ========== below is DEPRECATED


    public function Submit_Unit(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array()); 
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('UNIT','Unit','trim|required');
        $this->form_validation->set_rules('CODE','Code','trim|required');
        $this->form_validation->set_rules('DESCRIPTION','Description','trim|required');

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'UNIT'         => $this->input->post('UNIT'),
                'CODE'         => $this->input->post('CODE'),
                'DESCRIPTION'  => $this->input->post('DESCRIPTION'),
                'CANCELLED'    => (Boolean)$this->input->post('CANCELLED')
            );
            
            if( $this->input->post('ID') > 0 ){

                $n_cancelled  = $this->input->post('CANCELLED');
                if($n_cancelled == TRUE){
                    $FORM['CANCELLEDBY']       = $this->session->ID;
                    $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time()); 
                }

                // execute update
                $FORM['UPDATEDBY']       = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('unit',$FORM, array( 
                    'ID' => $this->input->post('ID')
                ));

                $this->Send_Push_Notification_Update($this->input->post('ID'));
            }
            else{
                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('unit', $FORM);
                $data['ID'] = $this->db->insert_id();

                $this->Send_Push_Notification_New($data['ID']);
            }
        } 

        $data['ERROR'] .= validation_errors();
        return $data;
 
    }

    // firebase set up
    public function Send_Push_Notification_New($NEWID){ 
   
        // get the token list from all devices logged in based on current user id in session 
        $check_token = $this->db->query('SELECT ID, USERID, TOKEN FROM usertoken WHERE USERID=? AND CANCELLED=0',array(
            $this->session->ID
        ))->result();

        foreach ($check_token as $key => $value){

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'New Unit ID: ' . $NEWID,
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com"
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

    // firebase set up
    public function Send_Push_Notification_Update($UPDATEID){ 
   
        // get the token list from all devices logged in based on current user id in session 
        $check_token = $this->db->query('SELECT ID, USERID, TOKEN FROM usertoken WHERE USERID=? AND CANCELLED=0',array(
            $this->session->ID
        ))->result();

        foreach ($check_token as $key => $value){

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'Updated Unit ID: ' . $UPDATEID,
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com"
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

    public function Unit_List(){

        $sql = $this->db->query("SELECT * FROM unit 
            WHERE CANCELLED=0 AND (UNIT LIKE? or CODE LIKE? or DESCRIPTION LIKE ?) 
            ORDER BY UNIT ASC",array(
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%' 
        ))->result();

        return array('LIST'=>$sql);        
    }

    public function Submit_Unit_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('unit', array('CANCELLED'=>1), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }
  
    public function Get_Form_Unit_Info(){

        $sql = $this->db->query("SELECT * FROM unit WHERE ID=? AND CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql);
    }
 

    
}