<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Spareparts extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    } 

public function Search()
{
    $dateFrom = date('Y-m-d', strtotime($_POST['dateFrom']));
    $dateTo   = date('Y-m-d', strtotime($_POST['dateTo']));

    $arrayData = array($dateFrom, $dateTo);


    $sql = "SELECT E.*,SC.CLASSIFICATION FROM SPAREPARTS E
        INNER JOIN SPAREPARTS_CLASSIFICATION SC ON E.CLASSIFICATIONID = SC.ID
        WHERE DATE(E.CREATEDDATETIME) BETWEEN ? AND ? AND  E.CANCELLED=0
        ORDER BY E.ID DESC 
    ";

    $result = $this->db->query($sql, $arrayData)->result();

    return $result;
}

public function getMax_ID()
{
    $query = $this->db->select_max('ID')
                      ->from('SPAREPARTS')
                      ->get();

    $row = $query->row();

 
    if (!$row || $row->ID == null) {
        return 1;
    }

    
    return $row->ID + 1;
}




    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM SPAREPARTS WHERE ID=? AND CANCELLED=0", array($ID))->row();

        
        return $sql;
    }


public function Submit_Form()
{
    $data = array('ERROR' => '', 'SUCCESS' => array());    

    $this->load->library('form_validation'); 

    // === Validation Rules ===
    $this->form_validation->set_rules('ID', 'ID', 'trim');
    $this->form_validation->set_rules('NAME', 'SPAREPARTS Name', 'trim|required');
    $this->form_validation->set_rules('CLASSIFICATIONID', 'Classification', 'trim|required');
    $this->form_validation->set_rules('MODEL', 'Model', 'trim|required');
    $this->form_validation->set_rules('DESCRIPTION', 'Description', 'trim|required');
    $this->form_validation->set_rules('COST', 'Cost', 'required');
    $this->form_validation->set_rules('PRICE', 'Price', 'required');

    if ($this->form_validation->run()) {   

$FORM = array(

    'NAME'                  => $this->input->post('NAME'),
    'CLASSIFICATIONID'      => $this->input->post('CLASSIFICATIONID'),
    'MODEL'            => $this->input->post('MODEL'),
    'DESCRIPTION'           => $this->input->post('DESCRIPTION'),
    'COST'              => $this->input->post('COST'),
    'PRICE'              => $this->input->post('PRICE'), 
    
);


        // === UPDATE EXISTING RECORD ===
        if ($this->input->post('ID') > 0) {
            $FORM['ID'] = $this->input->post('ID');
            $FORM['CANCELLEDBY']       = $this->session->ID;
            $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
            $this->db->update('SPAREPARTS', $FORM, array('ID' => $FORM['ID']));
  
        } 
        // === CREATE NEW RECORD ===
        else {
    
                $FORM['CANCELLED'] = 0;
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());


            $this->db->insert('SPAREPARTS', $FORM);
            $newID = $this->db->insert_id();

            $FORM['ID'] =  $this->db->insert_id();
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

            $sql = $this->db->query("SELECT ID FROM SPAREPARTS WHERE ID=? AND CANCELLED=0", array($this->input->post('ID')))->row();

            if( $sql ){
            
                    $this->db->update('SPAREPARTS',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('ID'=> $this->input->post('ID')));
                
            }
            else{
           
                $data['ERROR'] = 'Invalid Datas.';
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

    

}
