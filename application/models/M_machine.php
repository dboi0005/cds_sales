<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_machine extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }


    public function Search(){

        $sql = $this->db->query("SELECT  ID, MACHINE_NAME, DESCRIPTION, ACTIVE
                    
            FROM machines 
            WHERE  MACHINE_NAME LIKE ? AND CANCELLED=0
            ORDER BY MACHINE_NAME
            LIMIT ? OFFSET ?", array(
            '%'.$_POST['name'].'%',
            $_POST['LIMIT'],
            $_POST['ROW']
        ))->result();

        return $sql;
    }

    public function List(){

        $sql = $this->db->query("SELECT ID, MACHINE_NAME, DESCRIPTION, ACTIVE
                FROM machines 
                WHERE CANCELLED=0  
                ORDER BY MACHINE_NAME ")->result();

        return $sql; 
    }


    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM machines WHERE ID=? AND CANCELLED=0", array($ID))->row();        
        
        return $sql;
    }


    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('MACHINE_NAME','Item Name','trim|required');
        $this->form_validation->set_rules('DESCRIPTION','Description','trim');
        $this->form_validation->set_rules('ACTIVE','Active','trim');


        if ( $this->form_validation->run() ) {   

            $FORM = array(
                'MACHINE_NAME'   => $this->input->post('MACHINE_NAME'),
                'DESCRIPTION'    => $this->input->post('DESCRIPTION'),
                'ACTIVE'         => (Boolean)$this->input->post('ACTIVE') ? 1 : 0
            );

            if( $this->input->post('ID') > 0 ){
                $FORM['ID'] = $this->input->post('ID');
                $FORM['UPDATEDBY'] = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->update('machines', $FORM, array('ID' => $FORM['ID']));
            }
            else{
                
                $FORM['CANCELLED'] = 0;
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->insert('machines', $FORM);

                $FORM['ID'] = $this->db->insert_id();

            }

            $data['SUCCESS']['ID'] = $FORM['ID'];

        }

        $data['ERROR'] .= validation_errors();
        return $data;

    }


    public function Submit_Delete(){

    }


    // ========== below is DEPRECATED
    

    public function Submit_Machine(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array()); 
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('MACHINE_NAME','Machine Name','trim|required');
        $this->form_validation->set_rules('DESCRIPTION','Description','trim|required'); 

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'MACHINE_NAME' => $this->input->post('MACHINE_NAME'),
                'DESCRIPTION'  => $this->input->post('DESCRIPTION'), 
                'CANCELLED'    => (Boolean)$this->input->post('CANCELLED')
            );
            
            if( $this->input->post('ID') > 0 ){

                $n_cancelled  = $this->input->post('CANCELLED');
                if($n_cancelled == TRUE){
                    $FORM['CANCELLEDBY']       = $this->session->ID;
                    $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time()); 
                }

                // execute update
                $FORM['UPDATEDBY']       = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('machines',$FORM, array( 
                    'ID' => $this->input->post('ID')
                ));                
            }
            else{
                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('machines', $FORM);
                $data['ID'] = $this->db->insert_id();
            }
        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Machine_List(){

        $sql = $this->db->query("SELECT ID, MACHINE_NAME, DESCRIPTION FROM machines 
            WHERE CANCELLED=0 AND (MACHINE_NAME LIKE? or DESCRIPTION LIKE ?) 
            ORDER BY MACHINE_NAME ASC",array(
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%' 
        ))->result();

        return array('LIST'=>$sql);        
    }

    public function Submit_Machine_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('machines', array('CANCELLED'=>1), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data; 
    }
  
    public function Get_Form_Machine_Info(){

        $sql = $this->db->query("SELECT * FROM machines WHERE ID=? AND CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql); 
    }
 
}