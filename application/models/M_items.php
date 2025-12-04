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

    // public function Search(){

    //     $arrayData = array(
    //         '%'.$_POST['name'].'%'
    //     );

       
    //     if( $_POST['machineID'] > 0 ){
    //         $machQry = " AND I.MACHINEID=? ";
    //         $arrayData[] = $_POST['machineID'];
    //     }
    //     else{
    //         $machQry = "";
    //     }

    //     $arrayData[] = $_POST['LIMIT'];
    //     $arrayData[] = $_POST['ROW'];


    //     $sql = $this->db->query("SELECT  I.ID, I.ITEM_NAME, I.ACTIVE, I.COSTING, M.MACHINE_NAME, U.UNIT, U.CODE                    
                    
    //         FROM items I 
    //         INNER JOIN machines M ON M.ID = I.MACHINEID 
    //         LEFT JOIN unit U ON U.ID = I.UNITID
    //         WHERE  I.ITEM_NAME LIKE ? 
    //         $machQry
    //         AND I.CANCELLED=0
    //         ORDER BY I.ITEM_NAME
    //         LIMIT ? OFFSET ?", $arrayData)->result();

    //     return $sql;
    // }


    public function Search(){

    $where = " WHERE I.CANCELLED = 0 ";
    $params = [];

 
    $where .= " AND I.ITEM_NAME LIKE ? ";
    $params[] = '%' . $_POST['name'] . '%';

  
    if (!empty($_POST['supplierName'])) {
        $where .= " AND S.NAME LIKE ? ";
        $params[] = '%' . $_POST['supplierName'] . '%';
    }

    // MACHINE ID SEARCH (optional)
    if (!empty($_POST['machineID']) && $_POST['machineID'] > 0) {
        $where .= " AND I.MACHINEID = ? ";
        $params[] = $_POST['machineID'];
    }

    // SUPPLIER ID SEARCH (optional)
    if (!empty($_POST['supplierID']) && $_POST['supplierID'] > 0) {
        $where .= " AND I.SUPPLIERID = ? ";
        $params[] = $_POST['supplierID'];
    }

    // PAGINATION
    $where .= " ORDER BY I.ITEM_NAME LIMIT ? OFFSET ? ";
    $params[] = $_POST['LIMIT'];
    $params[] = $_POST['ROW'];

    // FINAL QUERY
    $sql = $this->db->query("
        SELECT I.ID,
               S.NAME AS SUPPLIERNAME,
               I.ITEM_NAME,
               I.ACTIVE,
               I.COSTING,
               M.MACHINE_NAME,
               U.UNIT,
               U.CODE
        FROM items I
        INNER JOIN machines M ON M.ID = I.MACHINEID
        LEFT JOIN unit U ON U.ID = I.UNITID
        LEFT JOIN supplier S ON S.ID = I.SUPPLIERID
        $where
    ", $params)->result();

    return $sql;
}



    public function List(){

        $sql = $this->db->query("SELECT I.ID, I.IMAGE, I.ITEM_NAME, I.DESCRIPTION, I.COSTING, I.UNITID, I.MACHINEID, M.MACHINE_NAME, I.ACTIVE,
                    U.CODE, U.UNIT 
                FROM items I
                INNER JOIN machines M ON I.MACHINEID = M.ID 
                LEFT JOIN unit U ON U.ID = I.UNITID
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
        $this->form_validation->set_rules('UNITID','Unit','trim|required');
        $this->form_validation->set_rules('MACHINEID','Classification','trim|required');
        $this->form_validation->set_rules('DESCRIPTION','Description','trim');
        $this->form_validation->set_rules('COSTING','Costing','trim');
         $this->form_validation->set_rules('SUPPLIERID','Supplier','trim|required');
        $this->form_validation->set_rules('ACTIVE','Active','trim');


        if ( $this->form_validation->run() ) {   

            $FORM = array(
                'ITEM_NAME'      => $this->input->post('ITEM_NAME'),
                'UNITID'         => $this->input->post('UNITID'),
                'MACHINEID'      => $this->input->post('MACHINEID'),
                'DESCRIPTION'    => $this->input->post('DESCRIPTION'),
                 'SUPPLIERID'    => $this->input->post('SUPPLIERID'),
                'COSTING'        => $this->input->post('COSTING'),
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



}