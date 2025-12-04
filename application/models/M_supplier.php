<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Supplier extends CI_Model{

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


    $sql = "SELECT * FROM SUPPLIER S
        WHERE DATE(S.CREATEDDATETIME) BETWEEN ? AND ? AND  S.CANCELLED=0
        ORDER BY S.ID DESC 
    ";

    $result = $this->db->query($sql, $arrayData)->result();

    return $result;
}

public function getMax_ID()
{
    $query = $this->db->select_max('ID')
                      ->from('SUPPLIER')
                      ->get();

    $row = $query->row();

 
    if (!$row || $row->ID == null) {
        return 1;
    }

    
    return $row->ID + 1;
}




public function Form($ID){

    $sql = $this->db->query("SELECT * FROM SUPPLIER WHERE ID=? AND CANCELLED=0", array($ID))->row();

    
    return $sql;
}


public function List(){

    $sql = $this->db->query("SELECT * FROM SUPPLIER WHERE CANCELLED=0")->result();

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
    
    $this->form_validation->set_rules('NAME', 'Supplier Name', 'trim|required');
    $this->form_validation->set_rules('ADDRESS', 'Address', 'trim|required');
    $this->form_validation->set_rules('CONTACTNO', 'Contact', 'trim|required');
    $this->form_validation->set_rules('EMAIL', 'Email', 'trim|required');
    // $this->form_validation->set_rules('ISVAT','Vat','trim');

    if ($this->form_validation->run()) {   

$FORM = array(

    'NAME'                  => $this->input->post('NAME'),
    'ADDRESS'               => $this->input->post('ADDRESS'),
    'CONTACTNO'             => $this->input->post('CONTACTNO'),
   'EMAIL'             => $this->input->post('EMAIL'),
 //   'TERMSNODAYS'           => $this->input->post('TERMSNODAYS'),
//    'ISVAT'           => (Boolean)$this->input->post('ISVAT') ? 1 : 0,





    
);


        // === UPDATE EXISTING RECORD ===
        if ($this->input->post('ID') > 0) {
            $FORM['ID'] = $this->input->post('ID');
            $FORM['CANCELLEDBY']       = $this->session->ID;
            $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
            $this->db->update('SUPPLIER', $FORM, array('ID' => $FORM['ID']));
  
        } 
        // === CREATE NEW RECORD ===
        else {
    
                $FORM['CANCELLED'] = 0;
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());


            $this->db->insert('SUPPLIER', $FORM);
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

            $sql = $this->db->query("SELECT ID FROM SUPPLIER WHERE ID=? AND CANCELLED=0", array($this->input->post('ID')))->row();

            if( $sql ){
            
                    $this->db->update('SUPPLIER',array(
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
