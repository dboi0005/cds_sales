<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_salessummary extends CI_Model{

    function __construct(){ 
 
        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Sales_Summary_List(){

        
        if( $_POST['CUSTOMERID'] > 0 && $_POST['MACHINEID'] == 0 ){

            $sql = $this->db->query("SELECT I.ID, I.DELIVERYDATE, INV.ORDEREDBY, C.CUSTOMERNAME, U.NAME, M.MACHINE_NAME, INV.AMOUNT
                FROM invoicing I
                INNER JOIN invoicingdetails INV ON I.ID = INV.INVOICEID
                INNER JOIN customers C ON I.CUSTOMERID = C.ID
                INNER JOIN users U ON INV.ORDEREDBY = U.ID
                INNER JOIN items IT ON INV.ITEMID = IT.ID
                INNER JOIN machines M ON IT.MACHINEID = M.ID
                WHERE INV.AMOUNT IS NOT NULL AND I.CUSTOMERID=? AND I.CANCELLED=0 AND 
                I.DELIVERYDATE IN ( SELECT DELIVERYDATE FROM invoicing WHERE DELIVERYDATE>=? and DELIVERYDATE<=? )
                AND (I.DELIVERYDATE LIKE? or C.CUSTOMERNAME LIKE? or U.NAME LIKE? or M.MACHINE_NAME LIKE? or INV.AMOUNT LIKE?) ORDER BY I.ID DESC",array(
                    $_POST['CUSTOMERID'],
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%', 
                    '%'.$_POST['name'].'%'  

            ))->result();  
 
        }
        elseif( $_POST['CUSTOMERID'] == 0 && $_POST['MACHINEID'] > 0 ){

            $sql = $this->db->query("SELECT I.ID, I.DELIVERYDATE, INV.ORDEREDBY, C.CUSTOMERNAME, U.NAME, M.MACHINE_NAME, INV.AMOUNT
                FROM invoicing I
                INNER JOIN invoicingdetails INV ON I.ID = INV.INVOICEID
                INNER JOIN customers C ON I.CUSTOMERID = C.ID
                INNER JOIN users U ON INV.ORDEREDBY = U.ID
                INNER JOIN items IT ON INV.ITEMID = IT.ID
                INNER JOIN machines M ON IT.MACHINEID = M.ID
                WHERE INV.AMOUNT IS NOT NULL AND IT.MACHINEID=? AND I.CANCELLED=0 AND 
                I.DELIVERYDATE IN ( SELECT DELIVERYDATE FROM invoicing WHERE DELIVERYDATE>=? and DELIVERYDATE<=? )
                AND (I.DELIVERYDATE LIKE? or C.CUSTOMERNAME LIKE? or U.NAME LIKE? or M.MACHINE_NAME LIKE? or INV.AMOUNT LIKE?) ORDER BY I.ID DESC",array(
                    $_POST['MACHINEID'],
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%', 
                    '%'.$_POST['name'].'%' 

            ))->result();

        }
        elseif( $_POST['CUSTOMERID'] > 0 && $_POST['MACHINEID'] > 0 ){

            $sql = $this->db->query("SELECT I.ID, I.DELIVERYDATE, INV.ORDEREDBY, C.CUSTOMERNAME, U.NAME, M.MACHINE_NAME, INV.AMOUNT
                FROM invoicing I
                INNER JOIN invoicingdetails INV ON I.ID = INV.INVOICEID
                INNER JOIN customers C ON I.CUSTOMERID = C.ID
                INNER JOIN users U ON INV.ORDEREDBY = U.ID
                INNER JOIN items IT ON INV.ITEMID = IT.ID
                INNER JOIN machines M ON IT.MACHINEID = M.ID
                WHERE INV.AMOUNT IS NOT NULL AND I.CUSTOMERID=? AND IT.MACHINEID=? AND I.CANCELLED=0 AND 
                I.DELIVERYDATE IN ( SELECT DELIVERYDATE FROM invoicing WHERE DELIVERYDATE>=? and DELIVERYDATE<=? )
                AND (I.DELIVERYDATE LIKE? or C.CUSTOMERNAME LIKE? or U.NAME LIKE? or M.MACHINE_NAME LIKE? or INV.AMOUNT LIKE?) ORDER BY I.ID DESC",array(
                    $_POST['CUSTOMERID'],
                    $_POST['MACHINEID'],
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%', 
                    '%'.$_POST['name'].'%' 

            ))->result();

        }
        else{

            $sql = $this->db->query("SELECT I.ID, I.DELIVERYDATE, INV.ORDEREDBY, C.CUSTOMERNAME, U.NAME, M.MACHINE_NAME, INV.AMOUNT
                FROM invoicing I
                INNER JOIN invoicingdetails INV ON I.ID = INV.INVOICEID
                INNER JOIN customers C ON I.CUSTOMERID = C.ID
                INNER JOIN users U ON INV.ORDEREDBY = U.ID
                INNER JOIN items IT ON INV.ITEMID = IT.ID
                INNER JOIN machines M ON IT.MACHINEID = M.ID
                WHERE INV.AMOUNT IS NOT NULL AND I.CANCELLED=0 AND 
                I.DELIVERYDATE IN ( SELECT DELIVERYDATE FROM invoicing WHERE DELIVERYDATE>=? and DELIVERYDATE<=? )
                AND (I.DELIVERYDATE LIKE? or C.CUSTOMERNAME LIKE? or U.NAME LIKE? or M.MACHINE_NAME LIKE? or INV.AMOUNT LIKE?) ORDER BY I.ID DESC",array(
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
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