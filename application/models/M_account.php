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

    public function Submit_Account(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('NAME','Name','trim|required');
        $this->form_validation->set_rules('USERNAME','Username','trim|required');
        $this->form_validation->set_rules('PASSWORD','Password','trim');

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'NAME'     => $this->input->post('NAME'), 
                'USERNAME' => $this->input->post('USERNAME'),
                'PASSWORD' => password_hash($this->input->post('PASSWORD'), PASSWORD_DEFAULT)
            );
            
            if( $this->input->post('ID') > 0 ){

                // execute update
                $FORM['UPDATEDBY']       = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('users',$FORM, array( 
                    'ID' => $this->input->post('ID')
                ));                
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

    public function Forgot_Password(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('RECOVERUSERNAME','Name','trim');
        $this->form_validation->set_rules('RECOVERNUMBER','Username','trim');

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'USERNAME' => $this->input->post('RECOVERUSERNAME'), 
                'PASSWORD' => $this->input->post('RECOVERNUMBER')
            );

            $recoveraccount = $this->db->query('SELECT DISTINCT ID, USERNAME FROM users WHERE USERNAME=? AND CANCELLED=0',array(
                $this->input->post('RECOVERUSERNAME')
            ))->result();
            
            if( COUNT($recoveraccount) == 1 ){

                // execute update
                $generate_pass    = date('HbiCs', time());
                $FORM['USERNAME'] = $recoveraccount[0]->USERNAME;
                $FORM['PASSWORD'] = $generate_pass;
                $this->db->update('users',$FORM, array( 
                    'ID' => $recoveraccount[0]->ID
                ));

                // execute sms to recover account 
                $msgmobileno = '0'. $this->input->post('RECOVERNUMBER');
                $msgmobileno = preg_replace('/\D/', '', $msgmobileno);
                $date        = new DateTime();

                if( strlen($msgmobileno) == 11){

                    $sms = array(
                        'CLIENT'        => "Sales Management System",
                        'TITLE'         => "Recover Your Password" . "-" . $date->format("Y-m-d H:i:s.v"),
                        'HEADERID'      => $recoveraccount[0]->ID,
                        'MOBILENO'      => $msgmobileno, 
                        'BODY'          => "Hi " . $recoveraccount[0]->USERNAME . ',' .
                                           "\n\nThe password for your Sales Account was recently changed, your new password is '" 
                                           . $generate_pass . "' with username '" . $recoveraccount[0]->USERNAME . "'",
                        'DATETOPROCESS' => $date->format("Y-m-d H:i:s.v"),
                        'DATECREATED'   => $date->format("Y-m-d H:i:s.v"),
                        'STATUS'        => 'QUEUE',
                        'PRIORITYLEVEL' => 2
                    );

                    $options = array(
                        'http' => array(
                            'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                            'method'  => 'POST',
                            'content' => http_build_query($sms)
                        )
                    ); 

                    if( @fsockopen("www.example.com",80) ){

                        $url = 'http://sms.solarestech.com/api/insert';

                        $context  = stream_context_create($options);
                        $result = file_get_contents($url, false, $context);

                        // if ($result === FALSE) { 
                        //     return false;
                        // }
                        // else{  
                        //     return true;
                        // }
                    }
                }else{
                    // return false;
                } 

            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }
   
    public function Get_Form_Account_Info(){
        
        $sql = $this->db->query("SELECT * FROM users WHERE ID=? AND CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql);
    }

}