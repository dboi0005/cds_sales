<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_customers extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }

    }

    public function Search(){

        $arrayData = array(
            '%'.$_POST['name'].'%',
            '%'.$_POST['name'].'%',
            '%'.$_POST['name'].'%',
            '%'.$_POST['name'].'%',
            '%'.$_POST['name'].'%',
            '%'.$_POST['name'].'%'
        );


        $sql = $this->db->query("SELECT C.ID, C.CUSTOMERNAME, C.ACRONYM, C.REPRESENTATIVE, C.DESIGNATION, C.REPMOBILENO, C.ADDRESS, C.CONTACTPERSON, C.MOBILENO, C.POSITION,
                U.NAME AS SALESREPNAME, U.AVATAR
            FROM customers C
            LEFT join users U ON U.ID = C.SALESREPID
            WHERE (C.CUSTOMERNAME LIKE ? OR C.ACRONYM LIKE ? OR C.REPRESENTATIVE LIKE ? OR C.CONTACTPERSON LIKE ? OR C.ADDRESS LIKE ? OR U.NAME LIKE ? )
            AND C.CANCELLED=0
            ORDER BY C.CUSTOMERNAME", $arrayData)->result();

        return $sql;
    }

    public function List1(){

        $sql = $this->db->query("SELECT C.ID, C.CUSTOMERNAME, C.ACRONYM, C.TIN, C.SALESREPID, C._refid, C.ADDRESS
            FROM customers C
            WHERE C.CANCELLED=0
            ORDER BY C.CUSTOMERNAME")->result();

        return $sql;
    }

    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM customers WHERE ID=? AND CANCELLED=0", array($ID))->row();        
        
        return $sql;
    }

    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('SALESREPID','Sales Representative','trim');
        $this->form_validation->set_rules('CUSTOMERNAME','Customer Name','trim|required');
        $this->form_validation->set_rules('ACRONYM','Acronym','trim');
        $this->form_validation->set_rules('TIN','TIN','trim');
        $this->form_validation->set_rules('ADDRESS','Address','trim');
        
        $this->form_validation->set_rules('REPRESENTATIVE','Representative Name','trim');
        $this->form_validation->set_rules('DESIGNATION','Representative Designation','trim');
        $this->form_validation->set_rules('REPMOBILENO','Representative Mobile No','trim');
        
        $this->form_validation->set_rules('DATEPROPOSAL','Date Proposal','trim');
        $this->form_validation->set_rules('DATEPRESENTATION','Date Presentation','trim');

        $this->form_validation->set_rules('CONTACTPERSON','Contact Person Name','trim');
        $this->form_validation->set_rules('MOBILENO','Contact Person MObile no','trim');
        $this->form_validation->set_rules('POSITION','Contact Person Position','trim');
        $this->form_validation->set_rules('EMAIL','Contact Person Email','trim');

        $this->form_validation->set_rules('OTHERCONTACTPERSON','Other Contact Person Name','trim');
        $this->form_validation->set_rules('OTHERMOBILENO','Other Contact Person mobile no','trim');
        $this->form_validation->set_rules('OTHERPOSITION','Other Contact Person position','trim');
        $this->form_validation->set_rules('OTHEREMAIL','Other Contact Person Email','trim');
		$this->form_validation->set_rules('_refid','Reference Support ID','trim');

        if ( $this->form_validation->run() ) {   

            $FORM = array(
                'SALESREPID'        => $this->input->post('SALESREPID'),
                'CUSTOMERNAME'      => $this->input->post('CUSTOMERNAME'),
                'ACRONYM'           => $this->input->post('ACRONYM'),
                'TIN'               => $this->input->post('TIN'),
                'ADDRESS'           => $this->input->post('ADDRESS'),

                'REPRESENTATIVE'    => $this->input->post('REPRESENTATIVE'),
                'DESIGNATION'       => $this->input->post('DESIGNATION'),
                'REPMOBILENO'       => $this->input->post('REPMOBILENO'),

                'DATEPROPOSAL'      => is_null($this->input->post('DATEPROPOSAL')) ? NULL :  date('Y-m-d H:i:s',strtotime($this->input->post('DATEPROPOSAL'))),
                'DATEPRESENTATION'  => is_null($this->input->post('DATEPRESENTATION')) ? NULL :  date('Y-m-d H:i:s',strtotime($this->input->post('DATEPRESENTATION'))),

                'CONTACTPERSON'    	=> $this->input->post('CONTACTPERSON'),
                'MOBILENO'          => $this->input->post('MOBILENO'),
                'POSITION'          => $this->input->post('POSITION'),
                'EMAIL'             => $this->input->post('EMAIL'),

                'OTHERCONTACTPERSON'    => $this->input->post('OTHERCONTACTPERSON'),
                'OTHERMOBILENO'         => $this->input->post('OTHERMOBILENO'),
                'OTHERPOSITION'         => $this->input->post('OTHERPOSITION'),
                'OTHEREMAIL'            => $this->input->post('OTHEREMAIL'),
                '_refid'            	=> $this->input->post('_refid')
            );

            if( $this->input->post('ID') > 0 ){
                $FORM['ID'] = $this->input->post('ID');
                $FORM['UPDATEDBY'] = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->update('customers', $FORM, array('ID' => $FORM['ID']));
            }
            else{
                
                $FORM['CANCELLED'] = 0;
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());

                $this->db->insert('customers', $FORM);

                $FORM['ID'] = $this->db->insert_id();

            }

            $data['SUCCESS']['ID'] = $FORM['ID'];

        }

        $data['ERROR'] .= validation_errors();
        return $data;

    }

    public function Submit_Delete(){

    }


    // ============== BELOW IS DEPRECATED
    
    public function Customers_List(){

        $sql = $this->db->query("SELECT C.*, (SELECT DISTINCT NAME FROM users WHERE ID=C.SALESREPID AND CANCELLED=0) AS SALESREP, CL.ID AS CLIENTID, CL.CLIENTTYPE
            FROM customers C
            INNER JOIN client CL ON C.CLIENTID = CL.ID
            WHERE C.CANCELLED=0 AND (C.ID LIKE? or C.CUSTOMERNAME LIKE? or C.TIN LIKE? or C.REPRESENTATIVE LIKE? or C.DESIGNATION LIKE? or C.ADDRESS LIKE?) ORDER BY C.CUSTOMERNAME ASC",array(
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%'
        ))->result();

        return array('LIST'=>$sql);        
    }


    private function isEmpty($value){
        return empty($value) ? NULL : $value;
    }

    public function Submit_Customers(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('SALESREPID','SALESREPID','trim');
        $this->form_validation->set_rules('CUSTOMERNAME','CUSTOMERNAME','trim');
        $this->form_validation->set_rules('REPRESENTATIVE','REPRESENTATIVE','trim');
        $this->form_validation->set_rules('DESIGNATION','DESIGNATION','trim');
        $this->form_validation->set_rules('REPMOBILENO','REPMOBILENO','trim');
        $this->form_validation->set_rules('ADDRESS','ADDRESS','trim');
        $this->form_validation->set_rules('TIN','TIN','trim');
        $this->form_validation->set_rules('CLIENTID','CLIENTID','trim');
        $this->form_validation->set_rules('CONTACTPERSON','CONTACTPERSON','trim');
        $this->form_validation->set_rules('MOBILENO','MOBILENO','trim');
        $this->form_validation->set_rules('POSITION','POSITION','trim');
        $this->form_validation->set_rules('EMAIL','EMAIL','trim');
        $this->form_validation->set_rules('OTHERCONTACTPERSON','OTHERCONTACTPERSON','trim');
        $this->form_validation->set_rules('OTHERMOBILENO','OTHERMOBILENO','trim');
        $this->form_validation->set_rules('OTHERPOSITION','OTHERPOSITION','trim');
        $this->form_validation->set_rules('OTHEREMAIL','OTHEREMAIL','trim');
        $this->form_validation->set_rules('_refid','Reference Support ID','trim');

        if ( $this->form_validation->run() ) {
 
            $FORM = array(
                'SALESREPID'         => $this->input->post('SALESREPID'),
                'CUSTOMERNAME'       => $this->input->post('CUSTOMERNAME'),
                'TIN'                => $this->isEmpty($this->input->post('TIN')),
                'CLIENTID'           => $this->isEmpty($this->input->post('CLIENTID')),
                'REPRESENTATIVE'     => $this->isEmpty($this->input->post('REPRESENTATIVE')),
                'DESIGNATION'        => $this->isEmpty($this->input->post('DESIGNATION')),
                'REPMOBILENO'        => $this->isEmpty($this->input->post('REPMOBILENO')),  
                'ADDRESS'            => $this->isEmpty($this->input->post('ADDRESS')),
                'DATEPROPOSAL'       => $this->input->post('SETDATEPROPOSAL'),  
                'DATEPRESENTATION'   => $this->input->post('SETDATEPRESENTATION'),
                'CONTACTPERSON'      => $this->isEmpty($this->input->post('CONTACTPERSON')),
                'MOBILENO'           => $this->input->post('MOBILENO'),
                'POSITION'           => $this->isEmpty($this->input->post('POSITION')),
                'EMAIL'              => $this->isEmpty($this->input->post('EMAIL')),
                'OTHERCONTACTPERSON' => $this->isEmpty($this->input->post('OTHERCONTACTPERSON')),
                'OTHERMOBILENO'      => $this->input->post('OTHERMOBILENO'),
                'OTHERPOSITION'      => $this->isEmpty($this->input->post('OTHERPOSITION')),
                'OTHEREMAIL'         => $this->isEmpty($this->input->post('OTHEREMAIL')),
                'CANCELLED'          => (Boolean)$this->input->post('CANCELLED')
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
                $this->db->update('customers',$FORM, array( 
                    'ID' => $this->input->post('ID') 
                ));                
            }
            else{
                
                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('customers', $FORM);
                $data['ID'] = $this->db->insert_id();
            }
        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

 
    public function Submit_Customers_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('customers', array('CANCELLED'=>1), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }   

    public function Get_Form_Customers_Info(){

        $sql = $this->db->query("SELECT C.*, date(C.CREATEDDATETIME) AS CREATEDDATETIME, 
            (SELECT count(ID) FROM assessment WHERE CUSTOMERID=C.ID AND CANCELLED=0 ) AS CHECKASSESSMENT,
            (SELECT DISTINCT ASSESSMENTDATE FROM assessment WHERE CUSTOMERID=C.ID AND CANCELLED=0 ) AS ASSESSMENTDATE,
            DATEDIFF(CURDATE(), (SELECT DISTINCT ASSESSMENTDATE FROM assessment WHERE CUSTOMERID=C.ID AND CANCELLED=0 ) ) AS ASSESSMENTDAYS 
            FROM customers C WHERE C.ID=? AND C.CANCELLED=0", array(
                $_POST['ID']
            ))->row();

        return array('FORM' => $sql);
    }

    public function Customer_Invoice_List(){

        $sql = $this->db->query("SELECT DISTINCT I.ID, I.DELIVERYDATE, DATEDIFF(CURDATE(),I.DELIVERYDATE) AS AGEDAY, 
            I.CUSTOMERID, U.NAME AS SALESREP, C.CUSTOMERNAME, I.CSINO, I.STOCKOUTID, I.TOTALVATAMOUNT, I.TOTALAMOUNT, I.POSTED,
            (SELECT DISTINCT AMOUNT FROM receiptdetails WHERE INVOICEID = I.ID AND CANCELLED=0) AS AMOUNT, 
            (SELECT SUM(SUBTOTAL) FROM receiptdetails WHERE INVOICEID = I.ID AND CANCELLED=0) AS SUBTOTAL
            FROM invoicing I
            INNER JOIN invoicingdetails INV ON I.ID = INV.INVOICEID
            INNER JOIN customers C ON I.CUSTOMERID = C.ID
            INNER JOIN users U ON I.INVOICESALESREP = U.ID
            WHERE I.CANCELLED=0 AND I.CUSTOMERID=? AND
            I.DELIVERYDATE IN ( SELECT DELIVERYDATE FROM invoicing WHERE DELIVERYDATE>=? and DELIVERYDATE<=? ) ORDER BY I.ID DESC",array(
                $_POST['ID'],
                $_POST['DATE_FROM'],
                $_POST['DATE_TO']
        ))->result();
   
        return array('LIST'=>$sql);        
    }

    public function Filter_Customer_List(){

        $sql = $this->db->query("SELECT CUSTOMERNAME FROM customers WHERE CANCELLED=0")->result();

        return array('LIST' => $sql);
    }

    public function Client_Type_List(){

        $sql = $this->db->query("SELECT * FROM client WHERE CANCELLED=0")->result();

        return array('CLIENT' => $sql);
    }

    // customer assessment
    public function Submit_Assessment(){
 
        $data = array('ERROR' => '', 'SUCCESS'=> array());
 
        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim'); 
        $this->form_validation->set_rules('HOSPITALADMIN','Hospital Admin','trim');
        $this->form_validation->set_rules('MEDICALDIRECTOR','Medical Director','trim');
        $this->form_validation->set_rules('PATHOLOGIST','Pathologist','trim');
        $this->form_validation->set_rules('BEDCAP','Bed Cap','trim');
        $this->form_validation->set_rules('CATEGORY','Category','trim');
        $this->form_validation->set_rules('MEDTECH','Medtech','trim');
        $this->form_validation->set_rules('MEDTECHNO','Medtech No','trim'); 
        $this->form_validation->set_rules('MEDTECHEMAIL','Medtech Mail','trim');
        $this->form_validation->set_rules('CONTACTPERSON','Contact Person','trim');
        $this->form_validation->set_rules('CONTACTPERSONNO','Contact Person No','trim');
        $this->form_validation->set_rules('CONTACTPERSONEMAIL','Contact Person Email','trim');
        $this->form_validation->set_rules('EVALUATION','Evaluation','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('PERSONINCHARGE','Person Incharge','trim');
       
        if ( $this->form_validation->run() ){     
            
            $FORM = array(
                'CUSTOMERID'         => $this->input->post('CUSTOMERID'),
                'HOSPITALADMIN'      => $this->input->post('HOSPITALADMIN'),
                'MEDICALDIRECTOR'    => $this->input->post('MEDICALDIRECTOR'),
                'PATHOLOGIST'        => $this->input->post('PATHOLOGIST'),
                'BEDCAP'             => $this->input->post('BEDCAP'),
                'CATEGORY'           => $this->input->post('CATEGORY'),
                'MEDTECH'            => $this->input->post('MEDTECH'),
                'MEDTECHNO'          => $this->input->post('MEDTECHNO'), 
                'MEDTECHEMAIL'       => $this->input->post('MEDTECHEMAIL'), 
                'CONTACTPERSON'      => $this->input->post('CONTACTPERSON'),
                'CONTACTPERSONNO'    => $this->input->post('CONTACTPERSONNO'),
                'CONTACTPERSONEMAIL' => $this->input->post('CONTACTPERSONEMAIL'),
                'EVALUATION'         => $this->input->post('EVALUATION'),
                'REMARKS'            => $this->input->post('REMARKS'),
                'PERSONINCHARGE'     => $this->input->post('PERSONINCHARGE'),
                'CANCELLED'          => 0
            );
            
            // check if current customer has already assessment
            $assessment = $this->db->query("SELECT A.ID, A.HOSPITALADMIN FROM assessment A 
                WHERE A.CUSTOMERID=? AND A.CANCELLED=0", array(
                $this->input->post('CUSTOMERID')
            ))->result();

            if(count($assessment) > 0){

                // execute update
                $FORM['ASSESSMENTDATE']  = date('Y-m-d');
                $FORM['UPDATEDBY']       = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('assessment',$FORM, array(
                    'ID' => $assessment[0]->ID
                ));
            }
            else{

                // execute new
                $FORM['ASSESSMENTDATE']  = date('Y-m-d');
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('assessment', $FORM);
                $data['ID'] = $this->db->insert_id();
            } 

            // hematology
            // $_POST['ID']
            if(json_decode($this->input->post('HEMATOLOGY')) != null){

                foreach( json_decode($this->input->post('HEMATOLOGY') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // new
                        $this->db->insert('asshematology', array(
                            'ASSESSMENTID' => ( isset($data['ID']) ? $data['ID'] : $assessment[0]->ID ),
                            'CUSTOMERID'   => $this->input->post('CUSTOMERID'),
                            'HEMAMACHINE'  => $value->HEMAMACHINE,
                            'HEMASTATUS'   => $value->HEMASTATUS,
                            'HEMACENSUS'   => $value->HEMACENSUS,
                            'CREATEDBY'       => $this->session->ID,
                            'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                            'CANCELLED'       => 0
                        ));
                    }
                    else{

                        // update
                        $this->db->update('asshematology', array(
                            'ASSESSMENTID' => $assessment[0]->ID,
                            'CUSTOMERID'   => $this->input->post('CUSTOMERID'),
                            'HEMAMACHINE'  => $value->HEMAMACHINE,
                            'HEMASTATUS'   => $value->HEMASTATUS,
                            'HEMACENSUS'   => $value->HEMACENSUS,
                            'UPDATEDBY'    => $this->session->ID,
                            'UPDATEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            // chemistry
            if(json_decode($this->input->post('CHEMISTRY')) != null){

                foreach( json_decode($this->input->post('CHEMISTRY') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // new
                        $this->db->insert('asschemistry', array(
                            'ASSESSMENTID' => ( isset($data['ID']) ? $data['ID'] : $assessment[0]->ID ),
                            'CUSTOMERID'   => $this->input->post('CUSTOMERID'),
                            'CHEMMACHINE'  => $value->CHEMMACHINE,
                            'CHEMSTATUS'   => $value->CHEMSTATUS,
                            'CHEMCENSUS'   => $value->CHEMCENSUS,
                            'CREATEDBY'       => $this->session->ID,
                            'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                            'CANCELLED'       => 0
                        ));
                    }
                    else{

                        // update
                        $this->db->update('asschemistry', array(
                            'ASSESSMENTID' => $assessment[0]->ID,
                            'CUSTOMERID'   => $this->input->post('CUSTOMERID'),
                            'CHEMMACHINE'  => $value->CHEMMACHINE,
                            'CHEMSTATUS'   => $value->CHEMSTATUS,
                            'CHEMCENSUS'   => $value->CHEMCENSUS,
                            'UPDATEDBY'    => $this->session->ID,
                            'UPDATEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            // elytes
            if(json_decode($this->input->post('ELYTES')) != null){

                foreach( json_decode($this->input->post('ELYTES') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // new
                        $this->db->insert('asselytes', array(
                            'ASSESSMENTID'    => ( isset($data['ID']) ? $data['ID'] : $assessment[0]->ID ),
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'ELYTESMACHINE'   => $value->ELYTESMACHINE,
                            'ELYTESSTATUS'    => $value->ELYTESSTATUS,
                            'ELYTESCENSUS'    => $value->ELYTESCENSUS,
                            'CREATEDBY'       => $this->session->ID,
                            'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                            'CANCELLED'       => 0
                        ));
                    }
                    else{

                        // update
                        $this->db->update('asselytes', array(
                            'ASSESSMENTID'    => $assessment[0]->ID,
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'ELYTESMACHINE'   => $value->ELYTESMACHINE,
                            'ELYTESSTATUS'    => $value->ELYTESSTATUS,
                            'ELYTESCENSUS'    => $value->ELYTESCENSUS,
                            'UPDATEDBY'       => $this->session->ID,
                            'UPDATEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            // coagulation
            if(json_decode($this->input->post('COAG')) != null){

                foreach( json_decode($this->input->post('COAG') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // new
                        $this->db->insert('asscoag', array(
                            'ASSESSMENTID'    => ( isset($data['ID']) ? $data['ID'] : $assessment[0]->ID ),
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'COAGMACHINE'     => $value->COAGMACHINE,
                            'COAGSTATUS'      => $value->COAGSTATUS,
                            'COAGCENSUS'      => $value->COAGCENSUS,
                            'CREATEDBY'       => $this->session->ID,
                            'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                            'CANCELLED'       => 0
                        ));
                    }
                    else{

                        // update
                        $this->db->update('asscoag', array(
                            'ASSESSMENTID'    => $assessment[0]->ID,
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'COAGMACHINE'     => $value->COAGMACHINE,
                            'COAGSTATUS'      => $value->COAGSTATUS,
                            'COAGCENSUS'      => $value->COAGCENSUS,
                            'UPDATEDBY'       => $this->session->ID,
                            'UPDATEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            // blood gas
            if(json_decode($this->input->post('BG')) != null){

                foreach( json_decode($this->input->post('BG') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // new
                        $this->db->insert('assbg', array(
                            'ASSESSMENTID'    => ( isset($data['ID']) ? $data['ID'] : $assessment[0]->ID ),
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'BGMACHINE'       => $value->BGMACHINE,
                            'BGSTATUS'        => $value->BGSTATUS,
                            'BGCENSUS'        => $value->BGCENSUS,
                            'CREATEDBY'       => $this->session->ID,
                            'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                            'CANCELLED'       => 0
                        ));
                    }
                    else{

                        // update
                        $this->db->update('assbg', array(
                            'ASSESSMENTID'    => $assessment[0]->ID,
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'BGMACHINE'       => $value->BGMACHINE,
                            'BGSTATUS'        => $value->BGSTATUS,
                            'BGCENSUS'        => $value->BGCENSUS,
                            'UPDATEDBY'       => $this->session->ID,
                            'UPDATEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            // hba
            if(json_decode($this->input->post('HBA')) != null){

                foreach( json_decode($this->input->post('HBA') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // new
                        $this->db->insert('asshba', array(
                            'ASSESSMENTID'    => ( isset($data['ID']) ? $data['ID'] : $assessment[0]->ID ),
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'HBAMACHINE'      => $value->HBAMACHINE,
                            'HBASTATUS'       => $value->HBASTATUS,
                            'HBACENSUS'       => $value->HBACENSUS,
                            'CREATEDBY'       => $this->session->ID,
                            'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                            'CANCELLED'       => 0
                        ));
                    }
                    else{

                        // update
                        $this->db->update('asshba', array(
                            'ASSESSMENTID'    => $assessment[0]->ID,
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'HBAMACHINE'      => $value->HBAMACHINE,
                            'HBASTATUS'       => $value->HBASTATUS,
                            'HBACENSUS'       => $value->HBACENSUS,
                            'UPDATEDBY'       => $this->session->ID,
                            'UPDATEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            // others
            if(json_decode($this->input->post('OTHERS')) != null){

                foreach( json_decode($this->input->post('OTHERS') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // new
                        $this->db->insert('assothers', array(
                            'ASSESSMENTID'    => ( isset($data['ID']) ? $data['ID'] : $assessment[0]->ID ),
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'OTHERSMACHINE'   => $value->OTHERSMACHINE,
                            'OTHERSSTATUS'    => $value->OTHERSSTATUS,
                            'OTHERSCENSUS'    => $value->OTHERSCENSUS,
                            'CREATEDBY'       => $this->session->ID,
                            'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                            'CANCELLED'       => 0
                        ));
                    }
                    else{

                        // update
                        $this->db->update('assothers', array(
                            'ASSESSMENTID'    => $assessment[0]->ID,
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'OTHERSMACHINE'   => $value->OTHERSMACHINE,
                            'OTHERSSTATUS'    => $value->OTHERSSTATUS,
                            'OTHERSCENSUS'    => $value->OTHERSCENSUS,
                            'UPDATEDBY'       => $this->session->ID,
                            'UPDATEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            // his
            if(json_decode($this->input->post('HIS')) != null){

                foreach( json_decode($this->input->post('HIS') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // new
                        $this->db->insert('asshis', array(
                            'ASSESSMENTID'    => ( isset($data['ID']) ? $data['ID'] : $assessment[0]->ID ),
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'HISNAME'         => $value->HISNAME,
                            'HISPROVIDER'     => $value->HISPROVIDER,
                            'HISCOST'         => $value->HISCOST,
                            'CREATEDBY'       => $this->session->ID,
                            'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                            'CANCELLED'       => 0
                        ));
                    }
                    else{

                        // update
                        $this->db->update('asshis', array(
                            'ASSESSMENTID'    => $assessment[0]->ID,
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'HISNAME'         => $value->HISNAME,
                            'HISPROVIDER'     => $value->HISPROVIDER,
                            'HISCOST'         => $value->HISCOST,
                            'UPDATEDBY'       => $this->session->ID,
                            'UPDATEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            // lis
            if(json_decode($this->input->post('LIS')) != null){

                foreach( json_decode($this->input->post('LIS') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // new
                        $this->db->insert('asslis', array(
                            'ASSESSMENTID'    => ( isset($data['ID']) ? $data['ID'] : $assessment[0]->ID ),
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'LISNAME'         => $value->LISNAME,
                            'LISPROVIDER'     => $value->LISPROVIDER,
                            'LISCOST'         => $value->LISCOST,
                            'CREATEDBY'       => $this->session->ID,
                            'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                            'CANCELLED'       => 0
                        ));
                    }
                    else{

                        // update
                        $this->db->update('asslis', array(
                            'ASSESSMENTID'    => $assessment[0]->ID,
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'LISNAME'         => $value->LISNAME,
                            'LISPROVIDER'     => $value->LISPROVIDER,
                            'LISCOST'         => $value->LISCOST,
                            'UPDATEDBY'       => $this->session->ID,
                            'UPDATEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            // eclaims
            if(json_decode($this->input->post('ECLAIMS')) != null){

                foreach( json_decode($this->input->post('ECLAIMS') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // new
                        $this->db->insert('asseclaims', array(
                            'ASSESSMENTID'    => ( isset($data['ID']) ? $data['ID'] : $assessment[0]->ID ),
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'ECLAIMSNAME'     => $value->ECLAIMSNAME,
                            'ECLAIMSPROVIDER' => $value->ECLAIMSPROVIDER,
                            'ECLAIMSCOST'     => $value->ECLAIMSCOST,
                            'CREATEDBY'       => $this->session->ID,
                            'CREATEDDATETIME' => date('Y-m-d H:i:s', time()),
                            'CANCELLED'       => 0
                        ));
                    }
                    else{

                        // update
                        $this->db->update('asseclaims', array(
                            'ASSESSMENTID'    => $assessment[0]->ID,
                            'CUSTOMERID'      => $this->input->post('CUSTOMERID'),
                            'ECLAIMSNAME'     => $value->ECLAIMSNAME,
                            'ECLAIMSPROVIDER' => $value->ECLAIMSPROVIDER,
                            'ECLAIMSCOST'     => $value->ECLAIMSCOST,
                            'UPDATEDBY'       => $this->session->ID,
                            'UPDATEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            }

            // cancelled hematology
            if(json_decode($this->input->post('REMOVEHEMATOLOGY')) != null) {
                foreach ( json_decode($this->input->post('REMOVEHEMATOLOGY')) as $value){
                    $this->db->update('asshematology', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }

            // cancelled chemistry
            if(json_decode($this->input->post('REMOVECHEMISTRY')) != null) {
                foreach ( json_decode($this->input->post('REMOVECHEMISTRY')) as $value){
                    $this->db->update('asschemistry', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }

            // cancelled elytes
            if(json_decode($this->input->post('REMOVEELYTES')) != null) {
                foreach ( json_decode($this->input->post('REMOVEELYTES')) as $value){
                    $this->db->update('asselytes', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }

            // cancelled coag
            if(json_decode($this->input->post('REMOVECOAG')) != null) {
                foreach ( json_decode($this->input->post('REMOVECOAG')) as $value){
                    $this->db->update('asscoag', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }

            // cancelled bg
            if(json_decode($this->input->post('REMOVEBG')) != null) {
                foreach ( json_decode($this->input->post('REMOVEBG')) as $value){
                    $this->db->update('assbg', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }
   
            // cancelled hba
            if(json_decode($this->input->post('REMOVEHBA')) != null) {
                foreach ( json_decode($this->input->post('REMOVEHBA')) as $value){
                    $this->db->update('asshba', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }

            // cancelled others
            if(json_decode($this->input->post('REMOVEOTHERS')) != null) {
                foreach ( json_decode($this->input->post('REMOVEOTHERS')) as $value){
                    $this->db->update('assothers', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }

            // cancelled his
            if(json_decode($this->input->post('REMOVEHIS')) != null) {
                foreach ( json_decode($this->input->post('REMOVEHIS')) as $value){
                    $this->db->update('asshis', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }

            // cancelled lis
            if(json_decode($this->input->post('REMOVELIS')) != null) {
                foreach ( json_decode($this->input->post('REMOVELIS')) as $value){
                    $this->db->update('asslis', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }

            // cancelled eclaims
            if(json_decode($this->input->post('REMOVEECLAIMS')) != null) {
                foreach ( json_decode($this->input->post('REMOVEECLAIMS')) as $value){
                    $this->db->update('asseclaims', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ), array('ID' => $value->ID ));
                }
            }

        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

    public function Get_Assessment(){

        $sql = $this->db->query("SELECT A.* FROM assessment A
            WHERE A.CUSTOMERID=? AND A.CANCELLED=0", array(
                $_POST['CUSTOMERID']
            ))->row();

        $sql->HEMATOLOGY = $this->db->query("SELECT H.* FROM asshematology H
            WHERE H.CUSTOMERID=? AND H.CANCELLED=0",array(
                $_POST['CUSTOMERID']
            ))->result();

        $sql->CHEMISTRY = $this->db->query("SELECT C.* FROM asschemistry C
            WHERE C.CUSTOMERID=? AND C.CANCELLED=0",array(
                $_POST['CUSTOMERID']
            ))->result();

        $sql->ELYTES = $this->db->query("SELECT E.* FROM asselytes E
            WHERE E.CUSTOMERID=? AND E.CANCELLED=0",array(
                $_POST['CUSTOMERID']
            ))->result();

        $sql->COAG = $this->db->query("SELECT C.* FROM asscoag C
            WHERE C.CUSTOMERID=? AND C.CANCELLED=0",array(
                $_POST['CUSTOMERID']
            ))->result();

        $sql->BG = $this->db->query("SELECT B.* FROM assbg B
            WHERE B.CUSTOMERID=? AND B.CANCELLED=0",array(
                $_POST['CUSTOMERID']
            ))->result();

        $sql->HBA = $this->db->query("SELECT H.* FROM asshba H
            WHERE H.CUSTOMERID=? AND H.CANCELLED=0",array(
                $_POST['CUSTOMERID']
            ))->result();

        $sql->OTHERS = $this->db->query("SELECT O.* FROM assothers O
            WHERE O.CUSTOMERID=? AND O.CANCELLED=0",array(
                $_POST['CUSTOMERID']
            ))->result();

        $sql->HIS = $this->db->query("SELECT H.* FROM asshis H
            WHERE H.CUSTOMERID=? AND H.CANCELLED=0",array(
                $_POST['CUSTOMERID']
            ))->result();

        $sql->LIS = $this->db->query("SELECT L.* FROM asslis L
            WHERE L.CUSTOMERID=? AND L.CANCELLED=0",array(
                $_POST['CUSTOMERID']
            ))->result();

        $sql->ECLAIMS = $this->db->query("SELECT E.* FROM asseclaims E
            WHERE E.CUSTOMERID=? AND E.CANCELLED=0",array(
                $_POST['CUSTOMERID']
            ))->result();

        return array('FORM' => $sql);
    }

}
