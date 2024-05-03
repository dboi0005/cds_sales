<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_support extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    } 

    public function Search_Ticket(){

       
        $sql = $this->db->query("SELECT S.*, C.CUSTOMERNAME, C.ACRONYM 
            FROM support_tickets S
            LEFT JOIN customers C ON C._refid = S.CLIENTID
            WHERE  S.TICKETDATE BETWEEN ? AND ? 
			AND (C.CUSTOMERNAME LIKE ? OR C.ACRONYM LIKE ? OR S.TDESCRIPTION LIKE ? OR S.TSTATUS LIKE ? )
            ORDER BY  S.TICKETDATE DESC ",  array(
				date('Y-m-d 00:00:00',strtotime($_POST['dateFrom'])),  
				date('Y-m-d 23:59:59',strtotime($_POST['dateTo'])), 
				'%'.$_POST['name'].'%',
				'%'.$_POST['name'].'%',
				'%'.$_POST['name'].'%',
				'%'.$_POST['name'].'%'
        	))->result();

        return $sql;
    }

    public function Search_Task(){

       
        $sql = $this->db->query("SELECT S.*, C.CUSTOMERNAME, C.ACRONYM 
            FROM support_tasks S
            LEFT JOIN customers C ON C._refid = S.CLIENTID
            WHERE  (C.CUSTOMERNAME LIKE ? OR C.ACRONYM LIKE ? OR S.TTITLE LIKE ? OR S.TSTATUS LIKE ? )
			AND S.CREATEDDATETIME BETWEEN ? AND ? 
            ORDER BY  S.CREATEDDATETIME DESC ",  array(
				'%'.$_POST['name'].'%',
				'%'.$_POST['name'].'%',
				'%'.$_POST['name'].'%',
				'%'.$_POST['name'].'%',
				date('Y-m-d 00:00:00',strtotime($_POST['dateFrom'])),  
				date('Y-m-d 23:59:59',strtotime($_POST['dateTo']))
        	))->result();

        return $sql;
    }

}
