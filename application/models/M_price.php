<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_price extends CI_Model{
 
    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Search(){

        $arrayData = array(
            '%'.$_POST['name'].'%',
            '%'.$_POST['name'].'%'
        );

        if( $this->session->isSales ){
            $salesRep = " AND (C.SALESREPID=? OR C.SALESREPID IS NULL) ";
            $arrayData[] = $this->session->ID;
        }
        else{ $salesRep = ""; }
        
        if( $_POST['customerID'] > 0 ){
            $custQry = " AND C.ID=? ";
            $arrayData[] = $_POST['customerID'];
        }
        else{
            $custQry = "";
        }

        $arrayData[] = $_POST['LIMIT'];
        $arrayData[] = $_POST['ROW'];


        $sql = $this->db->query("SELECT P.ID, P.PRICE, P.COST, P.PERCENTMARKUP, P.VAT, 
                C.CUSTOMERNAME,
                A.NAME AS SALESREPNAME, A.AVATAR, A.DESIGNATION,
                I.ITEM_NAME,
                U.UNIT, U.CODE                            
                    
            FROM price P
            INNER JOIN customers C ON C.ID = P.CUSTOMERID 
            LEFT JOIN users A ON A.ID = C.SALESREPID
            INNER JOIN items I ON I.ID = P.ITEMID 
            INNER JOIN unit U ON U.ID = P.UNITID 
            WHERE  (I.ITEM_NAME LIKE ? OR A.NAME LIKE ?)
            $salesRep
            $custQry
            AND P.CANCELLED=0
            ORDER BY C.CUSTOMERNAME, I.ITEM_NAME
            LIMIT ? OFFSET ?", $arrayData)->result();

        return $sql;
    }


    public function List(){

        $sql = $this->db->query("SELECT P.ID, P.CUSTOMERID, P.ITEMID, P.UNITID, P.PRICE, P.COST, P.PERCENTMARKUP, P.VAT, P.VATVALUE,
                    C.CUSTOMERNAME,
                    I.ITEM_NAME,
                    U.UNIT, U.CODE
                FROM price P
                INNER JOIN customers C ON C.ID = P.CUSTOMERID
                INNER JOIN items I ON I.ID = P.ITEMID
                INNER JOIN unit U ON U.ID = P.UNITID
                WHERE P.CANCELLED=0  
                ORDER BY C.CUSTOMERNAME, I.ITEM_NAME ")->result();

        return $sql; 
    }


    public function Form($ID){

        $sql = $this->db->query("SELECT P.*, C.SALESREPID
            FROM price P
            INNER JOIN customers C ON C.ID = P.CUSTOMERID 
            WHERE P.ID=? AND P.CANCELLED=0", array($ID))->row();        
        
        return $sql;
    }


    public function Submit_Form(){
        
        $data = array('ERROR' => '', 'SUCCESS'=> array()); 

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim|required'); 
        $this->form_validation->set_rules('ITEMID','Item ID','trim|required');
        $this->form_validation->set_rules('UNITID','Unit ID','trim|required');
        $this->form_validation->set_rules('COST','Cost','trim');
        $this->form_validation->set_rules('PRICE','Price','trim');
        $this->form_validation->set_rules('PERCENTMARKUP','Percent Mark Up','trim');
        $this->form_validation->set_rules('PRICETYPEID','Price Type ID','trim|required');
        $this->form_validation->set_rules('VAT','Vat','trim');
        $this->form_validation->set_rules('VATVALUE','Vat Value','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim'); 

        if ( $this->form_validation->run() ) { 
  
            $FORM = array(    
                'CUSTOMERID'    => $this->input->post('CUSTOMERID'),
                'ITEMID'        => $this->input->post('ITEMID'),
                'UNITID'        => $this->input->post('UNITID'),
                'COST'          => $this->input->post('COST'),
                'PRICE'         => $this->input->post('PRICE'),
                'PERCENTMARKUP' => $this->input->post('PERCENTMARKUP'),
                'PRICETYPEID'   => $this->input->post('PRICETYPEID'),
                'VAT'           => (Boolean)$this->input->post('VAT') ? 1 : 0,
                'VATVALUE'      => $this->input->post('VATVALUE'),
                'REMARKS'       => $this->input->post('REMARKS')
            );

            $sql = $this->db->query("SELECT * FROM price WHERE ID!=? AND CUSTOMERID=? AND ITEMID=? AND UNITID=? AND CANCELLED=0 LIMIT 1",array(
                $this->input->post('ID'),
                $this->input->post('CUSTOMERID'),
                $this->input->post('ITEMID'),
                $this->input->post('UNITID')
            ))->row();

            if( $sql ){
                $data['ERROR'] = 'Sorry, the Item and Unit is already registered to the client.';
            }
            else{

                if( $this->input->post('ID') > 0 ){

                    $FORM['ID'] = $this->input->post('ID');
                    $FORM['UPDATEDBY']       = $this->session->ID;
                    $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());

                    $this->db->update('price',$FORM, array( 
                        'ID' => $FORM['ID']
                    ));                
                }
                else{ 

                    $FORM['CREATEDBY']       = $this->session->ID;
                    $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());

                    $this->db->insert('price', $FORM);

                    $FORM['ID'] = $this->db->insert_id(); 
                }


                $data['SUCCESS']['ID'] = $FORM['ID'];
            }             
        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }


    public function Submit_Delete(){

    }


    // ============== BELOW IS DEPRECATED



    public function Submit_Price(){

        $data = array('ERROR' => '', 'SUCCESS'=> array()); 

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim'); 
        $this->form_validation->set_rules('ITEMID','Item ID','trim');
        $this->form_validation->set_rules('UNITID','Unit ID','trim');
        $this->form_validation->set_rules('PRICE','Price','trim');
        $this->form_validation->set_rules('PRICETYPEID','Price Type ID','trim');
        $this->form_validation->set_rules('COST','Cost','trim');
        $this->form_validation->set_rules('PERCENTMARKUP','Percent Mark Up','trim');
        $this->form_validation->set_rules('VAT','Vat','trim');
        $this->form_validation->set_rules('VATVALUE','Vat Value','trim');
        $this->form_validation->set_rules('AMOUNT','Amount','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim'); 
        $this->form_validation->set_rules('CANCELLED','Cancelled','trim');

        if ( $this->form_validation->run() ) { 
  
            $FORM = array(    
                'CUSTOMERID'    => $this->input->post('CUSTOMERID'),
                'ITEMID'        => $this->input->post('ITEMID'),
                'UNITID'        => $this->input->post('UNITID'),
                'PRICE'         => $this->input->post('PRICE'),
                'PRICETYPEID'   => $this->input->post('PRICETYPEID'),
                'COST'          => $this->input->post('COST'),
                'PERCENTMARKUP' => $this->input->post('PERCENTMARKUP'),
                'VAT'           => (Boolean)$this->input->post('VAT'),
                'VATVALUE'      => $this->input->post('VATVALUE'),
                'REMARKS'       => $this->input->post('REMARKS'),
                'CANCELLED'     => (Boolean)$this->input->post('CANCELLED')
            );
             
            if( $this->input->post('ID') > 0 ){

                if( $this->input->post('CANCELLED') == TRUE){
                    $FORM['CANCELLEDBY']       = $this->session->ID;
                    $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
                }

                // execute update
                $FORM['UPDATEDBY']       = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('price',$FORM, array( 
                    'ID' => $this->input->post('ID')
                ));                
            }
            else{ 

                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('price', $FORM);
                $data['ID'] = $this->db->insert_id(); 
            }
        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }  

    public function Price_List(){

        if( $_POST['CUSTOMERID'] == "" || $_POST['CUSTOMERID'] == "None"){

            $sql = $this->db->query("SELECT P.ID,  P.CUSTOMERID, C.CUSTOMERNAME, P.ITEMID, I.ITEM_NAME, P.UNITID, U.UNIT, M.MACHINE_NAME, P.PRICE, P.COST, P.PERCENTMARKUP, P.VAT, P.VATVALUE, P.REMARKS  
                FROM price P
                INNER JOIN customers C ON P.CUSTOMERID = C.ID
                INNER JOIN items I ON P.ITEMID = I.ID
                INNER JOIN unit U ON P.UNITID = U.ID
                INNER JOIN machines M ON I.MACHINEID = M.ID
                WHERE P.CANCELLED=0 AND (P.ID LIKE? or C.CUSTOMERNAME LIKE? or I.ITEM_NAME LIKE? or U.UNIT LIKE? or M.MACHINE_NAME LIKE? or P.PRICE LIKE? or P.COST LIKE? or P.REMARKS LIKE?) ORDER BY P.ID DESC",array(
                    '%'.$_POST['name'].'%',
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

            $sql = $this->db->query("SELECT P.ID,  P.CUSTOMERID, C.CUSTOMERNAME, P.ITEMID, I.ITEM_NAME, P.UNITID, U.UNIT, M.MACHINE_NAME, P.PRICE, P.COST, P.PERCENTMARKUP, P.VAT, P.VATVALUE, P.REMARKS  
                FROM price P
                INNER JOIN customers C ON P.CUSTOMERID = C.ID
                INNER JOIN items I ON P.ITEMID = I.ID
                INNER JOIN unit U ON P.UNITID = U.ID
                INNER JOIN machines M ON I.MACHINEID = M.ID
                WHERE P.CANCELLED=0 AND P.CUSTOMERID=? AND (P.ID LIKE? or C.CUSTOMERNAME LIKE? or I.ITEM_NAME LIKE? or U.UNIT LIKE? or M.MACHINE_NAME LIKE? or P.PRICE LIKE? or P.COST LIKE? or P.REMARKS LIKE?) ORDER BY P.ID DESC LIMIT ?,?",array(
                    $_POST['CUSTOMERID'],
                    '%'.$_POST['name'].'%',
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

    // single retrieve on customer price edit and view 
    public function Get_Form_Customer_Price(){

        $sql = $this->db->query("SELECT P.ID, P.CUSTOMERID, C.CUSTOMERNAME, P.ITEMID, I.ITEM_NAME, P.PRICETYPEID, PT.TYPE, P.UNITID, U.UNIT, M.MACHINE_NAME, P.PRICE, P.COST, P.REMARKS
            FROM price P
            INNER JOIN customers C ON P.CUSTOMERID = C.ID
            INNER JOIN items I ON P.ITEMID = I.ID
            INNER JOIN unit U ON P.UNITID = U.ID
            INNER JOIN machines M ON I.MACHINEID = M.ID
            LEFT JOIN pricetype PT ON P.PRICETYPEID = PT.ID
            WHERE P.ID=? AND P.CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql);
    }

    // on edit customer price 
    public function Get_Form_Price_Info(){

        $sql = $this->db->query("SELECT P.ID, P.CUSTOMERID, C.CUSTOMERNAME, P.ITEMID, I.ITEM_NAME, P.UNITID, P.PRICETYPEID, PT.TYPE, U.UNIT, M.MACHINE_NAME, P.PRICE, P.COST, P.PERCENTMARKUP, P.VAT, P.VATVALUE, P.REMARKS 
           FROM price P
            INNER JOIN customers C ON P.CUSTOMERID = C.ID
            INNER JOIN items I ON P.ITEMID = I.ID
            INNER JOIN unit U ON P.UNITID = U.ID
            INNER JOIN machines M ON I.MACHINEID = M.ID
            LEFT JOIN pricetype PT ON P.PRICETYPEID = PT.ID
            WHERE P.ID=? AND P.CANCELLED=0", array(
                $_POST['ID']
            ))->row();

        return array('FORM' => $sql); 
    }

    // specific customer price
    public function ID_Customer_Price_List(){

        $sql = $this->db->query("SELECT P.ID, P.CUSTOMERID, C.CUSTOMERNAME, P.ITEMID, I.ITEM_NAME, P.UNITID, U.UNIT, M.MACHINE_NAME, P.PRICE, P.COST, P.PERCENTMARKUP, P.VAT, P.VATVALUE, P.REMARKS  
            FROM price P
            INNER JOIN customers C ON P.CUSTOMERID = C.ID
            INNER JOIN items I ON P.ITEMID = I.ID
            INNER JOIN unit U ON P.UNITID = U.ID
            INNER JOIN machines M ON I.MACHINEID = M.ID
            WHERE P.CANCELLED=0 AND (CUSTOMERID =?) ORDER BY P.ID DESC",array(
                $_POST['CUSTOMERID']
        ))->result();

        return array('LIST'=>$sql);        
    }

    public function Identify_Customer_And_Item(){

        $sql = $this->db->query("SELECT DISTINCT CUSTOMERID, ITEMID FROM price WHERE CANCELLED=0")->result();

        return array('LIST'=>$sql);        
    }

    public function Get_Form_Dropdown_Customers_Info(){

        $sql = $this->db->query("SELECT * FROM customers WHERE CANCELLED=0 ORDER BY CUSTOMERNAME ASC")->result();

        return array('CUSTOMERS' => $sql);
    }

    public function Get_Form_Dropdown_Items_Info(){

        $sql = $this->db->query("SELECT * FROM items WHERE CANCELLED=0 ORDER BY ITEM_NAME ASC")->result();

        return array('ITEMS' => $sql);
    }

    public function Price_Type(){

        $sql = $this->db->query("SELECT * FROM pricetype WHERE CANCELLED=0 ORDER BY ID ASC")->result();

        return array('PRICETYPE' => $sql);
    }

    public function Get_Form_Dropdown_Items_On_Price(){

        $sql = $this->db->query("SELECT * FROM items WHERE  P.ID=? AND CANCELLED=0 ORDER BY ITEM_NAME ASC")->result();

        return array('ITEMS' => $sql);
    }

    public function Get_Form_Dropdown_Unit_Items(){

        $sql = $this->db->query("SELECT * FROM unit WHERE CANCELLED=0 ORDER BY UNIT ASC")->result();

        return array('UNIT' => $sql);
    }

    // unit dropdown filter
    public function Get_Form_Dropdown_Unit_On_Items(){ 

        // SELECT I.ID, I.UNITID, U.UNIT
        if(isset($_POST['ITEMID'])){
            $sql = $this->db->query("SELECT I.*, U.*
            FROM items I
            INNER JOIN unit U ON I.UNITID = U.ID
            WHERE I.CANCELLED=0 AND I.ID =? ORDER BY I.ID DESC",array(
                $_POST['ITEMID']
            ))->result();

            return array('UNIT_ITEM'=>$sql); 
        }
               
    }

}