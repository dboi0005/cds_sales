<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_others extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }


    public function List_Visit_Types(){

        $sql = $this->db->query("SELECT * FROM activityvisit WHERE CANCELLED=0 ORDER BY TYPEOFVISIT")->result();

        return $sql;
    }


    
}

?>