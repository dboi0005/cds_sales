<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_billing extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }



    public function Search(){

        $sql = $this->db->query("SELECT I.ID, I.CSINO, I.DELIVERYDATE, I.TERMS, I.TOTALAMOUNT, I.ISPAID, I.ISPARTIAL,
                C.CUSTOMERNAME,
                (SELECT SUM(RD.NETAMOUNT) 
                    FROM receipt R
                    LEFT JOIN receiptdetails RD ON RD.RECEIPTID = R.ID
                    WHERE R.POSTED=1 AND RD.INVOICEID=I.ID AND RD.CANCELLED=0  LIMIT 1) AS PAIDAMOUNT
                    
            FROM invoicing I
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            WHERE C.ID=? AND I.DELIVERYDATE BETWEEN ? AND ? AND I.POSTED=1 AND I.CANCELLED=0 
            ORDER BY I.CSINO DESC", array(
                $_POST['customerID'],
                date('Y-m-d',strtotime($_POST['dateFrom'])),  
                date('Y-m-d',strtotime($_POST['dateTo']))
            ))->result();

        foreach ($sql as $key => $value) {
            $value->DUEDATE = date('Y-m-d',strtotime('+'. $value->TERMS.' days '.$value->DELIVERYDATE));

            if( date('Y-m-d',strtotime($value->DUEDATE)) < date('Y-m-d',time()) ){
                $value->isDue = TRUE;
            }
            else{
                $value->isDue = FALSE;
            }

            $diff = date_diff( date_create(date('Y-m-d',strtotime($value->DELIVERYDATE))), date_create(date('Y-m-d', time())) );
            $value->AGE = $diff->format("%a");
            
            $diffDynamic = date_diff( date_create(date('Y-m-d',strtotime($value->DELIVERYDATE))), date_create(date('Y-m-d', strtotime($_POST['dateTo']))) );
            $value->AGEDYNAMIC = $diffDynamic->format("%a");
        }

        return $sql;
    }

    public function List(){ }


    public function Form($ID){}


    public function Submit_Form(){ }


    public function Submit_Cancel(){ }

}


?>