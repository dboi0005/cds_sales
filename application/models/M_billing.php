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

    public function Billing_List(){

        $invoice_print = [];

        // if direct invoice
        $sql_direct_invoice = $this->db->query("SELECT DISTINCT I.ID, I.CSINO, I.DELIVERYDATE, DATEDIFF(CURDATE(),I.DELIVERYDATE) AS AGEDAY, I.TERMS, I.TOTALAMOUNT, I.CUSTOMERID, C.CUSTOMERNAME, C.REPRESENTATIVE, C.DESIGNATION
            FROM invoicing I
            INNER JOIN customers C ON I.CUSTOMERID = C.ID
            WHERE I.TERMS IS NOT NULL AND I.CANCELLED=0 AND I.POSTED=1 AND
            I.DELIVERYDATE IN ( SELECT DELIVERYDATE FROM invoicing WHERE DELIVERYDATE>=? and DELIVERYDATE<=? )
            AND (I.CUSTOMERID=?) ORDER BY I.ID DESC",array(
                $_POST['DATE_FROM'], 
                $_POST['DATE_TO'],
                $_POST['CUSTOMERID'] 
        ))->result();

        foreach($sql_direct_invoice as $value){
            $direct_invoice = array(
                'ID'             => $value->ID,
                'CSINO'          => $value->CSINO,
                'DELIVERYDATE'   => $value->DELIVERYDATE,
                'TERMS'          => $value->TERMS,
                'AGEDAY'         => $value->AGEDAY,
                'CUSTOMERID'     => $value->CUSTOMERID,
                'CUSTOMERNAME'   => $value->CUSTOMERNAME,
                'REPRESENTATIVE' => $value->REPRESENTATIVE,
                'DESIGNATION'    => $value->DESIGNATION,
                'TOTALAMOUNT'    => $value->TOTALAMOUNT
            );
            array_push($invoice_print,$direct_invoice);
        }

        // if process invoice
        $sql_process_invoice = $this->db->query("SELECT DISTINCT I.ID, I.CSINO, I.DELIVERYDATE, DATEDIFF(CURDATE(),I.DELIVERYDATE) AS AGEDAY, O.TERMS, I.CUSTOMERID, C.CUSTOMERNAME, C.REPRESENTATIVE, C.DESIGNATION, I.TOTALAMOUNT
            FROM invoicing I
            INNER JOIN customers C ON I.CUSTOMERID = C.ID
            INNER JOIN invoicingdetails INV ON I.ID = INV.INVOICEID
            INNER JOIN stockoutdetails SD ON INV.STOCKOUTID = SD.STOCKOUTID
            INNER JOIN orders O ON SD.ORDERID = O.ID
            WHERE I.TERMS IS NULL AND I.CANCELLED=0 AND I.POSTED=1 AND
            I.DELIVERYDATE IN ( SELECT DELIVERYDATE FROM invoicing WHERE DELIVERYDATE>=? and DELIVERYDATE<=? )
            AND (I.CUSTOMERID=?) ORDER BY I.ID DESC",array(
                $_POST['DATE_FROM'], 
                $_POST['DATE_TO'],
                $_POST['CUSTOMERID'] 
        ))->result();

        foreach($sql_process_invoice as $value){
            $process_invoice = array(
                'ID'             => $value->ID,
                'CSINO'          => $value->CSINO,
                'DELIVERYDATE'   => $value->DELIVERYDATE,
                'TERMS'          => $value->TERMS,
                'AGEDAY'         => $value->AGEDAY,
                'CUSTOMERID'     => $value->CUSTOMERID,
                'CUSTOMERNAME'   => $value->CUSTOMERNAME,
                'REPRESENTATIVE' => $value->REPRESENTATIVE,
                'DESIGNATION'    => $value->DESIGNATION,
                'TOTALAMOUNT'    => $value->TOTALAMOUNT
            );
            array_push($invoice_print,$process_invoice);
        }
     
        $set_billing = array_unique($invoice_print, SORT_REGULAR);

        return array('LIST'=>$set_billing);         
    }

    public function User_Level(){

        $sql = $this->db->query("SELECT DISTINCT CATEGORYNAME FROM usercategories WHERE ID=? AND CANCELLED=0", array($_POST['USERCATEGORIESID']))->row();

        return array('LIST' => $sql);
    } 

}