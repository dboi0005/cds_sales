<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_stockout extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Search(){

        $arrayData = array(
            date('Y-m-d',strtotime($_POST['dateFrom'])),  
            date('Y-m-d',strtotime($_POST['dateTo'])),
            $_POST['name'],    
            '%'.$_POST['name'].'%'
        );
     
                
        $sql = $this->db->query("SELECT S.ID, S.STOCKBY, S.STOCKDATE, S.POSTED, S.POSTEDDATETIME,
                U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION,  U.FLCHAR, C.CUSTOMERNAME,        
                U1.NAME AS STOCKNAME, U1.AVATAR AS AVATAR1, U1.DESIGNATION AS DESIGNATION1, U1.FLCHAR AS FLCHAR1,
                -- (SELECT SUM(QUANTITY)  FROM stockoutdetails STD  WHERE S.ID = STD.HEADERID) AS TOTALQTY,
                -- (SELECT SUM(AMOUNT)  FROM stockoutdetails STD  WHERE S.ID = STD.HEADERID) AS TOTALSTOCKAMOUNT
                SUM(SD.QUANTITY) AS TOTALQTY,SUM(SD.QUANTITY * OD.PRICE ) AS TOTALSTOCKAMOUNT
                
                    
            FROM stockout S
            INNER JOIN stockoutdetails SD ON SD.HEADERID = S.ID
            INNER JOIN orderdetails OD ON OD.ID = SD.SODID
            INNER JOIN items I ON I.ID = OD.ITEMID
            INNER JOIN orders O ON O.ID = OD.HEADERID
            INNER JOIN customers C ON C.ID = O.CUSTOMERID

            INNER JOIN users U ON U.ID = S.SALESREPID 
            INNER JOIN users U1 ON U1.ID = S.STOCKBY 
            WHERE S.STOCKDATE BETWEEN ? AND ? 
            AND (S.ID=? OR O.PONO=? OR U.NAME LIKE ? OR I.ITEM_NAME LIKE ? OR C.CUSTOMERNAME LIKE ? OR C.ACRONYM LIKE ?) 
            AND S.CANCELLED=0
            GROUP BY S.ID
            ORDER BY S.STOCKDATE DESC, S.ID DESC ", 
            array(
                date('Y-m-d',strtotime($_POST['dateFrom'])),  
                date('Y-m-d',strtotime($_POST['dateTo'])),
                $_POST['name'],    
                $_POST['name'],    
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%'
        ))->result();

        foreach ($sql as $key => $value) {
            
            $sql[$key]->SOLIST  = $this->db->query("SELECT D1.SOID, I.ITEM_NAME, D1.QUANTITY, O.PONO, O.PODATE, C.ACRONYM, C.CUSTOMERNAME
                FROM stockoutdetails D1 
                INNER JOIN orderdetails OD ON OD.ID = D1.SODID
                INNER JOIN items I ON I.ID = OD.ITEMID
                INNER JOIN orders O ON O.ID = OD.HEADERID
                INNER JOIN customers C ON C.ID = O.CUSTOMERID
                WHERE D1.HEADERID=? AND D1.CANCELLED=0 
                ORDER BY I.ITEM_NAME",array($value->ID))->result();

        }

        return $sql;
    }


    public function Pending_Orders($salesRepID = NULL){


        if( ! is_null($salesRepID) ){
            $whereQry = " AND O.ORDEREDBY=? ";
            $whereArr = array($salesRepID);
        }
        else{
            $whereQry = "";
            $whereArr = array();
        }

        $sql = $this->db->query("SELECT OD.ID, OD.HEADERID, O.ORDEREDBY, O.PONO, O.PODATE,  O.TARGETDELIVERY,
                C.CUSTOMERNAME,
                U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION ,
                I.ITEM_NAME,
                UT.CODE, UT.UNIT,
                OD.QUANTITY AS REQ_QUANTITY,
                SUM(SOD.QUANTITY) AS OUT_QUANTITY

            FROM orders O 
            INNER JOIN customers C ON C.ID = O.CUSTOMERID
            INNER JOIN users U ON U.ID = O.ORDEREDBY  

            INNER JOIN orderdetails OD ON OD.HEADERID = O.ID
            INNER JOIN items I ON I.ID = OD.ITEMID
            LEFT JOIN unit UT ON UT.ID = I.UNITID
            LEFT JOIN stockoutdetails SOD ON SOD.SODID = OD.ID AND SOD.CANCELLED=0

            WHERE O.POSTED=1 AND O.CANCELLED=0 AND OD.CANCELLED=0
            $whereQry
            GROUP BY O.ID, OD.ID
			HAVING SUM(SOD.QUANTITY) < OD.QUANTITY 
            ORDER BY O.PODATE DESC, C.CUSTOMERNAME", $whereArr)->result();

        return $sql;
    }


    public function Create_Stockout_Batch(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('DETAILS[]','ID','trim');

        if ( $this->form_validation->run() ) { 

            $lastRepID = NULL;
            $stockOutID = NULL;
            foreach ($this->input->post('DETAILS[]') as $key => $value) {
                
                if( $lastRepID == null || $lastRepID != $value['ORDEREDBY'] ){

                    $this->db->insert('stockout',array(
                        'STOCKBY' => $this->session->ID,
                        'STOCKDATE' => date('Y-m-d H:i:s', time()),
                        'SALESREPID' => $value['ORDEREDBY'],
                        'REMARKS' => '',
                        'POSTED' => 0,
                        'CREATEDBY' => $this->session->ID,
                        'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                        'CANCELLED' => 0
                    ));

                    $stockOutID = $this->db->insert_id();
                    $lastRepID = $value['ORDEREDBY'];
                }

                if( $stockOutID > 0){

                    $this->db->insert('stockoutdetails',array(
                        'HEADERID' => $stockOutID,
                        'SOID' => $value['HEADERID'],
                        'SODID' => $value['ID'],
                        'QUANTITY' => 1,
                        'CANCELLED' => 0
                    ));

                    $this->Order_Detail_Out($value['ID']);
                }
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;  
    }


    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM stockout WHERE ID=? AND CANCELLED=0", array($ID))->row();

        if( $sql ){

            $sql->DETAILS = $this->db->query("SELECT D.*,
                    O.ID AS SOID, O.PONO,
                    C.CUSTOMERNAME,
                    OD.QUANTITY AS REQ_QUANTITY,
                    I.ITEM_NAME,
                    U.CODE, U.UNIT,
                    (select SUM(D1.QUANTITY) FROM stockoutdetails D1 WHERE D1.HEADERID != D.HEADERID AND D1.SOID = D.SOID AND D1.SODID = D.SODID AND D1.CANCELLED = 0 LIMIT 1) AS OUT_QUANTITY

                FROM stockoutdetails D  
                INNER JOIN orderdetails OD ON OD.ID = D.SODID
                INNER JOIN items I ON I.ID = OD.ITEMID
                LEFT JOIN unit U ON U.ID = I.UNITID
                INNER JOIN orders O ON O.ID = OD.HEADERID
                INNER JOIN customers C ON C.ID = O.CUSTOMERID
                WHERE D.HEADERID=? AND D.CANCELLED=0  ",array($sql->ID))->result();            

            $sql->REMOVE_DETAILS = array();

            $sql->SOLIST  = $this->db->query("SELECT D1.SOID, I.ITEM_NAME, D1.QUANTITY, O.PONO, O.PODATE, C.ACRONYM, C.CUSTOMERNAME
                FROM stockoutdetails D1 
                INNER JOIN orderdetails OD ON OD.ID = D1.SODID
                INNER JOIN items I ON I.ID = OD.ITEMID
                INNER JOIN orders O ON O.ID = OD.HEADERID
                INNER JOIN customers C ON C.ID = O.CUSTOMERID
                WHERE D1.HEADERID=? AND D1.CANCELLED=0 
                ORDER BY I.ITEM_NAME",array($sql->ID))->result();
        }
        
        return $sql;
    }


    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('STOCKBY','Prepare ID','trim|required');
        $this->form_validation->set_rules('STOCKDATE','Stock Date','trim|required');
        $this->form_validation->set_rules('SALESREPID','Sales Rep','trim|required');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
        $this->form_validation->set_rules('POSTEDBY','Posted By','trim');
        $this->form_validation->set_rules('POSTEDDATETIME','Posted','trim');
        $this->form_validation->set_rules('DETAILS[]','DETAILS','trim');
        $this->form_validation->set_rules('REMOVE_DETAILS[]','REMOVED DETAILS','trim');


        if ( $this->form_validation->run() ) {   

            $FORM = array(
                'STOCKBY'           => $this->input->post('STOCKBY'),
                'STOCKDATE'         =>  date('Y-m-d H:i:s',strtotime($this->input->post('STOCKDATE'))),
                'SALESREPID'        => $this->input->post('SALESREPID'),              
                'REMARKS'           => $this->input->post('REMARKS'),
                'POSTED'            => (Boolean)$this->input->post('POSTED'),
                'POSTEDBY'          => $this->input->post('POSTEDBY'),
                'POSTEDDATETIME'    => (Boolean)$this->input->post('POSTED') ? date('Y-m-d H:i:s',strtotime($this->input->post('POSTEDDATETIME'))) : NULL,
            );

            if( $this->input->post('ID') > 0 ){
                $FORM['ID'] = $this->input->post('ID');
                $this->db->update('stockout', $FORM, array('ID' => $FORM['ID']));
            }
            else{                    
                
                $FORM['CANCELLED'] = 0;
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->insert('stockout', $FORM);

                $FORM['ID'] = $this->db->insert_id();
            }


            foreach ($this->input->post('REMOVE_DETAILS[]') as $key => $value) {
                $this->db->update('stockoutdetails', array(
                    'CANCELLED' => 1,
                    'CANCELLEDBY' => $this->session->ID,
                    'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                ),array('ID' => $value['ID'], 'CANCELLED' => 0));

                $this->Order_Detail_Out($value['SODID']);
            }

            foreach ($this->input->post('DETAILS[]') as $key => $value) {

                $DETAIL = array(
                    'HEADERID'      => $FORM['ID'],
                    'SOID'          => $value['SOID'],
                    'SODID'         => $value['SODID'],
                    'QUANTITY'      => $value['QUANTITY'],                       
                    'EXPIRYDATE'    => !is_null($value['EXPIRYDATE']) ? date('Y-m-d',strtotime($value['EXPIRYDATE'])) : null,                       
                    'CANCELLED'     => (Boolean)$value['CANCELLED'] ? 1 : 0,
                );
                
                if( $value['ID'] > 0){
                    $this->db->update('stockoutdetails', $DETAIL, array('ID' => $value['ID']));
                }
                else{
                    $this->db->insert('stockoutdetails', $DETAIL);
                }

                $this->Order_Detail_Out($value['SODID']);
            }

            $data['SUCCESS']['ID'] = $FORM['ID'];
            

        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }


    public function Submit_Delete(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {   

            $sql = $this->db->query("SELECT ID, POSTED FROM stockout WHERE ID=? AND CANCELLED=0", array($this->input->post('ID')))->row();

            if( $sql ){
                if( $sql->POSTED  == 1){
                    $data['ERROR'] = 'Sorry, transaction is already posted.';
                }
                else{

                    $this->db->update('stockoutdetails',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('HEADERID'=> $this->input->post('ID'), 'CANCELLED' => 0));

                    $this->db->update('stockout',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('ID'=> $this->input->post('ID')));


                    $sql1 = $this->db->query("SELECT SODID FROM stockoutdetails WHERE HEADERID=?", array($this->input->post('ID')))->result();

                    foreach ($sql1 as $key => $value) {
                        $this->Order_Detail_Out($value->SODID);
                    }
                }
            }
            else{
                $data['ERROR'] = 'Invalid Data.';
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }


    
    private function Order_Detail_Out($DETAILID){

        $sql = $this->db->query("SELECT OD.HEADERID,
                OD.QUANTITY,
                SUM(SOD.QUANTITY) AS OUT_QUANTITY

            FROM orderdetails OD 
            LEFT JOIN stockoutdetails SOD ON SOD.SODID = OD.ID AND SOD.CANCELLED = 0
            WHERE OD.ID=? AND OD.CANCELLED=0
            LIMIT 1", array($DETAILID))->row();

        if( $sql ){

            $this->db->update('orderdetails', array(
                'ISOUT' => ((int)$sql->QUANTITY == (int)$sql->OUT_QUANTITY) ? 1 : 0
            ), array('ID' => $DETAILID));

            $this->Order_Closed($sql->HEADERID);
        }
    }


    private function Order_Closed($ID){

        $sql = $this->db->query("SELECT * FROM orderdetails WHERE HEADERID=? AND ISOUT=0 AND CANCELLED=0 LIMIT 1", array($ID))->row();

        // still have pending items
        if( $sql ){
            $this->db->update('orders',array('ISCLOSED' => 0 ), array('ID' => $ID));
        }
        else{
            $this->db->update('orders',array('ISCLOSED' => 1 ), array('ID' => $ID));
        }
    }


    public function Is_Available_Unpost($ID){

        $sql = $this->db->query("SELECT GROUP_CONCAT(S.ID) AS CAPTIONS
            FROM invoicing S
            WHERE S.CANCELLED=0  AND EXISTS( SELECT SD.ID FROM invoicingdetails SD WHERE SD.INVOICEID=S.ID AND SD.STID=? AND SD.CANCELLED=0)
            LIMIT 1", array($ID))->row();

        if( $sql ){
            if( $sql->CAPTIONS){
                return array('MSG' => 'Sorry, Invoice # '. $sql->CAPTIONS .' is already used this stock-out.');
            }
            else{
                return array('MSG' => '');
            }
        }
        else{
            return array('MSG' => '');
        }

    }



    public function Pending_Order_Items(){

        $sql = $this->db->query("SELECT O.ID, O.PONO, O.PODATE, 
                C.ACRONYM, C.CUSTOMERNAME,
                US.NAME AS SALESREPNAME,
                I.ITEM_NAME, U.UNIT, U.CODE, 
                OD.QUANTITY, SUM(SD.QUANTITY) AS STOCK_QUANTITY
            FROM orders O 
            INNER JOIN customers C ON C.ID = O.CUSTOMERID
            INNER JOIN users US ON US.ID = O.ORDEREDBY
            INNER JOIN orderdetails OD ON OD.HEADERID = O.ID 
            INNER JOIN items I ON I.ID = OD.ITEMID
            LEFT JOIN unit U ON U.ID = I.UNITID 
            LEFT JOIN stockoutdetails SD ON SD.SODID = OD.ID AND SD.CANCELLED=0
            WHERE O.POSTED=1 AND O.PODATE BETWEEN ? AND ? AND OD.CANCELLED=0 AND OD.ISOUT=0 
            GROUP BY OD.ID
            ORDER BY O.PODATE DESC",array(
                date('Y-m-d',strtotime($_POST['dateFrom'])),  
                date('Y-m-d',strtotime($_POST['dateTo'])),
            ))->result();

        return $sql;        
    }

}
