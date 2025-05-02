<?php
defined('BASEPATH') OR exit('No direct script access allowed');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT, GET, POST");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, authorization");

class Api extends CI_Controller {

	public function index($i1='', $i2='', $i3='', $i4='', $i5=''){

		if (isset($_SERVER['Authorization'])) {
			$headers = explode(' ', trim($_SERVER["Authorization"]));
		}
		else if (isset($_SERVER["HTTP_AUTHORIZATION"])) {
			$headers = explode(' ', trim($_SERVER["HTTP_AUTHORIZATION"]));
		}
		else if (isset($_SERVER["HTTP_WWW_AUTHENTICATE"])) {
			$headers = explode(' ', trim($_SERVER["HTTP_WWW_AUTHENTICATE"]));
		}
		else if (isset($_SERVER["REDIRECT_HTTP_AUTHORIZATION"])) {
			$headers = explode(' ', trim($_SERVER["REDIRECT_HTTP_AUTHORIZATION"]));
		}
		else{
			$headers = array('','');
		}
		
		if( isset($headers[1]) ){

			if( $headers[1] == 'c3lzdGVtOmNlcmVicm9kaWFnbm9zdGlj' ){
				
				if( $i1 == 'support' && $i2 == 'ticket' ){
					$this->support_ticket();
				}
				else if( $i1 == 'support' && $i2 == 'task' ){
					$this->support_task();
				}
				else{
					echo 'INVALID';
				}
			}
			else{
				echo 'INVALID';
			}
		}
		else{
			echo 'INVALID';
		}
	}


	private function support_ticket(){

		$this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }

		$this->load->library('form_validation');


		$sql = $this->db->query("SELECT ID, TSTATUS, CLIENTMOBILE FROM support_tickets WHERE _refid=?", array($this->input->post('_id')))->row();

		$msg = '';
		$ticketID = null;
		
		if( $sql ){
			
			$this->db->update('support_tickets', array(
				'CLIENTID' => $this->input->post('CLIENTID'),
				'TICKETDATE' => date('Y-m-d H:i:s', strtotime($this->input->post('TICKETDATE'))),
				'TSTATUS' => $this->input->post('STATUS'),
				'TDESCRIPTION' => $this->input->post('DESCRIPTION'),
				'TACTIONDONE' => $this->input->post('ACTIONDONE'),
				'TSYSTEMNAME' => $this->input->post('SYSTEMNAME'),
				'CLIENTMOBILE' => $this->input->post('CLIENTMOBILE'),
				'LOGBY' => $this->input->post('LOGBY')
			), array('ID' => $sql->ID));

			
			if( $sql->TSTATUS != $this->input->post('STATUS') ){

				$msg = "Good Day!\n\nConcern has been changed status from "
				.$sql->TSTATUS." to "
				.$this->input->post('STATUS')." "
				.date('m/d/Y h:ia', strtotime($this->input->post('TICKETDATE')))
				." for ["
				.$this->input->post('SYSTEMNAME')
				."], TN:".$sql->ID."\n\nThank you and keep safe!\n\nCDS-IT";	
			}

		}
		else{

			$this->db->insert('support_tickets', array(
				'_refid' => $this->input->post('_id'),
				'CLIENTID' => $this->input->post('CLIENTID'),
				'TICKETDATE' => date('Y-m-d H:i:s', strtotime($this->input->post('TICKETDATE'))),
				'TSTATUS' => $this->input->post('STATUS'),
				'TDESCRIPTION' => $this->input->post('DESCRIPTION'),
				'TACTIONDONE' => $this->input->post('ACTIONDONE'),
				'TSYSTEMNAME' => $this->input->post('SYSTEMNAME'),
				'CLIENTMOBILE' => $this->input->post('CLIENTMOBILE'),
				'LOGBY' => $this->input->post('LOGBY'),
				'CREATEDDATETIME' => date('Y-m-d H:i:s')
			));

			$ticketID = $this->db->insert_id();

			$msg = "Good Day!\n\nConcern has been acknowledged "
				.date('m/d/Y h:ia', strtotime($this->input->post('TICKETDATE')))
				." for ["
				.$this->input->post('SYSTEMNAME')
				."], TN:".$ticketID."\n\nThank you and keep safe!\n\nCDS-IT";			
		}



		if( !empty($msg) ){

			$listNo = explode(',', $this->input->post('CLIENTMOBILE'));

			foreach( $listNo as $key => $value) {
				if( strlen($value) == 11 ){
					$this->SMS('Support Ticket', $ticketID, $value, $msg );
				}
			}			
		}


		// =================== inform sales representative		
		if( !is_null($ticketID) ){

			$rep = $this->db->query("SELECT U.NAME, U.MOBILENO, C.CUSTOMERNAME
				FROM users U 
				INNER JOIN customers C ON C.SALESREPID = U.ID
				WHERE C._refid=? 
				LIMIT 1",array($this->input->post('CLIENTID')))->row();
	
	
			if( $rep ){
				if( strlen($rep->MOBILENO) == 11 ){
	
					$infoMsg = "Hello ".$rep->NAME."!\n\nConcerns from ".$rep->CUSTOMERNAME." (".$this->input->post('SYSTEMNAME').", TN:".$ticketID.") have been accepted by CDS-IT (".date('m/d/Y h:ia', strtotime($this->input->post('TICKETDATE'))).")";
					$this->SMS('Inform Rep Ticket', 0, $rep->MOBILENO, $infoMsg );
				}
			}
		}


		echo 'OK';
	}


	private function support_task(){

		$this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }

		$this->load->library('form_validation');


		$sql = $this->db->query("SELECT ID, TSTATUS, CLIENTMOBILE FROM support_tasks WHERE _refid=?", array($this->input->post('_id')))->row();

		$msg = '';
		$taskID = null;
		
		if( $sql ){
			
			$this->db->update('support_tasks', array(
				'_ticketid' => $this->input->post('_ticketid'),
				'CLIENTID' => $this->input->post('CLIENTID'),
				'TTASKTYPE' => $this->input->post('TASKTYPE'),
				'TTITLE' => $this->input->post('TITLE'),
				'TPRIORITY' => $this->input->post('PRIORITY'),
				'TSTATUS' => $this->input->post('STATUS'),
				'TSYSTEMNAME' => $this->input->post('SYSTEMNAME'),
				'TSTARTDATE' => !is_null($this->input->post('STARTDATE')) ? date('Y-m-d H:i:s', strtotime($this->input->post('STARTDATE'))) : NULL,
				'TDUEDATE' => !is_null($this->input->post('DUEDATE')) ?  date('Y-m-d H:i:s', strtotime($this->input->post('DUEDATE'))) : NULL,
				'CLIENTMOBILE' => $this->input->post('CLIENTMOBILE'),
				'ASSIGNTO' => $this->input->post('ASSIGNTO'),
				'CREATEDDATETIME' => !is_null($this->input->post('CREATEDDATETIME')) ? date('Y-m-d H:i:s', strtotime($this->input->post('CREATEDDATETIME'))) : NULL,
			), array('ID' => $sql->ID));

			
			if( $sql->TSTATUS != $this->input->post('STATUS') ){

				$msg = "Good Day!\n\nConcern ".$this->input->post('TITLE')." has been changed status to "
					.$this->input->post('STATUS');
				
				$msg .= ", Task:".$sql->ID."\n\nThank you and keep safe!\n\nCDS-IT";		
			}

		}
		else{

			$this->db->insert('support_tasks', array(
				'_refid' => $this->input->post('_id'),
				'_ticketid' => $this->input->post('_ticketid'),
				'CLIENTID' => $this->input->post('CLIENTID'),
				'TTASKTYPE' => $this->input->post('TASKTYPE'),
				'TTITLE' => $this->input->post('TITLE'),
				'TPRIORITY' => $this->input->post('PRIORITY'),
				'TSTATUS' => $this->input->post('STATUS'),
				'TSYSTEMNAME' => $this->input->post('SYSTEMNAME'),
				'TSTARTDATE' => !is_null($this->input->post('STARTDATE')) ? date('Y-m-d H:i:s', strtotime($this->input->post('STARTDATE'))) : NULL,
				'TDUEDATE' => !is_null($this->input->post('DUEDATE')) ?  date('Y-m-d H:i:s', strtotime($this->input->post('DUEDATE'))) : NULL,
				'CLIENTMOBILE' => $this->input->post('CLIENTMOBILE'),
				'ASSIGNTO' => $this->input->post('ASSIGNTO'),
				'CREATEDDATETIME' => !is_null($this->input->post('CREATEDDATETIME')) ? date('Y-m-d H:i:s', strtotime($this->input->post('CREATEDDATETIME'))) : NULL,
			));

			$taskID = $this->db->insert_id();

			$msg = "Good Day!\n\nConcern ".$this->input->post('TITLE')." has been added to worklist";


			$msg .=	" ".date('m/d/Y h:ia');		

			$msg .=	" with status ".$this->input->post('STATUS');
			
			$msg .= ", Task:".$taskID."\n\nThank you and keep safe!\n\nCDS-IT";			
		
		}



		if( !empty($msg) ){

			$listNo = explode(',', $this->input->post('CLIENTMOBILE'));

			foreach( $listNo as $key => $value) {
				if( strlen($value) == 11 ){
					$this->SMS('Support Task', $taskID, $value, $msg );
				}
			}			
		}


		// =================== inform sales representative		
		if( !is_null($taskID) ){

			$rep = $this->db->query("SELECT U.NAME, U.MOBILENO, C.CUSTOMERNAME
				FROM users U 
				INNER JOIN customers C ON C.SALESREPID = U.ID
				WHERE C._refid=? 
				LIMIT 1",array($this->input->post('CLIENTID')))->row();
	
	
			if( $rep ){
				if( strlen($rep->MOBILENO) == 11 ){
	
					$infoMsg = "Hello ".$rep->NAME."!\n\n.".$this->input->post('TITLE')." from ".$rep->CUSTOMERNAME." have been added to worklist (".date('m/d/Y h:ia').")";

					$this->SMS('Inform Rep Task', 0, $rep->MOBILENO, $infoMsg );
				}
			}
		}


		echo 'OK';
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
