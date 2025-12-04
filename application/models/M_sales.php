<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_sales extends CI_Model{

    function __construct(){ 
 
        $this->load->database(); 

        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }


    public function Sales_Inventory_Report(){


        $sql = $this->db->query("SELECT I.ITEM_NAME , U.CODE, U.UNIT,

                (SELECT SUM(D.QUANTITY) FROM orders H INNER JOIN orderdetails D ON D.HEADERID=H.ID
                    WHERE H.POSTED=1 AND D.ITEMID=I.ID AND H.PODATE BETWEEN ? AND ? AND D.CANCELLED=0  LIMIT 1) AS SO_QTY,

                (SELECT SUM(D.QUANTITY) 
                    FROM stockout H 
                    INNER JOIN stockoutdetails D ON D.HEADERID=H.ID
                    INNER JOIN orderdetails OD ON OD.ID = D.SODID
                    WHERE H.POSTED=1 AND OD.ITEMID=I.ID AND H.STOCKDATE BETWEEN ? AND ? AND D.CANCELLED=0 LIMIT 1) AS ST_QTY,

                (SELECT SUM(D.QUANTITY) FROM invoicing H INNER JOIN invoicingdetails D ON D.INVOICEID=H.ID
                    WHERE H.POSTED=1 AND D.ITEMID=I.ID AND H.DELIVERYDATE BETWEEN ? AND ? AND D.CANCELLED=0 LIMIT 1) AS INVOICE_QTY,

                (SELECT SUM(D.AMOUNT) FROM invoicing H INNER JOIN invoicingdetails D ON D.INVOICEID=H.ID
                    WHERE H.POSTED=1 AND D.ITEMID=I.ID AND H.DELIVERYDATE BETWEEN ? AND ? AND D.CANCELLED=0 LIMIT 1) AS TOTAL_AMOUNT

            FROM items I 
            LEFT JOIN unit U ON U.ID = I.UNITID
            WHERE I.ITEM_NAME LIKE ? AND  I.CANCELLED=0
            ORDER BY I.ITEM_NAME ",array(
                date('Y-m-d',strtotime($_POST['dateFrom'])), date('Y-m-d',strtotime($_POST['dateTo'])),
                date('Y-m-d',strtotime($_POST['dateFrom'])), date('Y-m-d',strtotime($_POST['dateTo'])),
                date('Y-m-d',strtotime($_POST['dateFrom'])), date('Y-m-d',strtotime($_POST['dateTo'])),
                date('Y-m-d',strtotime($_POST['dateFrom'])), date('Y-m-d',strtotime($_POST['dateTo'])),
                '%'.$_POST['name'].'%'
            ))->result();


        return $sql;
    }



    public function Sales_Register_Report(){

        $sql = $this->db->query("SELECT I.CSINO, I.DELIVERYDATE,
            C.CUSTOMERNAME,S.NAME AS SUPPLIERNAME, C.ACRONYM,
            U.NAME AS SALESREPNAME, U.DESIGNATION, U.AVATAR, U.FLCHAR,
            T.ITEM_NAME, T.COSTING, (T.COSTING * D.QUANTITY) AS COSTING_AMOUNT,
            UU.CODE, UU.UNIT,
            D.QUANTITY,
            D.PRICE,
            D.VATAMOUNT,
            D.AMOUNT


            FROM invoicing I
            INNER JOIN invoicingdetails D ON D.INVOICEID = I.ID
            INNER JOIN items T ON T.ID = D.ITEMID
            LEFT JOIN unit UU ON UU.ID = T.UNITID
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            INNER JOIN users U ON U.ID = I.SALESREPID
            LEFT JOIN supplier S ON S.ID = T.SUPPLIERID 

            WHERE I.DELIVERYDATE BETWEEN ? AND ? 
            AND (I.CSINO = ? OR C.CUSTOMERNAME LIKE ? OR  U.NAME LIKE ? OR T.ITEM_NAME LIKE ?)
            AND I.POSTED=1 AND  I.CANCELLED=0 AND D.CANCELLED=0
            ORDER BY I.CSINO ",array(
                date('Y-m-d',strtotime($_POST['dateFrom'])), date('Y-m-d',strtotime($_POST['dateTo'])),
                $_POST['name'],
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%'
            ))->result();

        return $sql;
    }



    public function Sales_Summary_Report(){

        $arrayData = array(
            date('Y-m-d',strtotime($_POST['dateFrom'])), 
            date('Y-m-d',strtotime($_POST['dateTo'])),
            '%'.$_POST['name'].'%'
        );


        if( !is_null($_POST['customerID']) ){
            $custQry = " AND I.CUSTOMERID=? ";
            $arrayData[] = $_POST['customerID'];
        }
        else{
            $custQry = "";
        }

        if( !is_null($_POST['machineID']) ){
            $machQry = " AND M.ID=? ";
            $arrayData[] = $_POST['machineID'];
        }
        else{
            $machQry = "";
        }

        $sql = $this->db->query("SELECT 
                C.CUSTOMERNAME,
                U.NAME AS SALESREPNAME, U.DESIGNATION, U.AVATAR, U.FLCHAR,
                M.MACHINE_NAME,
                SUM(D.AMOUNT) AS AMOUNT

            FROM invoicing I
            INNER JOIN invoicingdetails D ON D.INVOICEID = I.ID
            INNER JOIN items T ON T.ID = D.ITEMID
            INNER JOIN machines M ON M.ID = T.MACHINEID
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            INNER JOIN users U ON U.ID = I.SALESREPID

            WHERE I.POSTED=1 AND I.DELIVERYDATE BETWEEN ? AND ? 
            AND U.NAME LIKE ? 
            $custQry
            $machQry
            AND I.CANCELLED=0 AND D.CANCELLED=0
            GROUP BY I.CUSTOMERID, I.SALESREPID, M.ID
            ORDER BY C.CUSTOMERNAME, U.NAME, M.MACHINE_NAME ", $arrayData)->result();


        $sql1 = $this->db->query("SELECT 
                C.CUSTOMERNAME,
                M.MACHINE_NAME,
				I.DELIVERYDATE,
                SUM(D.AMOUNT) AS AMOUNT

            FROM invoicing I
            INNER JOIN invoicingdetails D ON D.INVOICEID = I.ID
            INNER JOIN items T ON T.ID = D.ITEMID
            INNER JOIN machines M ON M.ID = T.MACHINEID
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
			INNER JOIN users U ON U.ID = I.SALESREPID
            WHERE I.POSTED=1 AND I.DELIVERYDATE BETWEEN ? AND ? 
			AND U.NAME LIKE ? 
            $custQry
            $machQry
            AND I.CANCELLED=0 AND D.CANCELLED=0
            GROUP BY I.CUSTOMERID, M.ID, MONTH(I.DELIVERYDATE), YEAR(I.DELIVERYDATE)
            ORDER BY C.CUSTOMERNAME, M.MACHINE_NAME ", $arrayData)->result();

        return array('group' => $sql, 'detail' => $sql1);
    }


    public function Sales_AR_Aging_Report(){

        $arrayData = array(
            date('Y-m-d',strtotime($_POST['dateFrom'])), 
            date('Y-m-d',strtotime($_POST['dateTo'])),
            date('Y-m-d',strtotime($_POST['dateFrom'])), 
            date('Y-m-d',strtotime($_POST['dateTo'])),
            $_POST['name'],
            '%'.$_POST['name'].'%'
        );

        if( !is_null($_POST['customerID']) ){
            $custQry = " AND I.CUSTOMERID=? ";
            $arrayData[] = $_POST['customerID'];
        }
        else{
            $custQry = "";
        }
        

        
        $data = array();

        $sql = $this->db->query("SELECT I.ID, I.CSINO, I.DELIVERYDATE, I.TOTALVATAMOUNT, I.TOTALNETOFVAT, I.TOTALAMOUNT, I.POSTED,
            C.CUSTOMERNAME,
            U.NAME AS SALESREPNAME, U.DESIGNATION, U.AVATAR, U.FLCHAR,

            (SELECT SUM(RD.NETAMOUNT) 
                    FROM receipt R 
                    LEFT JOIN receiptdetails RD ON RD.RECEIPTID = R.ID
                    WHERE R.RECEIPTDATE BETWEEN ? AND ? AND RD.INVOICEID=I.ID AND R.CANCELLED=0 AND RD.CANCELLED=0 LIMIT 1) AS PAIDAMOUNT


            FROM invoicing I
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            INNER JOIN users U ON U.ID = I.SALESREPID

            WHERE I.DELIVERYDATE BETWEEN ? AND ? 
            AND (I.CSINO = ? OR U.NAME LIKE ? )
            $custQry
            AND I.CANCELLED=0 
            ORDER BY U.NAME, C.CUSTOMERNAME, I.DELIVERYDATE, I.CSINO ",$arrayData)->result();

        foreach ($sql as $key => $value) {
            $diff = date_diff( date_create(date('Y-m-d',strtotime($value->DELIVERYDATE))), date_create(date('Y-m-d', strtotime($_POST['dateTo']))) );
            $value->AGING = $diff->format("%a");

            if( $_POST['paidStatus'] == 'PAID' ){
                if( $value->TOTALAMOUNT <= $value->PAIDAMOUNT ){ $data[] = $value; }                
            }
            else if( $_POST['paidStatus'] == 'UNPAID'){
                if( $value->PAIDAMOUNT < $value->TOTALAMOUNT || is_null($value->PAIDAMOUNT)  ){ $data[] = $value; }     
            }
            else{
                $data[] = $value;
            }
        }

        return $data;
    }



}
