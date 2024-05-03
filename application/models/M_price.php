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
                A.NAME AS SALESREPNAME, A.AVATAR, A.DESIGNATION, A.FLCHAR,
                I.ITEM_NAME, I.COSTING,
                U.UNIT, U.CODE                            
                    
            FROM price P
            INNER JOIN customers C ON C.ID = P.CUSTOMERID 
            LEFT JOIN users A ON A.ID = C.SALESREPID
            INNER JOIN items I ON I.ID = P.ITEMID 
            LEFT JOIN unit U ON U.ID = I.UNITID 
            WHERE  (I.ITEM_NAME LIKE ? OR A.NAME LIKE ?)
            $salesRep
            $custQry
            AND P.CANCELLED=0
            ORDER BY C.CUSTOMERNAME, I.ITEM_NAME
            LIMIT ? OFFSET ?", $arrayData)->result();

        return $sql;
    }


    public function List(){

        $sql = $this->db->query("SELECT P.ID, P.CUSTOMERID, P.ITEMID, P.PRICE, P.COST, P.PERCENTMARKUP, P.VAT, P.VATVALUE,
                    C.CUSTOMERNAME,
                    I.ITEM_NAME,
                    U.UNIT, U.CODE
                FROM price P
                INNER JOIN customers C ON C.ID = P.CUSTOMERID
                INNER JOIN items I ON I.ID = P.ITEMID
                LEFT JOIN unit U ON U.ID = I.UNITID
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
                'COST'          => $this->input->post('COST'),
                'PRICE'         => $this->input->post('PRICE'),
                'PERCENTMARKUP' => $this->input->post('PERCENTMARKUP'),
                'PRICETYPEID'   => $this->input->post('PRICETYPEID'),
                'VAT'           => (Boolean)$this->input->post('VAT') ? 1 : 0,
                'VATVALUE'      => $this->input->post('VATVALUE'),
                'REMARKS'       => $this->input->post('REMARKS')
            );

            $sql = $this->db->query("SELECT * FROM price WHERE ID!=? AND CUSTOMERID=? AND ITEMID=? AND CANCELLED=0 LIMIT 1",array(
                $this->input->post('ID'),
                $this->input->post('CUSTOMERID'),
                $this->input->post('ITEMID')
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

                    $FORM['CANCELLED']          = 0;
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


}
