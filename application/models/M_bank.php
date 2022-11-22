<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_bank extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Submit_Bank(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array()); 
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('BANKNAME','Bank','trim|required');
        $this->form_validation->set_rules('DESCRIPTION','Description','trim|required');

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'BANKNAME'     => $this->input->post('BANKNAME'),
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
                $this->db->update('bank',$FORM, array( 
                    'ID' => $this->input->post('ID')
                ));                
            }
            else{
                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('bank', $FORM);
                $data['ID'] = $this->db->insert_id();
            }
        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Bank_List(){

        $sql = $this->db->query("SELECT * FROM bank 
            WHERE CANCELLED=0 AND (BANKNAME LIKE? or DESCRIPTION LIKE?) 
            ORDER BY ID DESC",array(
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%' 
        ))->result();

        return array('LIST'=>$sql);        
    }

    public function Submit_Bank_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('bank', array('CANCELLED'=>1), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }
  
    public function Get_Form_Bank_Info(){

        $sql = $this->db->query("SELECT * FROM bank WHERE ID=? AND CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql);
    }
 
}