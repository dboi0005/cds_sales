<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_servicereport extends CI_Model{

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

    // Optional: add salesRep filter if needed later
    // if ($this->session->isSales) {
    //     $arrayData[] = $this->session->ID;
    //     $salesRep = " AND O.SERVEBYID = ? ";
    // } else {
    //     $salesRep = "";
    // }

    $sql = "SELECT S.*,U.NAME,C.CUSTOMERNAME FROM SERVICEREPORT S
        INNER JOIN USERS U ON S.SERVEBYID = U.ID
        INNER JOIN CUSTOMERS C ON C.ID = S.CUSTOMERID
        WHERE DATE(S.CREATEDDATETIME) BETWEEN ? AND ?
        ORDER BY S.ID DESC
    ";

    $result = $this->db->query($sql, $arrayData)->result();

    return $result;
}
    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM orders WHERE ID=? AND CANCELLED=0", array($ID))->row();

        if( $sql ){

            $sql->DETAILS = $this->db->query("SELECT D.*,
                    I.ITEM_NAME,
                    U.CODE, U.UNIT
                FROM orderdetails D  
                INNER JOIN items I ON I.ID = D.ITEMID
                LEFT JOIN unit U ON U.ID = I.UNITID
                WHERE D.HEADERID=? AND D.CANCELLED=0 ",array($sql->ID))->result();

            $sql->LOGS = $this->db->query("SELECT L.*, 
                    U.NAME AS LOGNAME, U.AVATAR, U.DESIGNATION, U.FLCHAR
                FROM logs L
                INNER JOIN users U ON U.ID = L.LOGBY
                WHERE L.REFID=? AND L.LOGSOURCE='SO'
                ORDER BY L.LOGDATE DESC, L.ID DESC", $sql->ID)->result();

            $sql->REMOVE_DETAILS = array();
        }
        
        return $sql;
    }


public function Submit_Form()
{
    $data = array('ERROR' => '', 'SUCCESS' => array());    

    $this->load->library('form_validation'); 

    // === Validation Rules ===
    $this->form_validation->set_rules('ID', 'ID', 'trim');
    $this->form_validation->set_rules('CUSTOMERID', 'Customer ID', 'trim|required');
    $this->form_validation->set_rules('SERVEBYID', 'Sales Rep', 'trim|required');
    $this->form_validation->set_rules('EQUIPMENTMODEL', 'Equipment & Model', 'trim|required');
    $this->form_validation->set_rules('SN', 'SN', 'trim|required');
    $this->form_validation->set_rules('SOFTWAREVERSION', 'Software Version', 'trim');
    $this->form_validation->set_rules('TRAVELTIME', 'Travel Time', 'trim|required');
    $this->form_validation->set_rules('REMARKS', 'Remarks', 'trim');

    if ($this->form_validation->run()) {   

$FORM = array(
    'CUSTOMERID'        => $this->input->post('CUSTOMERID'),
    'SERVEBYID'         => $this->input->post('SERVEBYID'),
    'EQUIPMENTMODEL'    => $this->input->post('EQUIPMENTMODEL'),
    'SN'                => $this->input->post('SN'),
    'TRAVELTIME'        => date('Y-m-d H:i:s', strtotime($this->input->post('TRAVELTIME'))),
    'SOFTWAREVERSION'   => $this->input->post('SOFTWAREVERSION'),
    'ACTIONS'           => $this->input->post('ACTIONS'),
    'REMARKS'           => $this->input->post('REMARKS'),
    'TIMEIN'        => date('Y-m-d H:i:s', strtotime($this->input->post('TIMEIN'))),
    'TIMEOUT'        => date('Y-m-d H:i:s', strtotime($this->input->post('TIMEOUT'))),
    'PM'                => $this->input->post('PM'),
    'CM'                => $this->input->post('CM'),


    // --- Customer Complaints & Problems ---
    'COMPLAINT1'        => $this->input->post('COMPLAINT1'),
    'PROBLEM1'          => $this->input->post('PROBLEM1'),
    'COMPLAINT2'        => $this->input->post('COMPLAINT2'),
    'PROBLEM2'          => $this->input->post('PROBLEM2'),
    'COMPLAINT3'        => $this->input->post('COMPLAINT3'),
    'PROBLEM3'          => $this->input->post('PROBLEM3'),
    'COMPLAINT4'        => $this->input->post('COMPLAINT4'),
    'PROBLEM4'          => $this->input->post('PROBLEM4'),

    // --- Spare Parts ---
    'SPAREPARTSREF1'    => $this->input->post('SPAREPARTSREF1'),
    'SPAREPARTSDESC1'   => $this->input->post('SPAREPARTSDESC1'),
    'QTY1'              => $this->input->post('QTY1'),

    'SPAREPARTSREF2'    => $this->input->post('SPAREPARTSREF2'),
    'SPAREPARTSDESC2'   => $this->input->post('SPAREPARTSDESC2'),
    'QTY2'              => $this->input->post('QTY2'),

    'SPAREPARTSREF3'    => $this->input->post('SPAREPARTSREF3'),
    'SPAREPARTSDESC3'   => $this->input->post('SPAREPARTSDESC3'),
    'QTY3'              => $this->input->post('QTY3'),

    // --- Job / Invoice Flags ---
    'ISFREEOFCHARGE'    => $this->input->post('ISFREEOFCHARGE') ? 1 : 0,
    'ISFORMONITORING'   => $this->input->post('ISFORMONITORING') ? 1 : 0,
    'ISINVOICE'         => $this->input->post('ISINVOICE') ? 1 : 0,
    'INVOICE'           => $this->input->post('INVOICE'),
    'SPARETOTAL'        => $this->input->post('SPARETOTAL'),
    'JOBTYPEOTHERS'     => $this->input->post('JOBTYPEOTHERS'),

    // --- Equipment Status ---
    'ISOPERATIONAL'     => $this->input->post('ISOPERATIONAL') ? 1 : 0,
    'ISNONOPERATIONAL'  => $this->input->post('ISNONOPERATIONAL') ? 1 : 0,
    'TOBEMONITORED'     => $this->input->post('TOBEMONITORED') ? 1 : 0,
    'DAYSMONITORED'     => $this->input->post('DAYSMONITORED'),
);


        // === UPDATE EXISTING RECORD ===
        if ($this->input->post('ID') > 0) {
            $FORM['ID'] = $this->input->post('ID');
            $this->db->update('servicereport', $FORM, array('ID' => $FORM['ID']));
        } 
        // === INSERT NEW RECORD ===
        else {
            $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());

            // Insert first to get new ID
            $this->db->insert('servicereport', $FORM);
            $newID = $this->db->insert_id();

            // Generate REPORTNO using current year + zero-padded ID
            $year = date('Y'); // e.g., 2025
            $FORM['REPORTNO'] = $year . str_pad($newID, 5, '0', STR_PAD_LEFT);

            // Update record with REPORTNO
            $this->db->update('servicereport', array('REPORTNO' => $FORM['REPORTNO']), array('ID' => $newID));

            $FORM['ID'] = $newID;
        }

        $data['SUCCESS']['ID'] = $FORM['ID'];
        $data['SUCCESS']['REPORTNO'] = $FORM['REPORTNO'];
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
