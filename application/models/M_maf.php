<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_maf extends CI_Model{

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
            '%'.$_POST['name'].'%',  
            '%'.$_POST['name'].'%'
        );

        if( $this->session->isSales ){
            $arrayData[] = $this->session->ID;
            $salesRep = " AND M.SALESREPID=? ";
        }
        else{ $salesRep = ""; }
     
                
        $sql = $this->db->query("SELECT M.ID, M.CUSTOMERID, M.SALESREPID, M.ADDRESS, M.OPPORTUNITY, M.REPNAME, M.REMARKS, M.POSTED, M.POSTEDDATETIME,
            U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION, U.FLCHAR, C.CUSTOMERNAME
                
                    
            FROM maf M
            INNER JOIN customers C ON C.ID = M.CUSTOMERID
            INNER JOIN users U ON U.ID = M.SALESREPID 
            WHERE M.CREATEDDATETIME BETWEEN ? AND ? 
            AND (M.ID=? OR U.NAME LIKE ? OR C.CUSTOMERNAME LIKE ?) 
            $salesRep
            ORDER BY M.CREATEDDATETIME DESC, M.ID DESC ", $arrayData)->result();

        foreach ($sql as $key => $value) {
            
            $sql[$key]->SOLIST  = $this->db->query("SELECT D1.ID, D1.HEADERID, D1.DEPTNAME, D1.MACHINENAME, D1.MTYPE, D1.SUPPLIERNAME
                FROM mafdetail D1 
                WHERE D1.HEADERID=? AND D1.CANCELLED=0 
                ORDER BY D1.ID",array($value->ID))->result();

        }

        return $sql;
    }

    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM maf WHERE ID=? AND CANCELLED=0", array($ID))->row();

        if( $sql ){

            $sql->DETAILS = $this->db->query("SELECT D.ID, D.HEADERID, D.DEPTNAME, D.MACHINENAME, D.MTYPE, D.SUPPLIERNAME, D.CANCELLED

                FROM mafdetail D  
                WHERE D.HEADERID=? AND D.CANCELLED=0  ",array($sql->ID))->result();            

            $sql->REMOVE_DETAILS = array();

            $sql->SOLIST  = $this->db->query("SELECT D1.ID, D1.HEADERID, D1.DEPTNAME, D1.MACHINENAME, D1.MTYPE, D1.SUPPLIERNAME
                FROM mafdetail D1 
                WHERE D1.HEADERID=? AND D1.CANCELLED=0 ",array($sql->ID))->result();
        }
        
        return $sql;
    }


    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim');
        $this->form_validation->set_rules('SALESREPID','Sales Rep','trim');
        $this->form_validation->set_rules('ADDRESS','Address','trim');
        $this->form_validation->set_rules('OPPORTUNITY','Opportunity','trim');
        $this->form_validation->set_rules('REPNAME','Rep Name','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
        $this->form_validation->set_rules('POSTEDBY','Posted By','trim');
        $this->form_validation->set_rules('POSTEDDATETIME','Posted','trim');
        $this->form_validation->set_rules('DETAILS[]','DETAILS','trim');
        $this->form_validation->set_rules('REMOVE_DETAILS[]','REMOVED DETAILS','trim');


        if ( $this->form_validation->run() ) {   

            $FORM = array(
                'CUSTOMERID'        => $this->input->post('CUSTOMERID'),
                'SALESREPID'        => $this->input->post('SALESREPID'),
                'ADDRESS'           => $this->input->post('ADDRESS'),
                'OPPORTUNITY'       => $this->input->post('OPPORTUNITY'),
                'REPNAME'           => $this->input->post('REPNAME'),
                'REMARKS'           => $this->input->post('REMARKS'),
                'POSTED'            => (Boolean)$this->input->post('POSTED'),
                'POSTEDBY'          => $this->input->post('POSTEDBY'),
                'POSTEDDATETIME'    => (Boolean)$this->input->post('POSTED') ? date('Y-m-d H:i:s',strtotime($this->input->post('POSTEDDATETIME'))) : NULL,
            );

            if( $this->input->post('ID') > 0 ){
                $FORM['ID'] = $this->input->post('ID');
                $this->db->update('maf', $FORM, array('ID' => $FORM['ID']));
            }
            else{                    
                
                $FORM['CANCELLED'] = 0;
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->insert('maf', $FORM);

                $FORM['ID'] = $this->db->insert_id();
            }

            foreach ($this->input->post('REMOVE_DETAILS[]') as $key => $value) {
                $this->db->update('mafdetail', array(
                    'CANCELLED' => 1,
                    'CANCELLEDBY' => $this->session->ID,
                    'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                ),array('ID' => $value['ID'], 'CANCELLED' => 0));
            }

            foreach ($this->input->post('DETAILS[]') as $key => $value) {

                $DETAIL = array(
                    'HEADERID'      => $FORM['ID'],
                    'DEPTNAME'      => $value['DEPTNAME'],
                    'MACHINENAME'   => $value['MACHINENAME'],
                    'MTYPE'         => $value['MTYPE'],
                    'SUPPLIERNAME'  => $value['SUPPLIERNAME'],                       
                    'CANCELLED'     => (Boolean)$value['CANCELLED'] ? 1 : 0,
                );
                
                if( $value['ID'] > 0){
                    $this->db->update('mafdetail', $DETAIL, array('ID' => $value['ID']));
                }
                else{
                    $this->db->insert('mafdetail', $DETAIL);
                }

        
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

            $sql = $this->db->query("SELECT ID, POSTED FROM maf WHERE ID=? AND CANCELLED=0", array($this->input->post('ID')))->row();

            if( $sql ){
                if( $sql->POSTED  == 1){
                    $data['ERROR'] = 'Sorry, transaction is already posted.';
                }
                else{

                    $this->db->update('mafdetail',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('HEADERID'=> $this->input->post('ID'), 'CANCELLED' => 0));

                    $this->db->update('maf',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('ID'=> $this->input->post('ID')));
                }
            }
            else{
                $data['ERROR'] = 'Invalid Data.';
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }


	
}
