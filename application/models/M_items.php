<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_items extends CI_Model{ 

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
 
    } 

    public function Search(){

        $arrayData = array(
            '%'.$_POST['name'].'%'
        );

       
        if( $_POST['machineID'] > 0 ){
            $machQry = " AND I.MACHINEID=? ";
            $arrayData[] = $_POST['machineID'];
        }
        else{
            $machQry = "";
        }

        $arrayData[] = $_POST['LIMIT'];
        $arrayData[] = $_POST['ROW'];


        $sql = $this->db->query("SELECT  I.ID, I.ITEM_NAME, I.ACTIVE, M.MACHINE_NAME                         
                    
            FROM items I 
            INNER JOIN machines M ON M.ID = I.MACHINEID 
            WHERE  I.ITEM_NAME LIKE ? 
            $machQry
            AND I.CANCELLED=0
            ORDER BY I.ITEM_NAME
            LIMIT ? OFFSET ?", $arrayData)->result();

        return $sql;
    }


    public function List(){

        $sql = $this->db->query("SELECT I.ID, I.IMAGE, I.ITEM_NAME, I.DESCRIPTION,  I.MACHINEID, M.MACHINE_NAME, I.ACTIVE 
                FROM items I
                INNER JOIN machines M ON I.MACHINEID = M.ID 
                WHERE I.CANCELLED=0  
                ORDER BY I.ITEM_NAME ")->result();

        return $sql; 
    }


    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM items WHERE ID=? AND CANCELLED=0", array($ID))->row();        
        
        return $sql;
    }


    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('ITEM_NAME','Item Name','trim|required');
        $this->form_validation->set_rules('MACHINEID','Classification','trim|required');
        $this->form_validation->set_rules('DESCRIPTION','Description','trim');
        $this->form_validation->set_rules('ACTIVE','Active','trim');


        if ( $this->form_validation->run() ) {   

            $FORM = array(
                'ITEM_NAME'      => $this->input->post('ITEM_NAME'),
                'MACHINEID'      => $this->input->post('MACHINEID'),
                'DESCRIPTION'    => $this->input->post('DESCRIPTION'),
                'ACTIVE'         => (Boolean)$this->input->post('ACTIVE') ? 1 : 0
            );

            if( $this->input->post('ID') > 0 ){
                $FORM['ID'] = $this->input->post('ID');
                $FORM['UPDATEDBY'] = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->update('items', $FORM, array('ID' => $FORM['ID']));
            }
            else{
                
                $FORM['CANCELLED'] = 0;
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->insert('items', $FORM);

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



  
    public function Submit_Items(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('ITEMS_NAME','Items Name','trim');
        // $this->form_validation->set_rules('UNITID','Unit ID','trim');
        $this->form_validation->set_rules('MACHINEID','Machine ID','trim');
        $this->form_validation->set_rules('DESCRIPTION','Description','trim');
        $this->form_validation->set_rules('ACTIVE','Active','trim');
        $this->form_validation->set_rules('CANCELLED','Cancelled','trim');          

        if ( $this->form_validation->run() ) {  

            if(isset($_FILES['file']['name'])){
                $array = explode('.', $_FILES['file']['name']);
                $extension = end($array);

                $file_name = basename($_FILES['file']['tmp_name']);
                $file_name = str_replace('.tmp','',$file_name);

                $config['upload_path']   = 'uploads';
                $config['allowed_types'] = 'jpg|jpeg|png|pdf|xlsx';
                $config['max_size']      = 10000;
                $config['file_name']     = $file_name .'.'. $extension;

                $this->load->library('upload',$config);
                if($this->upload->do_upload('file')){
                    $uploadData = $this->upload->data();
                }
            }
            else{
                $uploadData = array(); 
            }
 
            $FORM = array(
                'ITEM_NAME'   => $_POST['ITEM_NAME'],
                // 'UNITID'      => $_POST['UNITID'],
                'MACHINEID'   => $_POST['MACHINEID'],
                'DESCRIPTION' => $_POST['DESCRIPTION'],
                'ACTIVE'      => 1,
                'CANCELLED'   => 0
            );

            // identify if there is image in upload file
            if ($uploadData) {
                $FORM['IMAGE'] = 'uploads/' . $file_name .'.'. $extension;
            }

            // for active
            if ( $this->input->post('ACTIVE') == "true"){ 
                $FORM['ACTIVE'] = 1;
            }
            else{
                $FORM['ACTIVE'] = 0;
            }

            // for cancelled
            if ( $this->input->post('CANCELLED') == "true"){ 
                $FORM['CANCELLED'] = 1;
                $FORM['CANCELLEDBY'] = $this->session->ID;
                $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{
                $FORM['CANCELLED'] = 0;
                $FORM['CANCELLEDBY'] = 0;
                $FORM['CANCELLEDDATETIME'] = null; 
            }

            // execute update and save
            if( isset($_POST['ID']) ){
                // execute update 
                $FORM['UPDATEDBY']       = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('items',$FORM, array( 
                    'ID' => $this->input->post('ID') 
                ));                
            }
            else{
                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('items', $FORM);
                $data['ID'] = $this->db->insert_id();
            }
        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Items_List(){

        $sql = $this->db->query("SELECT I.ID, I.IMAGE, I.ITEM_NAME, I.DESCRIPTION,  I.MACHINEID, M.MACHINE_NAME, I.ACTIVE 
                FROM items I
                INNER JOIN machines M ON I.MACHINEID = M.ID 
                WHERE I.CANCELLED=0 AND (I.ID LIKE? or I.ITEM_NAME LIKE? or I.DESCRIPTION LIKE? or M.MACHINE_NAME LIKE ?) 
                ORDER BY M.MACHINE_NAME ASC, I.ITEM_NAME ASC",array(
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%', 
                '%'.$_POST['name'].'%' 
        ))->result();

        return array('LIST'=>$sql);        
    }

    public function Submit_Items_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
        
            $USERID = $this->session->ID;
            $DATETIME = date('Y-m-d H:i:s', time());
            
            $this->db->update('items', array(
                'CANCELLEDBY'        => $USERID, 
                'CANCELLEDDATETIME'  => $DATETIME, 
                'CANCELLED'          => 1
            ), array('ID'=>$_POST['ID']) );
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Submit_Items_Active(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('items', array('ACTIVE'=>1), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Submit_Items_Not_Active(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('items', array('ACTIVE'=>0), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Get_Form_Items_Info(){

        $sql = $this->db->query("SELECT I.ID, I.IMAGE, I.ITEM_NAME, I.DESCRIPTION, I.MACHINEID, M.MACHINE_NAME, I.ACTIVE 
                FROM items I
                INNER JOIN machines M ON I.MACHINEID = M.ID 
                WHERE I.ID=? AND I.CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql);
    }
  
    public function Get_Form_Dropdown_Machine_Info(){

        $sql = $this->db->query("SELECT * FROM machines WHERE CANCELLED=0 ORDER BY MACHINE_NAME ASC")->result();

        return array('MACHINES' => $sql);
    }

    public function Identify_Item_Name(){

        $sql = $this->db->query("SELECT DISTINCT ID, ITEM_NAME FROM items WHERE CANCELLED=0")->result();

        return array('LIST'=>$sql);        
    }

    public function Get_Form_Dropdown_Unit_Info(){

        $sql = $this->db->query("SELECT ID, UNIT, CODE FROM unit WHERE CANCELLED=0 ORDER BY ID DESC")->result();

        return array('UNIT' => $sql);
    }

}