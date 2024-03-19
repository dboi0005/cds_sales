<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_logs extends CI_Model{

    private $FCMKey;

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }

        $this->FCMKey = 'AAAAncgTySk:APA91bFBCtP1YSgXvMjLW1aUurR2NjOpbCE-70aKN00zeQvtCD4PUkmylA6mPxEocu5uydXMoB_blVYyFH9CIK0HIWw4gpBW75J6OzOCQlh430qbMnXsjSNB2mdBQP-80CRcdP9KPQTV';
    } 


    public function Save_Token(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('TOKEN','TOKEN','trim|required');


        if ( $this->form_validation->run() ) {   

            $sql = $this->db->query("SELECT * 
                FROM usertoken 
                WHERE TOKEN=? AND CANCELLED=0 
                LIMIT 1", array( $this->input->post('TOKEN') ))->row();

            if( $sql ){

                $this->db->update('usertoken',array(
                    'USERID' => isset($this->session->ID) ? $this->session->ID : 0,
                    'CREATEDDATETIME' => date('Y-m-d H:i:s',time())
                ), array('ID'=> $sql->ID));
            }
            else{

                $this->db->insert('usertoken',array(
                    'USERID' => isset($this->session->ID) ? $this->session->ID : 0, 
                    'DEVICE' => '',
                    'TOKEN' => $this->input->post('TOKEN'),
                    'CREATEDBY' => isset($this->session->ID) ? $this->session->ID : 0, 
                    'CREATEDDATETIME' => date('Y-m-d H:i:s',time()),
                    'CANCELLED' => 0,
                    'CANCELLEDBY' => 0,
                    'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                ), array('ID'=> $this->input->post('ID')));

                $data['SUCCESS'] = 'New Token';
            }
        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

	public function Direct_Log_Form($REFID, $SOURCE, $LOGBY, $STATUS, $DESC = ''  ){
		$this->db->insert('logs',array(
			'REFID' => $REFID,
			'LOGSOURCE' => $SOURCE,
			'LOGBY' => $LOGBY,
			'LOGSTATUS' => $STATUS,
			'LOGDESC' => $DESC,
			'LOGDATE' => date('Y-m-d H:i:s',time())
		));
	}

    
    public function Submit_Log_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('REFID','REFID','trim|required');
        $this->form_validation->set_rules('SOURCE','SOURCE','trim|required');
        $this->form_validation->set_rules('LOGBY','LOGBY','trim|required');
        $this->form_validation->set_rules('STATUS','STATUS','trim|required');
        $this->form_validation->set_rules('DESC','DESC','trim');


        if ( $this->form_validation->run() ) {   

            $this->db->insert('logs',array(
                'REFID' => $this->input->post('REFID'),
                'LOGSOURCE' => $this->input->post('SOURCE'),
                'LOGBY' => $this->input->post('LOGBY'),
                'LOGSTATUS' => $this->input->post('STATUS'),
                'LOGDESC' => $this->input->post('DESC'),
                'LOGDATE' => date('Y-m-d H:i:s',time())
            ));
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

	
   

    public function Notify(){

        $data = array('ERROR' => '', 'SUCCESS'=> array('ATTEMP'=> 0));    

        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('TITLE','TITLE','trim|required');
        $this->form_validation->set_rules('SOURCE','SOURCE','trim|required');
        $this->form_validation->set_rules('REFID','REFID','trim|required');
        $this->form_validation->set_rules('STATUS','STATUS','trim|required');
        $this->form_validation->set_rules('SENDERID','SENDERID','trim|required');
        $this->form_validation->set_rules('RECEIVERLEVEL','RECEIVERLEVEL','trim|required');
        
        if ( $this->form_validation->run() ) {  
            
            $template = $this->Notification_Template(
                $this->input->post('SOURCE'), 
                $this->input->post('REFID'), 
                $this->input->post('STATUS'),
                $this->input->post('SENDERID')
            );


            // notification
            if( !is_numeric($this->input->post('RECEIVERLEVEL'))){
                $sql = $this->db->query("SELECT U.MOBILENO, T.TOKEN 
                    FROM users U 
                    INNER JOIN usertoken T  ON T.USERID = U.ID 
                    WHERE U.USERLEVEL=? AND U.ISACTIVE=1 AND T.CANCELLED=0", array( $this->input->post('RECEIVERLEVEL') ))->result();
            }
            else{
                $sql = $this->db->query("SELECT U.MOBILENO, T.TOKEN 
                    FROM users U 
                    INNER JOIN usertoken T  ON T.USERID = U.ID 
                    WHERE U.ID=? AND U.ISACTIVE=1 AND T.CANCELLED=0", array( $this->input->post('RECEIVERLEVEL') ))->result();
            }
    
            foreach ($sql as $key => $value) {
                $value->MOBILENO = preg_replace('/\D/', '', trim($value->MOBILENO));

                if( $value->TOKEN && $template ){

                    $this->FCM(
                        $value->TOKEN, 
                        $this->input->post('TITLE'), 
                        $template['BODY'],
                        $template['ICON'],
                        $template['ACTION']
                    ); 
                }       
            }

            // mobile
            if( !is_numeric($this->input->post('RECEIVERLEVEL'))){
                $sql = $this->db->query("SELECT U.MOBILENO FROM users U WHERE U.USERLEVEL=? AND U.ISACTIVE=1", array( $this->input->post('RECEIVERLEVEL') ))->result();
            }
            else{
                $sql = $this->db->query("SELECT U.MOBILENO FROM users U WHERE U.ID=? AND U.ISACTIVE=1", array( $this->input->post('RECEIVERLEVEL') ))->result();
            }
    
            foreach ($sql as $key => $value) {
                $value->MOBILENO = preg_replace('/\D/', '', trim($value->MOBILENO));

                if ( strlen($value->MOBILENO) == 11 && $template){

                    $this->SMS(
                        $this->input->post('TITLE'), 
                        $this->input->post('REFID'), 
                        $value->MOBILENO, 
                        $this->input->post('TITLE')."\n\n".$template['BODY']
                    );
                }   
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }



    private function Notification_Template($source, $refid, $status, $senderID){

        $data = array(
            'BODY' => '',
            'ICON' => '',
            'ACTION' => ''
        );

        $sender = $this->db->query("SELECT NAME, AVATAR FROM users WHERE ID=? LIMIT 1",array($senderID))->row();

        if( $sender ){
            $data['ICON'] = $sender->AVATAR ? base_url($sender->AVATAR).'?v='.date('YmdHis',time()) : 'https://sales.cerebrodiagnostics.com/assets/images/logo.png';
        }

        if( $source == 'SO' ){

            $sql = $this->db->query("SELECT O.*,
                    C.CUSTOMERNAME, U.NAME
                FROM orders O
                INNER JOIN customers C ON C.ID = O.CUSTOMERID
                INNER JOIN users U ON U.ID = O.ORDEREDBY
                WHERE O.ID=? LIMIT 1",array($refid))->row();

            if( $sql ){
                if( $status == 'POST'){
                    $data['BODY'] = "SO No.: ".$sql->ID;                    
                    $data['BODY'] .= "\nClient: ".$sql->CUSTOMERNAME;                    
                    $data['BODY'] .= "\nPO No.: ".$sql->PONO;
                    $data['BODY'] .= "\nAmount: ". number_format($sql->TOTALAMOUNT, 2);
                    $data['BODY'] .= "\nSO By: ".$sql->NAME;
                    $data['BODY'] .= "\n\n[SYSTEM GENERATED]";
                    $data['ACTION'] = base_url('#!/sales-order/'.$sql->ID);
                }
                else {
                    return null;
                }
            }
            else{
                return null;
            }
        }
        else if( $source == 'STOCK-OUT' ){

            $sql = $this->db->query("SELECT O.*, U.NAME
                FROM stockout O
                INNER JOIN users U ON U.ID = O.SALESREPID
                WHERE O.ID=? LIMIT 1",array($refid))->row();

            $sql1 = $this->db->query("SELECT SOID FROM stockoutdetails  WHERE HEADERID=? AND CANCELLED=0  GROUP BY SOID ORDER BY SOID", array($refid))->result();
            $soList = [];
            foreach ($sql1 as $key => $value) { $soList[] = $value->SOID; }
            
            if( $sql && $soList ){

                if( $status == 'POST'){

                    $data['BODY'] = "Good day ".$sql->NAME." your SO No.: ".implode(',', $soList)." are now prepared and pending for invoice. ";      
                    $data['BODY'] .= "Please visit the website for more information.";    
                    $data['BODY'] .= "\n\n[SYSTEM GENERATED]";  
                    $data['ACTION'] = base_url();
                }
                else {
                    return null;
                }

            }
            else{
                return null;
            }
        }

        return $data;
    }



    private function FCM($token, $title='', $body='', $icon='', $clickAction=''){
        
        $fields  = array(
            "to" => $token,
            "notification" => array(
                "body"          => $body,
                "title"         => $title,
                "click_action"  => $clickAction,
                "icon"          => $icon,
                "sound"         => "default"
            ),
            "priority"          => "high"
        );

        
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/fcm/send");
        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: key=' . $this->FCMKey,
            'Content-Type:application/json'
        ));

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

        $result = curl_exec($ch);
        if ($result === FALSE) {
            //die('Problem occurred: ' . curl_error($ch));
        }
        
        curl_close($ch);
        
        return $result;
    }


    private function SMS($title, $headerID, $mobileno, $body){

        $sms = array(
            'CLIENT'        => "Sales Management System",
            'TITLE'         => $title. date('Y_m_d h_i_s', time()),
            'HEADERID'      => $headerID,
            'MOBILENO'      => $mobileno,
            'BODY'          => $body,
            'DATETOPROCESS' => date("Y-m-d H:i:s", time()),
            'DATECREATED'   => date("Y-m-d H:i:s", time()),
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

            if ($result === FALSE) {  }
            else{   }
        }
    }



}

?>
