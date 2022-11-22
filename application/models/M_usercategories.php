<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_usercategories extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Submit_Usercategories(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CATEGORYNAME','Category Name','trim|required');
        $this->form_validation->set_rules('REMARKS','Remarks','trim|required');

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'CATEGORYNAME' => $this->input->post('CATEGORYNAME'),
                'REMARKS'      => $this->input->post('REMARKS'),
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
                $this->db->update('usercategories',$FORM, array( 
                    'ID' => $this->input->post('ID')
                ));                
            }
            else{
                // execute new                
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('usercategories', $FORM);
                $data['ID'] = $this->db->insert_id();
            }
        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Usercategories_List(){

        $sql = $this->db->query("SELECT * FROM usercategories 
            WHERE CANCELLED=0 AND (CATEGORYNAME LIKE? or REMARKS LIKE ?) ORDER BY ID DESC",array(
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%'
        ))->result();

        return array('LIST'=>$sql);        
    }

    public function Submit_Usercategories_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('usercategories', array('CANCELLED'=>1), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }
   
    public function Get_Form_Usercategories_Info(){

        $sql = $this->db->query("SELECT * FROM usercategories WHERE ID=? AND CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql);
    }
 
}