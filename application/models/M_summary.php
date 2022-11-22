<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_summary extends CI_Model{

    function __construct(){ 
 
        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Summary_List(){

        $sql = $this->db->query("SELECT I.ID, I.DELIVERYDATE, I.CUSTOMERID, C.CUSTOMERNAME, INV.PONO, INV.ORDEREDBY, U.NAME, INV.ITEMID, IT.ITEM_NAME, INV.INVOICEQUANTITY, INV.PRICE, INV.VAT, INV.VATAMOUNT, INV.NETOFVAT, INV.AMOUNT
            FROM invoicing I
            INNER JOIN invoicingdetails INV ON I.ID = INV.INVOICEID
            INNER JOIN customers C ON I.CUSTOMERID = C.ID
            INNER JOIN users U ON INV.ORDEREDBY = U.ID 
            INNER JOIN items IT ON INV.ITEMID = IT.ID
            WHERE INV.AMOUNT IS NOT NULL AND I.CANCELLED=0 AND 
            I.DELIVERYDATE IN ( SELECT DELIVERYDATE FROM invoicing WHERE DELIVERYDATE>=? and DELIVERYDATE<=? )
            AND (I.ID LIKE? or I.DELIVERYDATE LIKE? or C.CUSTOMERNAME LIKE? or INV.PONO LIKE? or U.NAME LIKE? or IT.ITEM_NAME LIKE? or INV.INVOICEQUANTITY LIKE? or INV.PRICE LIKE? or INV.NETOFVAT LIKE? or INV.AMOUNT LIKE?) ORDER BY I.ID DESC",array( 
                $_POST['DATE_FROM'],
                $_POST['DATE_TO'], 
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%', 
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%' 

        ))->result();

        return array('LIST'=>$sql);        
    }

}