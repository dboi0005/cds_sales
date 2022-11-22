<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_maintenance extends CI_Model{ 
 
    function __construct(){ 
 
        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Submit_Maintenance(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array()); 
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim');
        $this->form_validation->set_rules('MACHINE','Machine','trim');
        $this->form_validation->set_rules('STATUSID','Status ID','trim');
        $this->form_validation->set_rules('MAINTENANCEDATE','Maintenance Date','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
        $this->form_validation->set_rules('DESCRIPTION','Description','trim');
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
                'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                'MACHINE'         => $this->input->post('MACHINE'),
                'STATUSID'        => $this->input->post('STATUSID'),
                'MAINTENANCEDATE' => $this->input->post('MAINTENANCEDATE'),
                'POSTED'          => (Boolean)$this->input->post('POSTED'),
                'DESCRIPTION'     => $this->input->post('DESCRIPTION'),
                'CANCELLED'       => (Boolean)$this->input->post('CANCELLED')  
            );

            // identify if there is image in upload file
            if ($uploadData) {
                $FORM['UPLOAD'] = 'uploads/' . $file_name .'.'. $extension;
            }

            // for posted 
            if ( $this->input->post('POSTED') == "true"){  

                $FORM['POSTED'] = 1;
                $FORM['POSTEDBY'] = $this->session->ID;
                $FORM['POSTEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{

                $FORM['POSTED'] = 0;
            }

            // for cancelled
            if ( $this->input->post('CANCELLED') == "true"){ 

                $FORM['CANCELLED'] = 1;
                $FORM['CANCELLEDBY'] = $this->session->ID;
                $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{

                $FORM['CANCELLED'] = 0;
            }
            
            // execute update or create
            if( $this->input->post('ID') > 0 ){

                // execute update
                $FORM['UPDATEDBY']       = $this->session->ID; 
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('maintenance',$FORM, array( 
                    'ID' => $this->input->post('ID')
                )); 

            }
            else{

                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('maintenance', $FORM);
                $data['ID'] = $this->db->insert_id();
            }

        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Submit_File_Upload(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array()); 
 
        $this->load->library('form_validation');
        $this->form_validation->set_rules('DESCRIPTION','Description','trim');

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
                'DESCRIPTION' => $this->input->post('DESCRIPTION') 
            );

            // identify if there is image in upload file
            if ($uploadData) {
                $FORM['UPLOAD'] = 'uploads/' . $file_name .'.'. $extension;
            }

            // execute update
            if( $this->input->post('ID') > 0 ){

                $this->db->update('maintenance',$FORM, array( 
                    'ID' => $this->input->post('ID')
                )); 
            }

        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Maintenance_List(){

        $sql = $this->db->query("SELECT M.ID, M.MAINTENANCEDATE, U.NAME AS SALESREP, M.CUSTOMERID, C.CUSTOMERNAME AS HOSPITAL, M.MACHINE, M.STATUSID, MS.STATUS, M.MAINTENANCEDATE, M.POSTED
            FROM maintenance M
            INNER JOIN users U ON M.CREATEDBY = U.ID
            INNER JOIN customers C ON M.CUSTOMERID = C.ID
            INNER JOIN maintenancestatus MS ON M.STATUSID = MS.ID
            WHERE M.CANCELLED=0 AND 
            M.MAINTENANCEDATE IN ( SELECT MAINTENANCEDATE FROM maintenance WHERE MAINTENANCEDATE>=? and MAINTENANCEDATE<=? )
            AND (M.ID LIKE? or M.MAINTENANCEDATE LIKE? or U.NAME LIKE? or C.CUSTOMERNAME LIKE? or M.MACHINE LIKE? or MS.STATUS LIKE? ) 
            ORDER BY ID DESC",array(
                $_POST['DATE_FROM'],
                $_POST['DATE_TO'],
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%' 
        ))->result();

        return array('LIST'=>$sql);        
    }
 
    public function Get_Form_Maintenance_Info(){

        $sql = $this->db->query("SELECT M.ID, M.MAINTENANCEDATE, M.CUSTOMERID, M.MACHINE, M.STATUSID, M.MAINTENANCEDATE, M.POSTED, M.POSTEDDATETIME, M.DESCRIPTION, M.UPLOAD
            FROM maintenance M
            INNER JOIN maintenancestatus MS ON M.STATUSID = MS.ID
            WHERE M.ID=? AND M.CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql); 
    }

    public function Get_Form_Dropdown_Status(){

        $sql = $this->db->query("SELECT * FROM maintenancestatus WHERE CANCELLED=0 ")->result();

        return array('STATUS' => $sql);
    }

}