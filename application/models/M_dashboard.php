<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dashboard extends CI_Model{

    function __construct(){ 
        $this->load->database(); 
        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Sales_Month_Total(){
        
        if( $_POST['month'] > 0){
            $searchDate = date('Y-m-d',strtotime($_POST['year'].'-'.$_POST['month'].'-1'));
            $searchDateEnd = date('Y-m-d',strtotime('+1 months '.$searchDate));
            $searchDateEnd = date('Y-m-d',strtotime('-1 days '.$searchDateEnd));
            
            $comDate = date('Y-m-d',strtotime('-1 months '.$searchDate));
            $comDateEnd = date('Y-m-d',strtotime('+1 months '.$comDate));
            $comDateEnd = date('Y-m-d',strtotime('-1 days '.$comDateEnd));
            
        }
        else{
            $searchDate = date('Y-m-d',strtotime($_POST['year'].'-1-1'));
            $searchDateEnd = date('Y-m-d',strtotime('+1 years '.$searchDate));
            $searchDateEnd = date('Y-m-d',strtotime('-1 days '.$searchDateEnd));

            $comDate = date('Y-m-d',strtotime('-1 years '.$searchDate));
            $comDateEnd = date('Y-m-d',strtotime('+1 years '.$comDate));
            $comDateEnd = date('Y-m-d',strtotime('-1 days '.$comDateEnd));
        }

        if( $this->session->isAdmin || $this->session->isSales || $this->session->isSalesManager || $this->session->isAccounting  || $this->session->isPurchasing ){

            $orders = $this->db->query("SELECT COUNT(I.ID) AS TOTAL, SUM(I.TOTALAMOUNT) AS TOTALAMOUNT 
                FROM orders I
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND DATE(I.PODATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND I.ORDEREDBY=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.ORDEREDBY=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND I.ORDEREDBY=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.ORDEREDBY=".$_POST['userID'] : "") )
                , array($searchDate, $searchDateEnd))->row();        
            
            $orders1 = $this->db->query("SELECT SUM(I.TOTALAMOUNT) AS TOTALAMOUNT 
                FROM orders I
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND DATE(I.PODATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND I.ORDEREDBY=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.ORDEREDBY=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND I.ORDEREDBY=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.ORDEREDBY=".$_POST['userID'] : "") )
                ,array($comDate, $comDateEnd))->row();        
                    

            $sales = $this->db->query("SELECT COUNT(I.ID) AS TOTAL, SUM(I.TOTALAMOUNT) AS TOTALAMOUNT
                FROM invoicing I 
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND DATE(I.DELIVERYDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                ,array($searchDate, $searchDateEnd))->row();    

            $sales1 = $this->db->query("SELECT SUM(I.TOTALAMOUNT) AS TOTALAMOUNT
                FROM invoicing I
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND DATE(I.DELIVERYDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                ,array($comDate, $comDateEnd))->row();      


            $collection = $this->db->query("SELECT COUNT(I.ID) AS TOTAL, SUM(I.TOTALNETAMOUNT) AS TOTALNETAMOUNT
                FROM receipt I
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND DATE(I.RECEIPTDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                ,array($searchDate, $searchDateEnd))->row();    

            $collection1 = $this->db->query("SELECT SUM(I.TOTALNETAMOUNT) AS TOTALNETAMOUNT
                FROM receipt I
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND DATE(I.RECEIPTDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                ,array($comDate, $comDateEnd))->row(); 
                

            $deposited = $this->db->query("SELECT COUNT(I.ID) AS TOTAL, SUM(I.CHEQUEAMOUNT) AS TOTALAMOUNT
                FROM receipt I
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND DATE(I.DEPOSITEDDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                ,array($searchDate, $searchDateEnd))->row();  
            
            $depOther = $this->db->query("SELECT COUNT(D.ID) AS TOTAL, SUM(D.CHEQUEAMOUNT) AS TOTALAMOUNT
                FROM receipt I
                INNER JOIN receiptcheques D ON D.RECEIPTID = I.ID
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND D.CANCELLED=0 AND DATE(D.DEPOSITEDDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                ,array($searchDate, $searchDateEnd))->row();  
                
            $deposited1 = $this->db->query("SELECT SUM(I.CHEQUEAMOUNT) AS TOTALAMOUNT
                FROM receipt I
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND DATE(I.DEPOSITEDDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                ,array($comDate, $comDateEnd))->row();  
                
            $depOther1 = $this->db->query("SELECT SUM(D.CHEQUEAMOUNT) AS TOTALAMOUNT
                    FROM receipt I
                    INNER JOIN receiptcheques D ON D.RECEIPTID = I.ID
                    WHERE I.POSTED=1 AND I.CANCELLED=0 AND D.CANCELLED=0 AND DATE(D.DEPOSITEDDATE) BETWEEN ? AND ? "
                    .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                    .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                    ,array($comDate, $comDateEnd))->row();  
        }
        else{
            $orders = null;
            $orders1 = null;
            $sales = null;
            $sales1 = null;
            $collection = null;
            $collection1 = null;
            $deposited = null;
            $depOther = null;
            $deposited1 = null;
            $depOther1 = null;
        }
        
            
            

        return array(
            'MONTH_ORDERS_TOTAL' => isset($orders->TOTAL) ? $orders->TOTAL : 0,
            'MONTH_ORDERS' => isset($orders->TOTALAMOUNT) ? $orders->TOTALAMOUNT : 0,
            'MONTH_ORDERS_COM' => isset($orders1->TOTALAMOUNT) ? $orders1->TOTALAMOUNT : 0,

            'MONTH_SALES_TOTAL' => isset($sales->TOTAL) ? $sales->TOTAL : 0,
            'MONTH_SALES' => isset($sales->TOTALAMOUNT) ? $sales->TOTALAMOUNT : 0,
            'MONTH_SALES_COM' => isset($sales1->TOTALAMOUNT) ? $sales1->TOTALAMOUNT : 0,

            'MONTH_COLLECTION_TOTAL' => isset($collection->TOTAL) ? $collection->TOTAL : 0,
            'MONTH_COLLECTION' => isset($collection->TOTALNETAMOUNT) ? $collection->TOTALNETAMOUNT : 0,
            'MONTH_COLLECTION_COM' => isset($collection1->TOTALNETAMOUNT) ? $collection1->TOTALNETAMOUNT : 0,

            'MONTH_DEPOSITED_TOTAL' => (isset($deposited->TOTAL) ? $deposited->TOTAL : 0)  + (isset($depOther->TOTAL) ? $depOther->TOTAL : 0),
            'MONTH_DEPOSITED' => (isset($deposited->TOTALAMOUNT) ? $deposited->TOTALAMOUNT : 0) + (isset($depOther->TOTALAMOUNT) ? $depOther->TOTALAMOUNT : 0),
            'MONTH_DEPOSITED_COM' => (isset($deposited1->TOTALAMOUNT) ? $deposited1->TOTALAMOUNT : 0) + (isset($depOther1->TOTALAMOUNT) ? $depOther1->TOTALAMOUNT : 0)
        );
    }


    public function Top_Details(){

        if( $_POST['month'] > 0){
            $searchDate = date('Y-m-d',strtotime($_POST['year'].'-'.$_POST['month'].'-1'));
            $searchDateEnd = date('Y-m-d',strtotime('+1 months '.$searchDate));
            $searchDateEnd = date('Y-m-d',strtotime('-1 days '.$searchDateEnd));
            
            $comDate = date('Y-m-d',strtotime('-1 months '.$searchDate));
            $comDateEnd = date('Y-m-d',strtotime('+1 months '.$comDate));
            $comDateEnd = date('Y-m-d',strtotime('-1 days '.$comDateEnd));
            
        }
        else{
            $searchDate = date('Y-m-d',strtotime($_POST['year'].'-1-1'));
            $searchDateEnd = date('Y-m-d',strtotime('+1 years '.$searchDate));
            $searchDateEnd = date('Y-m-d',strtotime('-1 days '.$searchDateEnd));

            $comDate = date('Y-m-d',strtotime('-1 years '.$searchDate));
            $comDateEnd = date('Y-m-d',strtotime('+1 years '.$comDate));
            $comDateEnd = date('Y-m-d',strtotime('-1 days '.$comDateEnd));
        }


        if( $this->session->isAdmin || $this->session->isSales || $this->session->isAccounting   || $this->session->isPurchasing ){

            $class = $this->db->query("SELECT M.MACHINE_NAME, SUM(D.QUANTITY) AS TOTAL_QTY, SUM(D.AMOUNT) AS TOTAL_AMOUNT
                FROM invoicing A
                INNER JOIN invoicingdetails D ON D.INVOICEID = A.ID
                INNER JOIN items I ON I.ID = D.ITEMID
                INNER JOIN machines M ON M.ID = I.MACHINEID
                WHERE A.POSTED=1 AND A.CANCELLED=0 AND DATE(A.DELIVERYDATE) BETWEEN ? AND ? AND D.CANCELLED=0 "
                .($this->session->isSales ? " AND A.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND A.SALESREPID=".$_POST['userID'] : "") ) 
                .($this->session->isSalesManager ? " AND A.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND A.SALESREPID=".$_POST['userID'] : "") ) ." 
                GROUP BY M.MACHINE_NAME
                ORDER BY SUM(D.AMOUNT) DESC", array($searchDate, $searchDateEnd ))->result(); 

            $client = $this->db->query("SELECT A.CUSTOMERID, C.CUSTOMERNAME, SUM(A.TOTALAMOUNT) AS TOTAL_AMOUNT
                FROM invoicing A
                INNER JOIN customers C ON C.ID = A.CUSTOMERID
                WHERE A.POSTED=1 AND A.CANCELLED=0 AND DATE(A.DELIVERYDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND A.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND A.SALESREPID=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND A.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND A.SALESREPID=".$_POST['userID'] : "") )."
                GROUP BY A.CUSTOMERID, C.CUSTOMERNAME
                ORDER BY SUM(A.TOTALAMOUNT) DESC", array($searchDate, $searchDateEnd ))->result(); 

            foreach ($client as $key => $value) {

                $sql = $this->db->query("SELECT SUM(A.TOTALNETAMOUNT) AS TOTAL_AMOUNT
                    FROM receipt A
                    WHERE A.POSTED=1 AND A.CUSTOMERID=? AND A.CANCELLED=0 AND DATE(A.RECEIPTDATE) BETWEEN ? AND ?  ", 
                    array($value->CUSTOMERID, $searchDate, $searchDateEnd ))->row(); 

                if( $sql ){
                    $value->COLLECTION_AMOUNT = $sql->TOTAL_AMOUNT;
                }
                else{
                    $value->COLLECTION_AMOUNT = 0;
                }
            }

            $orderRep = $this->db->query("SELECT U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION, U.FLCHAR, SUM(A.TOTALAMOUNT) AS TOTAL_AMOUNT
                FROM orders A
                INNER JOIN users U ON U.ID = A.ORDEREDBY
                WHERE A.POSTED=1 AND A.CANCELLED=0 AND DATE(A.PODATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND A.ORDEREDBY=".$this->session->ID : ($_POST['userID'] > 0 ? " AND A.ORDEREDBY=".$_POST['userID'] : "") )."
                GROUP BY A.ORDEREDBY
                ORDER BY SUM(A.TOTALAMOUNT) DESC", array($searchDate, $searchDateEnd ))->result(); 

            $salesRep = $this->db->query("SELECT U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION, U.FLCHAR, SUM(A.TOTALAMOUNT) AS TOTAL_AMOUNT
                FROM invoicing A
                INNER JOIN users U ON U.ID = A.SALESREPID
                WHERE A.POSTED=1 AND A.CANCELLED=0 AND DATE(A.DELIVERYDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND A.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND A.SALESREPID=".$_POST['userID'] : "") )."
                GROUP BY A.SALESREPID
                ORDER BY SUM(A.TOTALAMOUNT) DESC", array($searchDate, $searchDateEnd ))->result(); 

            $collection = $this->db->query("SELECT U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION, U.FLCHAR, SUM(A.TOTALNETAMOUNT) AS TOTAL_AMOUNT
                FROM receipt A
                INNER JOIN users U ON U.ID = A.SALESREPID
                WHERE A.POSTED=1 AND A.CANCELLED=0 AND DATE(A.RECEIPTDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND A.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND A.SALESREPID=".$_POST['userID'] : "") )."
                GROUP BY A.SALESREPID
                ORDER BY SUM(A.TOTALNETAMOUNT) DESC", array($searchDate, $searchDateEnd ))->result(); 
        }
        else{
            $class = array();
            $client = array();
            $orderRep = array();
            $salesRep = array();
            $collection = array();
        }
            
        return array(
            'CLASSIFICATION' => $class,
            'CLIENT' => $client,
            'ORDERREP' => $orderRep,
            'SALESREP' => $salesRep,
            'COLLECTION' => $collection,
        );

    }


    public function Deposited_List(){

        $data = array();

        if( $_POST['month'] > 0){
            $searchDate = date('Y-m-d',strtotime($_POST['year'].'-'.$_POST['month'].'-1'));
            $searchDateEnd = date('Y-m-d',strtotime('+1 months '.$searchDate));
            $searchDateEnd = date('Y-m-d',strtotime('-1 days '.$searchDateEnd));
            
            $comDate = date('Y-m-d',strtotime('-1 months '.$searchDate));
            $comDateEnd = date('Y-m-d',strtotime('+1 months '.$comDate));
            $comDateEnd = date('Y-m-d',strtotime('-1 days '.$comDateEnd));
            
        }
        else{
            $searchDate = date('Y-m-d',strtotime($_POST['year'].'-1-1'));
            $searchDateEnd = date('Y-m-d',strtotime('+1 years '.$searchDate));
            $searchDateEnd = date('Y-m-d',strtotime('-1 days '.$searchDateEnd));

            $comDate = date('Y-m-d',strtotime('-1 years '.$searchDate));
            $comDateEnd = date('Y-m-d',strtotime('+1 years '.$comDate));
            $comDateEnd = date('Y-m-d',strtotime('-1 days '.$comDateEnd));
        }

        $deposited = $this->db->query("SELECT I.ID, I.PAYMENTTYPE, I.BANKNAME, I.CHEQUENO, I.CHEQUEDATETIME, I.CHEQUEAMOUNT, I.DEPOSITEDDATE, C.CUSTOMERNAME
                FROM receipt I
                INNER JOIN customers C ON C.ID = I.CUSTOMERID
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND DATE(I.DEPOSITEDDATE) BETWEEN ? AND ? "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
                ,array($searchDate, $searchDateEnd))->result(); 
                
        foreach ($deposited as $key => $value) {
            $data[] = array(
                'ID' => $value->ID,
                'PAYMENTTYPE' => $value->PAYMENTTYPE,
                'CUSTOMERNAME' => $value->CUSTOMERNAME,
                'BANKNAME' => $value->BANKNAME,
                'CHEQUENO' => $value->CHEQUENO,
                'CHEQUEDATETIME' => $value->CHEQUEDATETIME,
                'CHEQUEAMOUNT' => $value->CHEQUEAMOUNT,
                'DEPOSITEDDATE' => $value->DEPOSITEDDATE
            );
        }
            
        $depOther = $this->db->query("SELECT I.ID, D.BANKNAME, D.CHEQUENO, D.CHEQUEDATE, D.CHEQUEAMOUNT, D.DEPOSITEDDATE, C.CUSTOMERNAME
            FROM receipt I
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            INNER JOIN receiptcheques D ON D.RECEIPTID = I.ID
            WHERE I.POSTED=1 AND I.CANCELLED=0 AND D.CANCELLED=0 AND DATE(D.DEPOSITEDDATE) BETWEEN ? AND ? "
            .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
            .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : "") )
            ,array($searchDate, $searchDateEnd))->result(); 
            
        foreach ($depOther as $key => $value) {
            $data[] = array(
                'ID' => $value->ID,
                'PAYMENTTYPE' => 'CHEQUE',
                'CUSTOMERNAME' => $value->CUSTOMERNAME,
                'BANKNAME' => $value->BANKNAME,
                'CHEQUENO' => $value->CHEQUENO,
                'CHEQUEDATETIME' => $value->CHEQUEDATE,
                'CHEQUEAMOUNT' => $value->CHEQUEAMOUNT,
                'DEPOSITEDDATE' => $value->DEPOSITEDDATE
            );
        }

        return $data;
    }


	public function Deposited_List_All(){

        $data = array();


        $deposited = $this->db->query("SELECT I.ID, I.PAYMENTTYPE, I.BANKNAME, I.CHEQUENO, I.CHEQUEDATETIME, I.CHEQUEAMOUNT, I.DEPOSITEDDATE, C.CUSTOMERNAME
                FROM receipt I
                INNER JOIN customers C ON C.ID = I.CUSTOMERID
                WHERE I.POSTED=1 AND I.CANCELLED=0  AND I.DEPOSITEDDATE IS NOT NULL "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
				.($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
				." ORDER BY  I.DEPOSITEDDATE DESC 
				LIMIT ? OFFSET ? "
                ,array($_POST['limit'], $_POST['row']))->result(); 
                
        foreach ($deposited as $key => $value) {
            $data[] = array(
                'ID' => $value->ID,
                'PAYMENTTYPE' => $value->PAYMENTTYPE,
                'CUSTOMERNAME' => $value->CUSTOMERNAME,
                'BANKNAME' => $value->BANKNAME,
                'CHEQUENO' => $value->CHEQUENO,
                'CHEQUEDATETIME' => $value->CHEQUEDATETIME,
                'CHEQUEAMOUNT' => $value->CHEQUEAMOUNT,
                'DEPOSITEDDATE' => $value->DEPOSITEDDATE
            );
        }
            
        $depOther = $this->db->query("SELECT I.ID, D.BANKNAME, D.CHEQUENO, D.CHEQUEDATE, D.CHEQUEAMOUNT, D.DEPOSITEDDATE, C.CUSTOMERNAME
            FROM receipt I
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            INNER JOIN receiptcheques D ON D.RECEIPTID = I.ID
            WHERE I.POSTED=1 AND I.CANCELLED=0 AND D.CANCELLED=0 AND D.DEPOSITEDDATE IS NOT NULL "
            .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
			.($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
			." ORDER BY  D.DEPOSITEDDATE DESC 
			LIMIT ? OFFSET ? "
            ,array($_POST['limit'], $_POST['row']))->result(); 
            
        foreach ($depOther as $key => $value) {
            $data[] = array(
                'ID' => $value->ID,
                'PAYMENTTYPE' => 'CHEQUE',
                'CUSTOMERNAME' => $value->CUSTOMERNAME,
                'BANKNAME' => $value->BANKNAME,
                'CHEQUENO' => $value->CHEQUENO,
                'CHEQUEDATETIME' => $value->CHEQUEDATE,
                'CHEQUEAMOUNT' => $value->CHEQUEAMOUNT,
                'DEPOSITEDDATE' => $value->DEPOSITEDDATE
            );
        }

        return $data;
    }



    public function Undeposited_List(){

        $data = array(
			'month' => array(),
			'all' => array()
		);

        if( $_POST['month'] > 0){
            $searchDate = date('Y-m-d',strtotime($_POST['year'].'-'.$_POST['month'].'-1'));
            $searchDateEnd = date('Y-m-d',strtotime('+1 months '.$searchDate));
            $searchDateEnd = date('Y-m-d',strtotime('-1 days '.$searchDateEnd));
            
            $comDate = date('Y-m-d',strtotime('-1 months '.$searchDate));
            $comDateEnd = date('Y-m-d',strtotime('+1 months '.$comDate));
            $comDateEnd = date('Y-m-d',strtotime('-1 days '.$comDateEnd));
            
        }
        else{
            $searchDate = date('Y-m-d',strtotime($_POST['year'].'-1-1'));
            $searchDateEnd = date('Y-m-d',strtotime('+1 years '.$searchDate));
            $searchDateEnd = date('Y-m-d',strtotime('-1 days '.$searchDateEnd));

            $comDate = date('Y-m-d',strtotime('-1 years '.$searchDate));
            $comDateEnd = date('Y-m-d',strtotime('+1 years '.$comDate));
            $comDateEnd = date('Y-m-d',strtotime('-1 days '.$comDateEnd));
        }


        $deposited = $this->db->query("SELECT I.ID, I.PAYMENTTYPE, I.BANKNAME, I.CHEQUENO, I.CHEQUEDATETIME, I.CHEQUEAMOUNT, I.DEPOSITEDDATE, C.CUSTOMERNAME
                FROM receipt I
                INNER JOIN customers C ON C.ID = I.CUSTOMERID
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND DATE(I.CHEQUEDATETIME) BETWEEN ? AND ?  AND I.DEPOSITEDDATE IS NULL "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
                .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
                ,array($searchDate, $searchDateEnd))->result(); 
                
        foreach ($deposited as $key => $value) {
            $data['month'][] = array(
                'ID' => $value->ID,
                'PAYMENTTYPE' => $value->PAYMENTTYPE,
                'CUSTOMERNAME' => $value->CUSTOMERNAME,
                'BANKNAME' => $value->BANKNAME,
                'CHEQUENO' => $value->CHEQUENO,
                'CHEQUEDATETIME' => $value->CHEQUEDATETIME,
                'CHEQUEAMOUNT' => $value->CHEQUEAMOUNT
            );
        }

            
        $depOther = $this->db->query("SELECT I.ID, D.BANKNAME, D.CHEQUENO, D.CHEQUEDATE, D.CHEQUEAMOUNT, D.DEPOSITEDDATE, C.CUSTOMERNAME
            FROM receipt I
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            INNER JOIN receiptcheques D ON D.RECEIPTID = I.ID
            WHERE I.POSTED=1 AND I.CANCELLED=0 AND D.CANCELLED=0 AND DATE(D.CHEQUEDATE) BETWEEN ? AND ? AND D.DEPOSITEDDATE IS NULL "
            .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
            .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
            ,array($searchDate, $searchDateEnd))->result(); 
            
        foreach ($depOther as $key => $value) {
            $data['month'][] = array(
                'ID' => $value->ID,
                'PAYMENTTYPE' => 'CHEQUE',
                'CUSTOMERNAME' => $value->CUSTOMERNAME,
                'BANKNAME' => $value->BANKNAME,
                'CHEQUENO' => $value->CHEQUENO,
                'CHEQUEDATETIME' => $value->CHEQUEDATE,
                'CHEQUEAMOUNT' => $value->CHEQUEAMOUNT
            );
        }

		// ---------- ALL
		$deposited1 = $this->db->query("SELECT I.ID, I.PAYMENTTYPE, I.BANKNAME, I.CHEQUENO, I.CHEQUEDATETIME, I.CHEQUEAMOUNT, I.DEPOSITEDDATE, C.CUSTOMERNAME
                FROM receipt I
                INNER JOIN customers C ON C.ID = I.CUSTOMERID
                WHERE I.POSTED=1 AND I.CANCELLED=0 AND I.DEPOSITEDDATE IS NULL AND I.CHEQUEAMOUNT > 0 "
                .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
                .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
                )->result(); 

		foreach ($deposited1 as $key => $value) {
			$data['all'][] = array(
				'ID' => $value->ID,
				'PAYMENTTYPE' => $value->PAYMENTTYPE,
				'CUSTOMERNAME' => $value->CUSTOMERNAME,
				'BANKNAME' => $value->BANKNAME,
				'CHEQUENO' => $value->CHEQUENO,
				'CHEQUEDATETIME' => $value->CHEQUEDATETIME,
				'CHEQUEAMOUNT' => $value->CHEQUEAMOUNT
			);
		}

		$depOther1 = $this->db->query("SELECT I.ID, D.BANKNAME, D.CHEQUENO, D.CHEQUEDATE, D.CHEQUEAMOUNT, D.DEPOSITEDDATE, C.CUSTOMERNAME
            FROM receipt I
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            INNER JOIN receiptcheques D ON D.RECEIPTID = I.ID
            WHERE I.POSTED=1 AND I.CANCELLED=0 AND D.CANCELLED=0 AND D.DEPOSITEDDATE IS NULL AND D.CHEQUEAMOUNT > 0 "
            .($this->session->isSales ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
            .($this->session->isSalesManager ? " AND I.SALESREPID=".$this->session->ID : ($_POST['userID'] > 0 ? " AND I.SALESREPID=".$_POST['userID'] : ""))
            )->result(); 
            
        foreach ($depOther1 as $key => $value) {
            $data['all'][] = array(
                'ID' => $value->ID,
                'PAYMENTTYPE' => 'CHEQUE',
                'CUSTOMERNAME' => $value->CUSTOMERNAME,
                'BANKNAME' => $value->BANKNAME,
                'CHEQUENO' => $value->CHEQUENO,
                'CHEQUEDATETIME' => $value->CHEQUEDATE,
                'CHEQUEAMOUNT' => $value->CHEQUEAMOUNT
            );
        }

        return $data;
    }



 
}
