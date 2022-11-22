<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_inventory extends CI_Model{

    function __construct(){ 
 
        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Inventory_List(){

        $sql = $this->db->query("SELECT DISTINCT I.ID, I.ITEM_NAME, 
        (select SUM(OD.QUANTITY) FROM orderdetails OD INNER JOIN orders O ON OD.HEADERID = O.ID 
        WHERE OD.ITEMID = I.ID AND O.PODATE>=? AND O.PODATE<=? AND O.POSTED=1 AND O.CANCELLED=0 ) as QUANTITY,
        (select SUM(SD.STOCKOUTQUANTITY) FROM stockoutdetails SD INNER JOIN stockout S ON SD.STOCKOUTID = S.ID 
        WHERE SD.ITEMID = I.ID AND S.STOCKOUTDATE>=? AND S.STOCKOUTDATE<=? AND S.POSTED=1 AND S.CANCELLED=0 ) as STOCKOUTQUANTITY,
        (select SUM(D.INVOICEQUANTITY) FROM invoicingdetails D INNER JOIN invoicing INV ON D.INVOICEID = INV.ID 
        WHERE D.ITEMID = I.ID AND INV.DELIVERYDATE>=? AND INV.DELIVERYDATE<=? AND INV.POSTED=1 AND INV.CANCELLED=0 ) as INVOICEQUANTITY
        FROM items I 
        WHERE I.CANCELLED=0 AND (I.ID LIKE? or I.ITEM_NAME LIKE?) ORDER BY I.ITEM_NAME ASC",array(
            $_POST['DATE_FROM'],
            $_POST['DATE_TO'],
            $_POST['DATE_FROM'],
            $_POST['DATE_TO'], 
            $_POST['DATE_FROM'],
            $_POST['DATE_TO'],
            '%'.$_POST['name'].'%', 
            '%'.$_POST['name'].'%'

        ))->result();

        return array('LIST'=>$sql);        
    }

}