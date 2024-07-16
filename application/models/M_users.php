<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_users extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Search(){
        
        $sql = $this->db->query("SELECT  U.ID, U.NAME, U.DESIGNATION, U.USERNAME, U.USERLEVEL, U.MOBILENO, U.AVATAR, U.ISACTIVE, U.FLCHAR

            FROM users U
            WHERE U.NAME LIKE ? AND U.CANCELLED=0
            ORDER BY U.NAME
            LIMIT ? OFFSET ?", array(
                '%'.$_POST['name'].'%',
                $_POST['LIMIT'],
                $_POST['ROW']
            ))->result();

        return $sql;

    }


    public function List1(){

        $sql = $this->db->query("SELECT U.ID, U.NAME, U.DESIGNATION, U.FLCHAR, U.USERLEVEL, U.AVATAR, U.ISACTIVE
            FROM users U
            WHERE U.CANCELLED=0
            ORDER BY U.NAME")->result();

        return $sql;
    }

    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM users WHERE ID=? AND CANCELLED=0", array($ID))->row();        
        
        return $sql;
    }


    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('NAME','Name','trim');
        $this->form_validation->set_rules('FIRSTNAME','First Name','trim');
        $this->form_validation->set_rules('LASTNAME','Last Name','trim');
        $this->form_validation->set_rules('DESIGNATION','Designation','trim');
        $this->form_validation->set_rules('USERNAME','Username','trim');
        $this->form_validation->set_rules('PASSWORD','Password','trim');
        $this->form_validation->set_rules('USERLEVEL','User Level','trim');
        $this->form_validation->set_rules('MOBILENO','Mobile No','trim');
        $this->form_validation->set_rules('ISACTIVE','Active','trim');

        if ( $this->form_validation->run() ) { 

            $fl = substr($this->input->post('FIRSTNAME'),0,1).substr($this->input->post('LASTNAME'),0,1);

            $FORM = array(
                'NAME'              => $this->input->post('NAME'),
                'FIRSTNAME'         => $this->input->post('FIRSTNAME'),
                'LASTNAME'          => $this->input->post('LASTNAME'),
                'FLCHAR'            => strtoupper($fl),
                'DESIGNATION'       => $this->input->post('DESIGNATION'),
                'USERNAME'          => $this->input->post('USERNAME'),
                'USERLEVEL'         => $this->input->post('USERLEVEL'),
                'MOBILENO'          => $this->input->post('MOBILENO'),
                'ISACTIVE'          => (Boolean)$this->input->post('ISACTIVE') ? 1 : 0
            );

            $sql = $this->db->query("SELECT NAME FROM users WHERE ID!=? AND USERNAME=? LIMIT 1 ",array(
                $this->input->post('ID'),
                $this->input->post('USERNAME')
            ))->row();

            if( $sql ){
                $data['ERROR'] = 'Sorry, username is already registered. Please try again.';
            }
            else{
             
                if( $this->input->post('ID') > 0 ){

                    $FORM['ID'] = $this->input->post('ID');
                    $FORM['UPDATEDBY'] = $this->session->ID;
                    $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s',time());

                    $this->db->update('users', $FORM, array('ID' => $FORM['ID']));              
                }
                else{
                    
                    $FORM['PASSWORD'] = password_hash('12345', PASSWORD_DEFAULT);

                    $FORM['CANCELLED'] = 0;
                    $FORM['CREATEDBY'] = $this->session->ID;
                    $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());

                    $this->db->insert('users', $FORM);

                    $FORM['ID'] = $this->db->insert_id();
                }

                $data['SUCCESS']['ID'] = $FORM['ID'];
            }
        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }


    public function Submit_Reset_Password(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) { 

            $this->db->update('users', array(
                'PASSWORD' => password_hash('12345', PASSWORD_DEFAULT)
            ), array('ID' => $this->input->post('ID'))); 

        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Submit_Delete(){

    }


    // ========== below is DEPRECATED

    private function isBoolean($value){
        return $value == true ? 1 : 0;
    }

    public function Submit_Users(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('NAME','Name','trim');
        $this->form_validation->set_rules('USERNAME','Username','trim');
        $this->form_validation->set_rules('PASSWORD','Password','trim');
        $this->form_validation->set_rules('USERCATEGORIESID','User Category','trim');
        $this->form_validation->set_rules('MOBILENO','Mobile No','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('MSGSALESORDER','Msg Sales Order','trim');
        $this->form_validation->set_rules('MSGSTOCKOUT','Msg Stock Out','trim');
        $this->form_validation->set_rules('MSGINVOICING','Msg Invoicing','trim');
        $this->form_validation->set_rules('MSGRECEIPT','Msg Receipt','trim');
        $this->form_validation->set_rules('MSGPAYMENT','Msg Payment','trim');
        $this->form_validation->set_rules('MSGDEPOSIT','Msg Deposit','trim');
        $this->form_validation->set_rules('MSGACTIVITY','Msg Activity','trim');

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'NAME'             => $this->input->post('NAME'),
                'USERNAME'         => $this->input->post('USERNAME'),
                'USERCATEGORIESID' => $this->input->post('USERCATEGORIESID'),
                'MOBILENO'         => $this->input->post('MOBILENO'),
                'REMARKS'          => $this->input->post('REMARKS'),
                'MSGSALESORDER'    => $this->isBoolean($this->input->post('MSGSALESORDER')),
                'MSGSTOCKOUT'      => $this->isBoolean($this->input->post('MSGSTOCKOUT')),
                'MSGINVOICING'     => $this->isBoolean($this->input->post('MSGINVOICING')),
                'MSGRECEIPT'       => $this->isBoolean($this->input->post('MSGRECEIPT')),
                'MSGPAYMENT'       => $this->isBoolean($this->input->post('MSGPAYMENT')),
                'MSGDEPOSIT'       => $this->isBoolean($this->input->post('MSGDEPOSIT')),
                'MSGACTIVITY'      => $this->isBoolean($this->input->post('MSGACTIVITY')),
                'CANCELLED'        => (Boolean)$this->input->post('CANCELLED')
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
                $this->db->update('users',$FORM, array( 
                    'ID' => $this->input->post('ID')
                ));                
            }
            else{
                $FORM['PASSWORD'] = password_hash($this->input->post('PASSWORD'), PASSWORD_DEFAULT);

                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('users', $FORM);
                $data['ID'] = $this->db->insert_id();
            }
        }

        $data['ERROR'] .= validation_errors();

        return $data;
    } 

    public function Users_List(){

        $sql = $this->db->query("SELECT U.ID, U.NAME, U.USERNAME, U.USERCATEGORIESID, C.CATEGORYNAME, U.MOBILENO 
            FROM users U
            INNER JOIN usercategories C ON U.USERCATEGORIESID = C.ID 
            WHERE U.CANCELLED=0 AND (U.ID LIKE? or U.NAME LIKE? or U.USERNAME LIKE? or C.CATEGORYNAME LIKE? or U.MOBILENO LIKE?) ORDER BY U.NAME ASC",array(
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%'
        ))->result();

        return array('LIST'=>$sql);        
    }

   public function Submit_Users_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('users', array('CANCELLED'=>1), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Submit_Reset_Pass_Users(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
             $this->db->update('users', array('PASSWORD'=>12345), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }
   
    public function Get_Form_Users_Info(){
        
        $sql = $this->db->query("SELECT U.ID, U.NAME, U.USERNAME,  U.USERCATEGORIESID, U.MOBILENO, C.CATEGORYNAME, U.REMARKS, U.MSGSALESORDER, U.MSGSTOCKOUT, U.MSGINVOICING, U.MSGRECEIPT, U.MSGPAYMENT, U.MSGDEPOSIT, U.MSGACTIVITY 
            FROM users U
            INNER JOIN usercategories C ON U.USERCATEGORIESID = C.ID 
            WHERE U.ID=? AND U.CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql);
    }
   
    public function Get_Form_Dropdown_Usercategories_Info(){

        $sql = $this->db->query("SELECT * FROM usercategories WHERE CANCELLED=0")->result();

        return array('USERCATEGORIES' => $sql);
    }

    public function Username_List(){

        $sql = $this->db->query("SELECT USERNAME FROM users WHERE CANCELLED=0")->result();

        return array('LIST' => $sql);
    }

}