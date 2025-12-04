<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_SparepartsClassification extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    } 

public function Search()
{
  
        $sql = $this->db->query("SELECT * 
            FROM SPAREPARTS_CLASSIFICATION E
            WHERE CANCELLED = 0
            ORDER BY E.ID DESC ")->result();

        return $sql; 


}

    public function List(){

        $sql = $this->db->query("SELECT * 
            FROM SPAREPARTS_CLASSIFICATION E
                ORDER BY CLASSIFICATION ")->result();


        return $sql; 
    }

    public function Form($ID){
     

        $sql = $this->db->query("SELECT * FROM SPAREPARTS_CLASSIFICATION WHERE ID=? AND CANCELLED=0", array($ID))->row();

        if(!$sql){
            return array();
        }
        
        return $sql;
    }


public function Submit_Form()
{
    $data = array('ERROR' => '', 'SUCCESS' => array());    

    $this->load->library('form_validation'); 

    // === Validation Rules ===
    $this->form_validation->set_rules('ID', 'ID', 'trim');
    $this->form_validation->set_rules('CLASSIFICATION', 'Classification', 'trim|required'); 
    $this->form_validation->set_rules('DESCRIPTION', 'Description', 'trim|required');;

    if ($this->form_validation->run()) {   

        $FORM = array(
            'CLASSIFICATION' => strtoupper($this->input->post('CLASSIFICATION')),
            'DESCRIPTION'         => $this->input->post('DESCRIPTION'),
            'ISACTIVE'         => $this->input->post('ISACTIVE'),

        
        );


            if( $this->input->post('ID') > 0 ){
                $FORM['ID'] = $this->input->post('ID');
                $FORM['UPDATEDBY'] = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->update('spareparts_classification', $FORM, array('ID' => $FORM['ID']));
            }
            else{
                
                $FORM['CANCELLED'] = 0;
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->insert('SPAREPARTS_classification', $FORM);

                $FORM['ID'] = $this->db->insert_id();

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

            $sql = $this->db->query("SELECT ID, POSTED FROM orders WHERE ID=? AND CANCELLED=0", array($this->input->post('ID')))->row();

            if( $sql ){
                if( $sql->POSTED  == 1){
                    $data['ERROR'] = 'Sorry, transaction is already posted.';
                }
                else{

                    $this->db->update('orderdetails',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('HEADERID'=> $this->input->post('ID'), 'CANCELLED' => 0));

                    $this->db->update('orders',array(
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
