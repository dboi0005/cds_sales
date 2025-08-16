<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_account extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    
    public function Form(){

        $sql = $this->db->query("SELECT * FROM users WHERE ID=? LIMIT 1", array($this->session->ID))->row();

        return $sql;
    }



    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('FIRSTNAME','First Name','trim|required');
        $this->form_validation->set_rules('LASTNAME','Last Name','trim|required');
        $this->form_validation->set_rules('DESIGNATION','Designation','trim|required');
        $this->form_validation->set_rules('USERNAME','Username','trim|required');

        if ( $this->form_validation->run() ) { 

            $sql = $this->db->query("SELECT NAME FROM users WHERE ID!=? AND USERNAME=? LIMIT 1 ",array(
                $this->session->ID,
                $this->input->post('USERNAME')
            ))->row();

            if( $sql ){
                $data['ERROR'] = 'Sorry, username is already registered. Please try again.';
            }
            else{

                $fl = substr($this->input->post('FIRSTNAME'),0,1).substr($this->input->post('LASTNAME'),0,1);

                $FORM = array(
                    'FIRSTNAME'     => $this->input->post('FIRSTNAME'), 
                    'LASTNAME'      => $this->input->post('LASTNAME'), 
                    'NAME'          => $this->input->post('NAME'), 
                    'FLCHAR'        => strtoupper($fl),
                    'DESIGNATION'   => $this->input->post('DESIGNATION'), 
                    'USERNAME'      => $this->input->post('USERNAME')
                );
                
                $this->db->update('users',$FORM, array( 
                    'ID' => $this->session->ID
                ));                
    
                $this->session->NAME = $this->input->post('NAME');
                $this->session->DESIGNATION = $this->input->post('DESIGNATION');
                $this->session->USER_NAME = $this->input->post('USERNAME');
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

    public function Submit_Password(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('NPASSWORD','New Passowrd','trim|required');

        if ( $this->form_validation->run() ) { 

            $this->db->update('users',array(
                'PASSWORD' => password_hash($this->input->post('NPASSWORD'), PASSWORD_DEFAULT)
            ), array( 
                'ID' => $this->session->ID
            ));                
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }


    
    public function Upload_Avatar(){

        $response = '';

        $webPath = 'uploads/account';
        if ( !is_dir($webPath) ) {

            $mkdirErrorArray = array();

            if(! @mkdir($webPath, 0777, $recursive = true)){
                $mkdirErrorArray = error_get_last();
                var_dump($mkdirErrorArray); 
            }
        }

        $webPath = $webPath.'/'.$this->session->ID;
        
        if ( !is_dir($webPath) ) {

            $mkdirErrorArray = array();

            if(! @mkdir($webPath, 0777, $recursive = true)){
                $mkdirErrorArray = error_get_last();
                var_dump($mkdirErrorArray);
            }
        }

        $webPath = $webPath.'/';

        $config['upload_path'] = $webPath;
        $config['allowed_types'] = '*';
        $config['overwrite'] = FALSE;
        $config['remove_spaces'] = TRUE;
        $config['max_size'] = 6000;

        $fileName = str_replace(array('Ñ','ñ',),'N', $_FILES["file"]['name']);

        $config['file_name'] = $fileName;


        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ( ! $this->upload->do_upload('file')) {
            $response = $this->upload->display_errors(' ',' ');
        }
        else {

            $data = $this->upload->data();

            $webPath = $webPath.$data['file_name'];

            $this->db->update('users', array('AVATAR' => $webPath), array('ID'=> $this->session->ID));
            
            $this->session->AVATAR = $webPath;

            clearstatcache();

            $response = array('UPLOAD' => $webPath);          
        }

        return $response;
    }


    public function Submit_Crop(){

        $path = 'uploads/account/'.$this->session->ID;

        $data = str_replace('data:image/png;base64,','', $this->input->post('base64'));
        $data = str_replace('[removed]','', $data);

        if( ! empty($data) ){

            $data = base64_decode($data);

            $newFileName = $path.'/user_avatar_'.$this->session->ID.'.png';
            
            file_put_contents($newFileName, $data);

            $this->db->update('users', array(
                'AVATAR' => $newFileName
            ),array('ID' => $this->session->ID));

            $this->session->AVATAR = $newFileName;
        }
    }

	public function Get_User_Data()
	{
		$sql = $this->db->query("SELECT * FROM users WHERE ID=? LIMIT 1", array($this->session->ID))->row();
		return $sql;
	}

}
