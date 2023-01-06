<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_activityreport extends CI_Model{

    function __construct(){ 
 
        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Activity_Report_List(){
 
        if($_POST['REPID'] > 0){

            $sql = $this->db->query("SELECT A.*, 
                (SELECT CUSTOMERNAME FROM customers WHERE ID=A.HOSPITALID AND CANCELLED=0) AS HOSPITAL,
                U.NAME, AC.CLASSIFICATION, AV.TYPEOFVISIT 
                FROM activity A
                INNER JOIN users U ON A.SALESREPID = U.ID
                LEFT JOIN activityvisit AV ON A.ACTIVITYVISITID = AV.ID 
                LEFT JOIN activityclassification AC ON A.CLASSIFICATIONID = AC.ID   
                WHERE A.CANCELLED=0 AND U.CANCELLED=0 AND A.SALESREPID=? AND
                A.DATECOVERED IN ( SELECT DATECOVERED FROM activity WHERE DATECOVERED>=? and DATECOVERED<=? )
                AND (A.ID LIKE? or U.NAME LIKE? or A.TERRITORY LIKE? or A.CLIENTNAME LIKE? or A.CLIENTPOSITION LIKE? or AC.CLASSIFICATION LIKE? or AV.TYPEOFVISIT LIKE?) ORDER BY A.ID DESC",array(
                    $_POST['REPID'],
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
                INNER JOIN users U ON A.SALESREPID = U.ID
                LEFT JOIN activityvisit AV ON A.ACTIVITYVISITID = AV.ID 
                LEFT JOIN activityclassification AC ON A.CLASSIFICATIONID = AC.ID  
                WHERE A.CANCELLED=0 AND U.CANCELLED=0 AND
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

}