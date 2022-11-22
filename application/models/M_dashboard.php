<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_dashboard extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Submit_Announcement(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array()); 
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('ANNOUNCEMENT','Announcement','trim');

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'ANNOUNCEMENT' => $this->input->post('ANNOUNCEMENT'),
                'CANCELLED'    => (Boolean)$this->input->post('CANCELLED')
            );
            
            // execute update
            $FORM['UPDATEDBY']       = $this->session->ID;
            $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
            $this->db->update('announcement',$FORM, array( 
                'ID' => $this->input->post('ID')
            ));                
            
        }

        $data['ERROR'] .= validation_errors(); 

        return $data; 
    }

    public function Counts(){

        $sql = $this->db->query("
        SELECT 
            (SELECT SUM(O.TOTALAMOUNT) as AMOUNTORDER
            FROM orders O 
            WHERE O.PODATE=? and O.CANCELLED=0
            ) AS TOTALORDERS,
            (SELECT SUM(S.TOTALAMOUNT) as AMOUNTSTOCKOUT
            FROM stockout S 
            WHERE S.STOCKOUTDATE=? AND S.CANCELLED=0
            ) AS TOTALSTOCKOUT,
            (SELECT SUM(I.TOTALAMOUNT) as AMOUNTINVOICE
            FROM invoicing I 
            WHERE I.DELIVERYDATE=? AND I.CANCELLED=0
            ) AS TOTALINVOICE  
        ",array(
             date("Y-m-d"),
             date("Y-m-d"),
             date("Y-m-d")
        ))->row();

        return array('FORM' => $sql);
    }

    // invoice today
    public function Invoice_Today(){ 

        $sql = $this->db->query("SELECT MC.ID, MC.MACHINE_NAME,
            (SELECT SUM(INV.INVOICEQUANTITY) FROM invoicingdetails INV
            INNER JOIN invoicing IC ON INV.INVOICEID = IC.ID 
            INNER JOIN items I ON INV.ITEMID = I.ID
            WHERE I.MACHINEID = MC.ID AND IC.DELIVERYDATE=? AND IC.CANCELLED=0 AND INV.CANCELLED=0 AND I.CANCELLED=0 ) as QUANTITYCOUNT
            FROM machines MC
            WHERE MC.CANCELLED=0 ORDER BY MC.ID DESC",array(
                date("Y-m-d")
            ))->result();

        return array('LIST'=>$sql);          
    }

    public function Invoice_Monthly(){

        $sql = $this->db->query("SELECT MONTH(I.DELIVERYDATE) as MONTH, SUM(I.TOTALAMOUNT) as INVTOTALMONTHLY
            FROM invoicing I
            WHERE I.CANCELLED=0 AND YEAR(I.DELIVERYDATE)=2022
            GROUP BY MONTH(I.DELIVERYDATE)")->result();

        return array('FORM' => $sql);
    }

    public function Invoice_Yearly(){

        $sql = $this->db->query("
        SELECT 
            (SELECT SUM(I.TOTALAMOUNT) as INVTOTALYEARLY
            FROM invoicing I
            WHERE YEAR(I.DELIVERYDATE)=2022 AND I.CANCELLED=0
            ) AS YEAR2022,
            (SELECT SUM(I.TOTALAMOUNT) as INVTOTALYEARLY
            FROM invoicing I
            WHERE YEAR(I.DELIVERYDATE)=2023 AND I.CANCELLED=0
            ) AS YEAR2023,
            (SELECT SUM(I.TOTALAMOUNT) as INVTOTALYEARLY
            FROM invoicing I
            WHERE YEAR(I.DELIVERYDATE)=2024 AND I.CANCELLED=0
            ) AS YEAR2024,
            (SELECT SUM(I.TOTALAMOUNT) as INVTOTALYEARLY
            FROM invoicing I
            WHERE YEAR(I.DELIVERYDATE)=2025 AND I.CANCELLED=0
            ) AS YEAR2025   
        ")->row();

        return array('FORM' => $sql);
    }

    public function Collection_Today(){

        $sql = $this->db->query("SELECT
            SUM(P.TOTALAMOUNT)   AS COLLECTTODAY, 
            COUNT(P.TOTALAMOUNT) AS TOTALCOUNT, 
            (SELECT DISTINCT COUNT(PM.ORDEREDBY) FROM payment PM WHERE PM.RECEIVEDDATE=? AND PM.CANCELLED=0) AS SALESCOUNT 
            FROM payment P WHERE P.RECEIVEDDATE=? AND P.CANCELLED=0",array(
                date("Y-m-d"),
                date("Y-m-d")
        ))->row();

        return array('FORM' => $sql);
    }

    public function Collection_Monthly(){

        $sql = $this->db->query("SELECT MONTH(P.RECEIVEDDATE) as MONTH, SUM(P.TOTALAMOUNT) as COLLECTMONTHLY
            FROM payment P
            WHERE P.CANCELLED=0 AND YEAR(P.RECEIVEDDATE)=2022
            GROUP BY MONTH(P.RECEIVEDDATE)")->result();

        return array('FORM' => $sql);
    }

    public function Collection_Yearly(){

        $sql = $this->db->query("
        SELECT 
            (SELECT SUM(P.TOTALAMOUNT) as COLLECTYEARLY
            FROM payment P
            WHERE YEAR(P.RECEIVEDDATE)=2022 AND P.CANCELLED=0
            ) AS YEAR2022,
            (SELECT SUM(P.TOTALAMOUNT) as COLLECTYEARLY
            FROM payment P
            WHERE YEAR(P.RECEIVEDDATE)=2023 AND P.CANCELLED=0
            ) AS YEAR2023,
            (SELECT SUM(P.TOTALAMOUNT) as COLLECTYEARLY
            FROM payment P
            WHERE YEAR(P.RECEIVEDDATE)=2024 AND P.CANCELLED=0
            ) AS YEAR2024,
            (SELECT SUM(P.TOTALAMOUNT) as COLLECTYEARLY
            FROM payment P
            WHERE YEAR(P.RECEIVEDDATE)=2025 AND P.CANCELLED=0
            ) AS YEAR2025   
        ")->row();

        return array('FORM' => $sql);
    }

    public function Announcement(){

        $sqls = $this->db->query("SELECT * FROM announcement WHERE CANCELLED=0")->row();

        return array('FORM' => $sqls); 
    }
 
}