<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_invoicing extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    public function Search(){

        $arrayData = array(
            date('Y-m-d',strtotime($_POST['dateFrom'])),  
            date('Y-m-d',strtotime($_POST['dateTo'])),
            $_POST['name'],  
            '%'.$_POST['name'].'%',  
            '%'.$_POST['name'].'%',  
            '%'.$_POST['name'].'%'
        );

        if( $this->session->isSales ){
            $arrayData[] = $this->session->ID;
            $salesRep = " AND I.SALESREPID=? ";
        }
        else{ $salesRep = ""; }
        
        if( $_POST['status'] == 'ALL' ){ $status = ""; }
        else { 
            $arrayData[] = $_POST['status'] == 'PAID' ? 1 : 0;
            $status = " AND I.ISPAID=? "; 
        }


        $sql = $this->db->query("SELECT I.ID, I.CSINO, I.DELIVERYDATE, I.TOTALVATAMOUNT, I.TOTALNETOFVAT, I.TOTALAMOUNT, I.ISPAID, I.ISPARTIAL, I.POSTED, I.POSTEDDATETIME, I.UPLOAD,
                C.CUSTOMERNAME,
                U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION,
                (SELECT SUM(RD.NETAMOUNT) 
                    FROM receipt R
                    LEFT JOIN receiptdetails RD ON RD.RECEIPTID = R.ID
                    WHERE R.POSTED=1 AND RD.INVOICEID=I.ID AND RD.CANCELLED=0  LIMIT 1) AS PAIDAMOUNT
                    
            FROM invoicing I
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            INNER JOIN users U ON U.ID = I.SALESREPID 
            WHERE  I.DELIVERYDATE BETWEEN ? AND ? 
            AND (I.ID=? OR I.CSINO LIKE ? OR C.CUSTOMERNAME LIKE ? OR U.NAME LIKE ?) 
            AND I.CANCELLED=0
            $salesRep
            $status
            ORDER BY I.DELIVERYDATE DESC, I.ID DESC ", $arrayData)->result();

        return $sql;
    }

    public function List(){

    }


    public function List_Customer_SO(){

        $sql = $this->db->query("SELECT O.PONO, O.PODATE, O.POSTEDDATETIME,
                D.ID, D.HEADERID, D.ITEMID, D.UNITID, D.QUANTITY, D.PRICE, D.VAT,
                I.ITEM_NAME,
                U.UNIT, U.CODE,
                (select SUM(ID.QUANTITY) FROM invoicingdetails ID WHERE ID.SOID=O.ID AND ID.ITEMID=D.ITEMID AND ID.UNITID=D.UNITID AND ID.CANCELLED=0 LIMIT 1) AS INVOICE_QTY

            FROM orders O 
            INNER JOIN orderdetails D ON D.HEADERID = O.ID
            INNER JOIN items I ON I.ID = D.ITEMID
            INNER JOIN unit U ON U.ID = D.UNITID 
            WHERE O.CUSTOMERID=? AND O.POSTED=1 AND D.CANCELLED=0
            ORDER BY  O.ID DESC 
            LIMIT ? OFFSET ?", array(
                $_POST['CUSTOMERID'],
                $_POST['LIMIT'],
                $_POST['ROW']
            ))->result();

        return $sql;
    }


    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM invoicing WHERE ID=? AND CANCELLED=0", array($ID))->row();

        if( $sql ){

            $sql->DETAILS = $this->db->query("SELECT D.ID, D.INVOICEID, D.SOID, D.STOCKOUTID, D.PONO, D.ITEMID, D.UNITID, D.QUANTITY, D.STOCKOUTQUANTITY, D.PRICE, D.VAT, D.NETOFVAT, D.VATAMOUNT, D.AMOUNT ,
                    I.ITEM_NAME,
                    U.UNIT, U.CODE,
                    (select SUM(ID.QUANTITY) FROM invoicingdetails ID WHERE ID.ID!= D.ID AND ID.SOID=D.SOID AND ID.ITEMID=D.ITEMID AND ID.UNITID=D.UNITID AND ID.CANCELLED=0 LIMIT 1) AS INVOICEQUANTITY

                FROM invoicingdetails D 
                LEFT JOIN items I ON I.ID = D.ITEMID
                LEFT JOIN unit U ON U.ID = D.UNITID
                WHERE D.INVOICEID=? AND D.CANCELLED=0",array($sql->ID))->result();

            $sql->REMOVE_DETAILS = array();
        }
        
        return $sql;
    }


    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim|required');
        $this->form_validation->set_rules('SALESREPID','Invoice Sales Rep','trim|required');
        $this->form_validation->set_rules('SOURCETYPE','Source Type','trim|required');
        $this->form_validation->set_rules('CSINO','CSI No','trim|required');
        $this->form_validation->set_rules('DELIVERYDATE','Delivery Date','trim|required');
        $this->form_validation->set_rules('TERMS','Terms','trim|required');
        $this->form_validation->set_rules('TOTALVATAMOUNT','Total VAT Amount','trim');
        $this->form_validation->set_rules('TOTALNETOFVAT','Total Net of Vat','trim');
        $this->form_validation->set_rules('TOTALAMOUNT','Total Amount','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
        $this->form_validation->set_rules('POSTEDBY','Posted By','trim');
        $this->form_validation->set_rules('POSTEDDATETIME','Posted','trim');
        $this->form_validation->set_rules('DETAILS[]','DETAILS','trim');
        $this->form_validation->set_rules('REMOVE_DETAILS[]','REMOVED DETAILS','trim');


        if ( $this->form_validation->run() ) {   

            $FORM = array(
                'CUSTOMERID'        => $this->input->post('CUSTOMERID'),
                'SALESREPID'        => $this->input->post('SALESREPID'),
                'SOURCETYPE'        => $this->input->post('SOURCETYPE'),
                'CSINO'             => $this->input->post('CSINO'),
                'DELIVERYDATE'      =>  date('Y-m-d H:i:s',strtotime($this->input->post('DELIVERYDATE'))),
                'TERMS'             => $this->input->post('TERMS'),
                'TOTALVATAMOUNT'    => $this->input->post('TOTALVATAMOUNT'),
                'TOTALNETOFVAT'     => $this->input->post('TOTALNETOFVAT'),
                'TOTALAMOUNT'       => $this->input->post('TOTALAMOUNT'),
                'REMARKS'           => $this->input->post('REMARKS'),
                'POSTED'            => (Boolean)$this->input->post('POSTED'),
                'POSTEDBY'          => $this->input->post('POSTEDBY'),
                'POSTEDDATETIME'    => (Boolean)$this->input->post('POSTED') ? date('Y-m-d H:i:s',strtotime($this->input->post('POSTEDDATETIME'))) : NULL,
            );


            $sql = $this->db->query("SELECT ID, CSINO FROM invoicing WHERE ID!=? AND CUSTOMERID=? AND CSINO=? AND CANCELLED=0",array(
                $this->input->post('ID'),
                $this->input->post('CUSTOMERID'),
                $this->input->post('CSINO')
            ))->row();

            if( $sql ){
                $data['ERROR'] = 'Sales Invoice No.'.$sql->CSINO.' is already used by Invoice ID: '.$sql->ID;
            }
            else{

                if( $this->input->post('ID') > 0 ){
                    $FORM['ID'] = $this->input->post('ID');
                    $this->db->update('invoicing', $FORM, array('ID' => $FORM['ID']));
                }
                else{
                    
                    $FORM['ISPAID'] = 0;
                    $FORM['ISPARTIAL'] = 0;
                    $FORM['CANCELLED'] = 0;
                    $FORM['CREATEDBY'] = $this->session->ID;
                    $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());
    
                    $this->db->insert('invoicing', $FORM);
    
                    $FORM['ID'] = $this->db->insert_id();
                }
    
                foreach ($this->input->post('REMOVE_DETAILS[]') as $key => $value) {
                    $this->db->update('invoicingdetails', array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ),array('ID' => $value['ID'], 'CANCELLED' => 0));
                }
    
                foreach ($this->input->post('DETAILS[]') as $key => $value) {
    
                    $DETAIL = array(
                        'INVOICEID'     => $FORM['ID'],
    
                        'SOID'          => $value['SOID'],
                        'STOCKOUTID'    => $value['STOCKOUTID'],
                        'PONO'          => $value['PONO'],
                        'ITEMID'        => $value['ITEMID'],
                        'UNITID'        => $value['UNITID'],
                        'STOCKOUTQUANTITY'  => $value['STOCKOUTQUANTITY'],
                        'INVOICEQUANTITY'   => $value['INVOICEQUANTITY'],
                        'QUANTITY'      => $value['QUANTITY'],
                        'PRICE'         => $value['PRICE'],
                        'VAT'           => (Boolean)$value['VAT'],
                        'NETOFVAT'      => $value['NETOFVAT'],
                        'VATAMOUNT'     => $value['VATAMOUNT'],
                        'AMOUNT'        => $value['AMOUNT'],
                        'CANCELLED'     => (Boolean)$value['CANCELLED'] ? 1 : 0,
                    );
                    
                    if( $value['ID'] > 0){
                        $this->db->update('invoicingdetails', $DETAIL, array('ID' => $value['ID']));
                    }
                    else{
                        $this->db->insert('invoicingdetails', $DETAIL);
                    }
                }
    
                $data['SUCCESS']['ID'] = $FORM['ID'];
            }
            

        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }


    public function Upload_File($INVOICEID){

        $response = '';

        $webPath = 'uploads/invoice';
        if ( !is_dir($webPath) ) {

            $mkdirErrorArray = array();

            if(! @mkdir($webPath, 0777, $recursive = true)){
                $mkdirErrorArray = error_get_last();
                var_dump($mkdirErrorArray);
            }
        }

        $webPath = $webPath.'/'.$INVOICEID;
        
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

            $this->db->update('invoicing', array('UPLOAD' => $webPath), array('ID'=> $INVOICEID));
            
            clearstatcache();

            $response = array('UPLOAD' => $webPath);          
        }

        return $response;
    }

    public function Submit_Delete(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {   

            $sql = $this->db->query("SELECT ID, POSTED FROM invoicing WHERE ID=? AND CANCELLED=0", array($this->input->post('ID')))->row();

            if( $sql ){
                if( $sql->POSTED  == 1){
                    $data['ERROR'] = 'Sorry, transaction is already posted.';
                }
                else{

                    $this->db->update('invoicingdetails',array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ), array('INVOICEID'=> $this->input->post('ID'), 'CANCELLED' => 0));

                    $this->db->update('invoicing',array(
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




    
    // ============== BELOW IS DEPRECATED ======================================= //

    // firebase send push notification
    public function Send_Push_Notification_New($CUSTOMERID,$SINO,$NEWID){ 

        // get the user token list from all devices logged in based on U.MSGINVOICING=1 
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGINVOICING=1 AND UT.CANCELLED=0')->result(); 

        foreach ($check_token as $key => $value){

            $customer_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                $CUSTOMERID
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new Invoice from ' . $customer_name[0]->CUSTOMERNAME . ' with SI NO ' . $SINO . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/invoicing/" . $NEWID
                )
            );

            $headers = array(
                'Authorization: key=AAAAYSL42JY:APA91bHdSkSa_ITCj9yyTvvKkgUGkWDYQCqK7EvuWHnybr1rMHlIxMTKO3U9ZjVXAmtyz_Kj2VF3iEv1O7Kmct7S1RXNIKq-6Qmzo7yxc_vU1smYfsAukfDW3p7Hr029iT7XiD52i5_g',
                'Content-Type:application/json'
            );

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

            $result = curl_exec($ch);
            if ($result === FALSE) {
            die('Problem occurred: ' . curl_error($ch));
            }

            curl_close($ch);
        }
    }

    // firebase send push notification
    public function Send_Push_Notification_Update($CUSTOMERID,$SINO,$UPDATEID){ 

        // get the user token list from all devices logged in based on U.MSGINVOICING=1 
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGINVOICING=1 AND UT.CANCELLED=0')->result(); 

        foreach($check_token as $key => $value){

            $customer_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                $CUSTOMERID
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new Invoice from ' . $customer_name[0]->CUSTOMERNAME .
                                        ' with SI NO ' . $SINO . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/invoicing/" . $UPDATEID
                )
            );

            $headers = array(
                'Authorization: key=AAAAYSL42JY:APA91bHdSkSa_ITCj9yyTvvKkgUGkWDYQCqK7EvuWHnybr1rMHlIxMTKO3U9ZjVXAmtyz_Kj2VF3iEv1O7Kmct7S1RXNIKq-6Qmzo7yxc_vU1smYfsAukfDW3p7Hr029iT7XiD52i5_g',
                'Content-Type:application/json'
            );

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

            $result = curl_exec($ch);
            if ($result === FALSE) {
            die('Problem occurred: ' . curl_error($ch));
            }

            curl_close($ch);
        }
    }


    // invoice saving
    public function Submit_Invoicing(){  
            
        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim');
        $this->form_validation->set_rules('SALESREPID','Invoice Sales Rep','trim');
        $this->form_validation->set_rules('CSINO','CSI No','trim');
        $this->form_validation->set_rules('DELIVERYDATE','Delivery Date','trim');
        $this->form_validation->set_rules('TOTALVATAMOUNT','Total VAT Amount','trim');
        $this->form_validation->set_rules('TOTALAMOUNT','Total Amount','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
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
                'SALESREPID' => $this->input->post('SALESREPID'),
                'STOCKOUTID'      => '['.$this->input->post('STOCKOUTID').']',
                'ORDERID'         => '['.$this->input->post('ORDERID').']',
                'CSINO'           => $this->input->post('CSINO'),
                'DELIVERYDATE'    => $this->input->post('DELIVERYDATE'),
                'TOTALVATAMOUNT'  => $this->input->post('TOTALVATAMOUNT'),
                'TOTALAMOUNT'     => $this->input->post('TOTALAMOUNT'),
                'REMARKS'         => $this->input->post('REMARKS'),
                'POSTED'          => (Boolean)$this->input->post('POSTED'),
                'CANCELLED'       => (Boolean)$this->input->post('CANCELLED')
            );
 
            // identify if there is image in upload file
            if($uploadData) {
                $FORM['UPLOAD'] = 'uploads/' . $file_name .'.'. $extension;
            } 

            // for posted
            if($this->input->post('POSTED') == "true"){ 

                $FORM['POSTED'] = 1;
                $FORM['POSTEDBY'] = $this->session->ID;
                $FORM['POSTEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{

                $FORM['POSTED'] = 0;
            }

            // for cancelled
            if($this->input->post('CANCELLED') == "true"){ 

                $FORM['CANCELLED'] = 1;
                $FORM['CANCELLEDBY'] = $this->session->ID;
                $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{

                $FORM['CANCELLED'] = 0;
            }

            // execute update or create
            if( isset($_POST['ID']) ){

                // execute update
                $FORM['UPDATEDBY']       = $this->session->ID; 
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('invoicing',$FORM, array( 
                    'ID' => $this->input->post('ID')
                ));

                if($this->input->post('POSTED') == "true"){
                    $this->Send_Push_Notification_Update(
                        $this->input->post('CUSTOMERID'),
                        $this->input->post('CSINO'),
                        $this->input->post('ID')
                    );
                } 
            }
            else{
 
                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('invoicing', $FORM);
                $data['ID'] = $this->db->insert_id();

                if($this->input->post('POSTED') == "true"){
                    $this->Send_Push_Notification_New(
                        $this->input->post('CUSTOMERID'),
                        $this->input->post('CSINO'),
                        $data['ID']
                    );
                }
            } 

            // for orderdetail
            foreach ( json_decode($this->input->post('DETAILS') ) as $value) {
 
                // if ( isset($_POST['ID']) ){
                if($value->ID > 0){

                    if ( intval($value['ID']) == 0 ) {
                
                    // for new save and additional orders
                    $this->db->update('invoicingdetails', array(
                        'INVOICEID'        => $_POST['ID'],
                        'STOCKOUTID'       => $value->STOCKNO,
                        'PONO'             => $value->PONO,
                        'ORDERID'          => $value->ORDERID,
                        'ORDEREDBY'        => $this->input->post('SALESREPID'),
                        'ITEMID'           => $value->ITEMID,
                        'QUANTITY'         => $value->QUANTITY,
                        'STOCKOUTQUANTITY' => $value->STOCKOUTQUANTITY,
                        'INVOICEQUANTITY'  => $value->INVOICEQUANTITY,
                        'PRICE'            => $value->PRICE,
                        'VAT'              => $value->VAT,
                        'VATAMOUNT'        => $value->VATAMOUNT,
                        'NETOFVAT'         => $value->NETOFVAT,
                        'AMOUNT'           => $value->AMOUNT

                   ), array('ID' => $value->ID )); 

                }
            }
                else{

                    // for new save and additional orders
                    $this->db->insert('invoicingdetails', array(
                        'INVOICEID'         => ( isset($data['ID']) ? $data['ID'] : $_POST['ID'] ),
                        'STOCKOUTID'        => $value->STOCKNO,
                        'PONO'              => $value->PONO,
                        'ORDERID'           => $value->ORDERID,
                        'ORDEREDBY'         => $this->input->post('SALESREPID'),
                        'ITEMID'            => $value->ITEMID,
                        'QUANTITY'          => $value->QUANTITY,
                        'STOCKOUTQUANTITY'  => $value->STOCKOUTQUANTITY,
                        'INVOICEQUANTITY'   => $value->INVOICEQUANTITY,
                        'PRICE'             => $value->PRICE,
                        'VAT'               => $value->VAT,
                        'VATAMOUNT'         => $value->VATAMOUNT,
                        'NETOFVAT'          => $value->NETOFVAT,
                        'AMOUNT'            => $value->AMOUNT,
                        'CANCELLED'         => 0
                    ));

                }
            }

            // cancelled the remove item
            if($this->input->post('ID') > 0){
                if(json_decode($this->input->post('REMOVEITEM')) != null) { 
                    foreach ( json_decode($this->input->post('REMOVEITEM')) as $value){
                        $this->db->update('invoicingdetails', array(
                            'CANCELLED'         => 1,
                            'CANCELLEDBY'       => $this->session->ID,
                            'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            } 
            
            $arr_orderid = array();

            foreach($this->input->post('CURRENTDETAILS[]') as $key => $currentdetails){

                $arr_orderid[] = $currentdetails['ORDERID'];
            }

            foreach($arr_orderid as $per_orderid){
                if (!in_array($per_orderid, $this->input->post('ORDERID') )){

                    $this->db->update('invoicingdetails', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ),array(
                        'STOCKOUTID' => $_POST['ID'],
                        'ORDERID'    => $per_orderid
                    ));
                }
            }

            if( (Boolean)$this->input->post('POSTED') == true ){

                if( $this->input->post('DETAILS[]') != null){

                    // for stock out details
                    foreach ($this->input->post('DETAILS[]') as $key => $value){

                        $qry = $this->db->query('SELECT DISTINCT O.ID FROM orderstatusdetails OSD
                                INNER JOIN orders O ON O.ID = OSD.HEADERID
                                INNER JOIN users U ON O.ORDEREDBY = U.ID
                                WHERE OSD.STATUSID=2 AND O.ID=?',array($value['ORDERID']))->result();

                        if(count($qry) == 0){

                            $this->db->insert('orderstatusdetails', array(
                                'HEADERID'       => $value['ORDERID'],
                                'STATUSID'       => 2,
                                'DATE'           => date('Y-m-d H:i:s', time()),
                                'STATUSBY'       => $this->session->ID,
                                'STATUSDATETIME' => date('Y-m-d H:i:s', time()),
                                'REMARKS'        => 'Acknowledge already in processed',
                                'CANCELLED'      => 0
                            ));
                         
                            // qwerty for send sms
                            $smsqry = $this->db->query('SELECT DISTINCT O.ID, C.CUSTOMERNAME, C.REPMOBILENO, O.PONO, OSD.STATUSID, U.NAME, U.MOBILENO, ID.STOCKOUTID
                            FROM orders O
                            INNER JOIN orderdetails OD ON O.ID = OD.HEADERID
                            INNER JOIN orderstatusdetails OSD ON O.ID = OSD.HEADERID
                            INNER JOIN customers C ON O.CUSTOMERID = C.ID
                            INNER JOIN users U ON O.ORDEREDBY = U.ID
                            INNER JOIN invoicingdetails ID ON O.ID = ID.ORDERID
                            WHERE OSD.STATUSID=2 AND O.ID=?',array($value['ORDERID']))->result();

                            // execute sms to sales representative only
                            $mobileno = $smsqry[0]->MOBILENO;
                            $mobileno = preg_replace('/\D/', '', $mobileno);
                            $date     = new DateTime();

                            if( strlen($mobileno) == 11){

                                $sms = array(
                                    'CLIENT'        => "Sales Management System",
                                    'TITLE'         => "New Sales Order" . "-" . $date->format("Y-m-d H:i:s.v"),
                                    'HEADERID'      => $smsqry[0]->ID,
                                    'MOBILENO'      => $mobileno, 
                                    'BODY'          => "You have received a new stock out items." .
                                                       "\n\nSTOCK OUT REFERENCE" .
                                                       "\n Customer:" . $smsqry[0]->CUSTOMERNAME . 
                                                       "\n Stock Out ID:" . $smsqry[0]->STOCKOUTID,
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

                            // users with active on stock out
                            $msg_priviledge = $this->db->query('SELECT ID, NAME, MOBILENO FROM users WHERE MSGSTOCKOUT=1 AND CANCELLED=0')->result();

                            foreach ($msg_priviledge as $key => $value){

                                // execute sms to sales 
                                $msgmobileno = $value->MOBILENO;
                                $msgmobileno = preg_replace('/\D/', '', $msgmobileno);
                                $date        = new DateTime();

                                if( strlen($msgmobileno) == 11){

                                    $sms = array(
                                        'CLIENT'        => "Sales Management System",
                                        'TITLE'         => "New Sales Order" . "-" . $date->format("Y-m-d H:i:s.v"),
                                        'HEADERID'      => $smsqry[0]->ID,
                                        'MOBILENO'      => $msgmobileno, 
                                        'BODY'          => "You have received a new stock out items." .
                                                           "\n\nSTOCK OUT REFERENCE" .
                                                           "\n Customer:" . $smsqry[0]->CUSTOMERNAME . 
                                                           "\n Stock Out ID:" . $smsqry[0]->STOCKOUTID,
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

                            // execute sms to customer 
                            $repmobileno = $smsqry[0]->REPMOBILENO;
                            $repmobileno = preg_replace('/\D/', '', $repmobileno);
                            $date        = new DateTime();

                            if( strlen($repmobileno) == 11){

                                $sms = array(
                                    'CLIENT'        => $smsqry[0]->CUSTOMERNAME,
                                    'TITLE'         => "Stock Out Acknowledge" . "-" . $date->format("Y-m-d H:i:s.v"),
                                    'HEADERID'      => $smsqry[0]->ID,
                                    'MOBILENO'      => $repmobileno, 
                                    'BODY'          => "Your items are now on it's way for delivery to your location." .
                                                       "\n\n -- system generated & no reply --",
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

                    // firebase send push notification to sales representative only
                    foreach ($this->input->post('DETAILS[]') as $key => $value){

                        $qry = $this->db->query('SELECT DISTINCT O.ID FROM orderstatusdetails OSD
                                INNER JOIN orders O ON O.ID = OSD.HEADERID
                                INNER JOIN users U ON O.ORDEREDBY = U.ID
                                WHERE OSD.STATUSID=2 AND O.ID=?',array($value['ORDERID']))->result();

                        if(count($qry) == 0){

                            $invoicing = $this->db->query('SELECT DISTINCT O.ID, C.CUSTOMERNAME, C.REPMOBILENO, O.PONO, OSD.STATUSID, U.NAME, U.MOBILENO, ID.STOCKOUTID
                            FROM orders O
                            INNER JOIN orderdetails OD ON O.ID = OD.HEADERID
                            INNER JOIN orderstatusdetails OSD ON O.ID = OSD.HEADERID
                            INNER JOIN customers C ON O.CUSTOMERID = C.ID
                            INNER JOIN users U ON O.ORDEREDBY = U.ID
                            INNER JOIN invoicingdetails ID ON O.ID = ID.ORDERID
                            WHERE OSD.STATUSID=2 AND O.ID=?',array($value['ORDERID']))->result();

                            // get the token list from all devices logged in based on current user id in session
                            $check_token = $this->db->query('SELECT O.ID, UT.TOKEN 
                            FROM orders O 
                            INNER JOIN usertoken UT ON O.ORDEREDBY = UT.USERID
                            WHERE O.ID=? AND O.CANCELLED=0',array(
                                $value['ORDERID']
                            ))->result();

                            foreach($check_token as $key => $value){

                                $url = "https://fcm.googleapis.com/fcm/send";

                                $fields  = array(
                                    "to" => $value->TOKEN,
                                    "notification" => array(
                                        "body"         => 'New Stockout, Customer: ' . $invoicing[0]->CUSTOMERNAME . ' & Stockout ID: ' . $invoicing[0]->STOCKOUTID,
                                        "title"        => 'Sales Management System',
                                        "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                                        "click_action" => "https://sales.cerebrodiagnostics.com"
                                    )
                                );

                                $headers = array(
                                    'Authorization: key=AAAAYSL42JY:APA91bHdSkSa_ITCj9yyTvvKkgUGkWDYQCqK7EvuWHnybr1rMHlIxMTKO3U9ZjVXAmtyz_Kj2VF3iEv1O7Kmct7S1RXNIKq-6Qmzo7yxc_vU1smYfsAukfDW3p7Hr029iT7XiD52i5_g',
                                    'Content-Type:application/json'
                                );

                                $ch = curl_init();
                                curl_setopt($ch, CURLOPT_URL, $url);
                                curl_setopt($ch, CURLOPT_POST, true);
                                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

                                $result = curl_exec($ch);
                                if ($result === FALSE) {
                                    die('Problem occurred: ' . curl_error($ch));
                                }

                                curl_close($ch);
                            }

                        

                        }
                    }

                }

            } 
 

        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

    public function Submit_File_Upload(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array()); 
 
        $this->load->library('form_validation');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');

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
                'REMARKS' => $this->input->post('REMARKS') 
            );

            // identify if there is image in upload file
            if ($uploadData) {
                $FORM['UPLOAD'] = 'uploads/' . $file_name .'.'. $extension;
            }

            // execute update
            if( $this->input->post('ID') > 0 ){

                $this->db->update('invoicing',$FORM, array( 
                    'ID' => $this->input->post('ID')
                )); 
            }

        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Invoicing_List(){

        $usercategories = intval($this->session->USER_CATEGORIES);
        $userid         = intval($this->session->ID);

        if($usercategories !=2 && $usercategories !=3){

            $sql = $this->db->query("SELECT DISTINCT I.ID, I.DELIVERYDATE, DATEDIFF(CURDATE(),I.DELIVERYDATE) AS AGEDAY, 
                I.CUSTOMERID, U.NAME AS SALESREP, C.CUSTOMERNAME, I.CSINO, I.STOCKOUTID, I.ORDERID I.TOTALVATAMOUNT, I.TOTALAMOUNT, I.POSTED,
                (SELECT DISTINCT AMOUNT FROM receiptdetails WHERE INVOICEID = I.ID AND CANCELLED=0) AS AMOUNT, 
                (SELECT SUM(SUBTOTAL) FROM receiptdetails WHERE INVOICEID = I.ID AND CANCELLED=0) AS SUBTOTAL
                FROM invoicing I
                INNER JOIN invoicingdetails INV ON I.ID = INV.INVOICEID
                INNER JOIN customers C ON I.CUSTOMERID = C.ID
                INNER JOIN users U ON I.SALESREPID = U.ID
                WHERE I.CANCELLED=0 AND INV.ORDEREDBY=$userid AND
                I.DELIVERYDATE IN ( SELECT DELIVERYDATE FROM invoicing WHERE DELIVERYDATE>=? and DELIVERYDATE<=? )
                AND (I.ID LIKE? or I.DELIVERYDATE LIKE? or U.NAME LIKE? or C.CUSTOMERNAME LIKE? or I.CSINO LIKE? or I.TOTALAMOUNT LIKE?) 
                ORDER BY I.ID DESC",array(
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%', 
                    '%'.$_POST['name'].'%' 
            ))->result(); 

        }
        else{

            $sql = $this->db->query("SELECT DISTINCT I.ID, I.DELIVERYDATE, DATEDIFF(CURDATE(),I.DELIVERYDATE) AS AGEDAY,
                I.CUSTOMERID, U.NAME AS SALESREP, C.CUSTOMERNAME, I.CSINO, I.STOCKOUTID, I.ORDERID, I.TOTALVATAMOUNT, I.TOTALAMOUNT, I.POSTED,
                (SELECT DISTINCT AMOUNT FROM receiptdetails WHERE INVOICEID = I.ID AND CANCELLED=0) AS AMOUNT, 
                (SELECT SUM(RD.SUBTOTAL) FROM receiptdetails RD INNER JOIN receipt R ON RD.RECEIPTID = R.ID
                WHERE RD.INVOICEID = I.ID AND R.POSTED=1 AND RD.CANCELLED=0) AS SUBTOTAL
                FROM invoicing I
                INNER JOIN customers C ON I.CUSTOMERID  = C.ID
                INNER JOIN users U ON I.SALESREPID = U.ID
                WHERE I.CANCELLED=0 AND
                I.DELIVERYDATE IN ( SELECT DELIVERYDATE FROM invoicing WHERE DELIVERYDATE>=? and DELIVERYDATE<=? )
                AND (I.ID LIKE? or I.DELIVERYDATE LIKE? or U.NAME LIKE? or C.CUSTOMERNAME LIKE? or I.CSINO LIKE? or I.TOTALAMOUNT LIKE?) 
                ORDER BY I.ID DESC",array(
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%' 
            ))->result();
        }

        return array('LIST'=>$sql);        
    }

    public function Get_Form_Invoicing_Info(){

        $sql = $this->db->query("SELECT I.ID, I.CUSTOMERID, I.SALESREPID, I.STOCKOUTID, I.ORDERID, I.DELIVERYDATE, I.CSINO, I.REMARKS, I.UPLOAD, I.POSTED, I.POSTEDDATETIME
            FROM invoicing I
            INNER JOIN customers C ON I.CUSTOMERID = C.ID
            INNER JOIN users U ON I.SALESREPID = U.ID
            WHERE I.ID=? AND I.CANCELLED=0", array($_POST['ID']))->row();

        $sql->PAIDDETAILS = $this->db->query("SELECT RD.RECEIPTID, R.RECEIPTDATE, R.ORNO, RD.PAY, RD.EWT, RD.SUBTOTAL
            FROM receiptdetails RD
            INNER JOIN receipt R ON RD.RECEIPTID = R.ID
            WHERE RD.INVOICEID=? AND R.POSTED=1 AND RD.CANCELLED=0 AND R.CANCELLED=0 ORDER BY RD.ID DESC",array($_POST['ID']))->result();  

        return array('FORM' => $sql);
    }

    public function SearchInvoice($CUSTOMERID, $SALESREPID, $STOCKOUTID){

        // display new invoice
        $sql = $this->db->query("SELECT DISTINCT S.ID as STOCKNO, SD.STOCKOUTID, SD.CUSTOMERID, SD.PONO, SD.ORDEREDBY, U.NAME, SD.ITEMID, I.ITEM_NAME, SD.QUANTITY, SD.STOCKOUTQUANTITY,
        (select SUM(INVOICEQUANTITY) FROM invoicingdetails 
        where STOCKOUTID = S.ID AND ITEMID = SD.ITEMID AND CANCELLED=0) as DELIVEREDQUANTITY,
        SD.PRICE, SD.VAT,
        (select DISTINCT VATVALUE FROM price where CUSTOMERID = SD.CUSTOMERID AND ITEMID = SD.ITEMID AND CANCELLED=0 ) as VATVALUE, 
        P.PRICETYPEID, PT.TYPE
        (select DISTINCT VATVALUE FROM price where CUSTOMERID = SD.CUSTOMERID AND ITEMID = SD.ITEMID AND CANCELLED=0 ) as VATVALUE, 
        P.PRICETYPEID, PT.TYPE
        FROM stockout S
        INNER JOIN stockoutdetails SD ON S.ID = SD.STOCKOUTID
        INNER JOIN items I ON SD.ITEMID = I.ID
        INNER JOIN users U ON SD.ORDEREDBY = U.ID
        LEFT  JOIN price P ON P.CUSTOMERID = SD.CUSTOMERID AND P.ITEMID = SD.ITEMID AND P.CANCELLED = 0
        LEFT  JOIN pricetype PT ON PT.ID = P.PRICETYPEID
        WHERE SD.CUSTOMERID=? AND SD.ORDEREDBY=? AND SD.STOCKOUTID=? AND S.CANCELLED=0 AND SD.CANCELLED=0 ORDER BY S.ID DESC",array(
            $CUSTOMERID,
            $SALESREPID
        ))->result(); 

        return $sql;
    }
    // new
    public function Change_Order_Items(){

        if($_POST['FORM']['ID'] == 0){

            $data['LIST'] = array();

            foreach( $_POST['STOCKOUTID'] as $stockoutno ){

                $sql = $this->db->query("SELECT DISTINCT S.ID as STOCKNO, SD.STOCKOUTID, SD.CUSTOMERID, SD.PONO, SD.ORDEREDBY, U.NAME, SD.ITEMID, I.ITEM_NAME, SD.QUANTITY, SD.STOCKOUTQUANTITY,
                    (select SUM(INVOICEQUANTITY) FROM invoicingdetails where STOCKOUTID = S.ID AND ITEMID = SD.ITEMID AND CANCELLED=0) as DELIVEREDQUANTITY, SD.PRICE, SD.VAT,
                    (select DISTINCT VATVALUE FROM price where CUSTOMERID = SD.CUSTOMERID AND ITEMID = SD.ITEMID AND CANCELLED=0) as VATVALUE,
                    P.PRICETYPEID, PT.TYPE,
                FROM stockout S
                INNER JOIN stockoutdetails SD ON S.ID = SD.STOCKOUTID
                INNER JOIN items I ON SD.ITEMID = I.ID
                INNER JOIN users U ON SD.ORDEREDBY = U.ID
                LEFT  JOIN price P ON P.CUSTOMERID = SD.CUSTOMERID AND P.ITEMID = SD.ITEMID AND P.CANCELLED = 0
                LEFT  JOIN pricetype PT ON PT.ID = P.PRICETYPEID
                WHERE SD.CUSTOMERID=? AND SD.ORDEREDBY=? AND SD.STOCKOUTID=? AND S.CANCELLED=0 AND SD.CANCELLED=0 ORDER BY S.ID DESC",array(
                    $_POST['CUSTOMERID'],
                    $_POST['FORM']['SALESREPID'],
                    $stockoutno
                ))->result();

                foreach($sql as $items){
                    array_push($data['LIST'], $items); 
                }
            }

            return $data; 
        } 
        else{

            $items = [];
  
            // add existing stock no
            foreach( $_POST['STOCKOUTID'] as $stockoutno ){

                $qry = $this->db->query('SELECT DISTINCT I.STOCKOUTID 
                    FROM invoicing I
                    INNER JOIN invoicingdetails INV ON I.ID = INV.INVOICEID
                    WHERE I.CUSTOMERID=? AND INV.ORDEREDBY=? AND INV.STOCKOUTID=? AND I.CANCELLED=0',array( 
                        $_POST['FORM']['CUSTOMERID'],
                        $_POST['FORM']['SALESREPID'],
                        $stockoutno
                    ))->result();

                // select details not exist in invoice
                if(count($qry) == 0){

                    $sql_not_exist_invoice = $this->SearchInvoice($_POST['CUSTOMERID'], $_POST['FORM']['SALESREPID'], $stockoutno);
                    foreach($sql_not_exist_invoice as $value){
                        $not_exist_invoice = array(
                            'ID'               => 0,
                            'INVOICEID'        => $_POST['FORM']['ID'],
                            'STOCKNO'          => $stockoutno,
                            'STOCKOUTID'       => $stockoutno,
                            'PONO'             => $value->PONO,
                            'ORDEREDBY'        => $value->ORDEREDBY,
                            'NAME'             => $value->NAME,
                            'ITEMID'           => $value->ITEMID,
                            'QUANTITY'         => $value->QUANTITY,
                            'STOCKOUTQUANTITY' => $value->STOCKOUTQUANTITY,
                            'PRICE'            => $value->PRICE,
                            'TYPE'             => $value->TYPE,
                            'VAT'              => $value->VAT,
                            'VATVALUE'         => $value->VATVALUE,
                            'CANCELLED'        => 0
                        );
                        array_push($items,$not_exist_invoice);
                    }
                }

                $sql_display_invoice = $this->db->query("SELECT DISTINCT ID.ID, INV.CUSTOMERID, ID.INVOICEID, ID.STOCKOUTID as STOCKNO, ID.PONO, ID.ORDEREDBY, U.NAME, ID.ITEMID, I.ITEM_NAME, ID.QUANTITY, ID.STOCKOUTQUANTITY, 
                    (select SUM(INVOICEQUANTITY) FROM invoicingdetails 
                    where STOCKOUTID = ID.STOCKOUTID AND ITEMID = ID.ITEMID AND INVOICEID != ID.INVOICEID AND ID != ID.ID AND CANCELLED=0) as DELIVEREDQUANTITY,
                    ID.INVOICEQUANTITY, ID.PRICE, ID.VAT,
                    (select DISTINCT VATVALUE FROM price where CUSTOMERID = INV.CUSTOMERID AND ITEMID = ID.ITEMID AND CANCELLED=0) as VATVALUE,
                    ID.VATAMOUNT, ID.NETOFVAT, ID.AMOUNT, P.PRICETYPEID, PT.TYPE
                FROM invoicingdetails ID
                INNER JOIN invoicing INV ON ID.INVOICEID = INV.ID
                INNER JOIN items I ON ID.ITEMID = I.ID
                INNER JOIN users U ON ID.ORDEREDBY = U.ID
                LEFT  JOIN price P ON P.CUSTOMERID = INV.CUSTOMERID AND P.ITEMID = ID.ITEMID AND P.CANCELLED = 0
                LEFT  JOIN pricetype PT ON PT.ID = P.PRICETYPEID
                WHERE INV.CUSTOMERID=? AND INV.SALESREPID=? AND ID.STOCKOUTID=? AND INV.CANCELLED=0 ORDER BY ID.ID DESC",array(
                   $_POST['CUSTOMERID'],
                   $_POST['FORM']['SALESREPID'],
                   $stockoutno
                ))->result();

                foreach($sql_display_invoice as $value){
                    $display_invoice = array(
                        'ID'               => $value->ID,
                        'INVOICEID'        => $value->INVOICEID,
                        'STOCKNO'          => $value->STOCKNO,
                        'STOCKOUTID'       => $value->STOCKNO,
                        'PONO'             => $value->PONO,
                        'ORDEREDBY'        => $value->ORDEREDBY,
                        'NAME'             => $value->NAME,
                        'ITEMID'           => $value->ITEMID,
                        'QUANTITY'         => $value->QUANTITY,
                        'STOCKOUTQUANTITY' => $value->STOCKOUTQUANTITY,
                        'INVOICEQUANTITY'  => $value->INVOICEQUANTITY,
                        'PRICE'            => $value->PRICE,
                        'TYPE'             => $value->TYPE,
                        'VAT'              => $value->VAT,
                        'VATVALUE'         => $value->VATVALUE,
                        'VATAMOUNT'        => $value->VATAMOUNT,
                        'NETOFVAT'         => $value->NETOFVAT,
                        'AMOUNT'           => $value->AMOUNT,
                        'CANCELLED'        => 0
                    );
                    array_push($items,$display_invoice);
                }

            }

            $set_items = array_unique($items, SORT_REGULAR); 
            return array('LIST' => $set_items ); 
        }

    }

    // --------ORDER---------
    public function Get_Order_ID_No_List(){

        $items = []; 

        if(intval($_POST['FORM']['ID']) ==0){

            if(isset($_POST['FORM']['CUSTOMERID'])){

                // display item pono that exist in stock out but not equal stockout quantity based on order quantity
                $sql_check_items = $this->db->query("SELECT DISTINCT O.ID AS ORDERID, O.CUSTOMERID, O.PONO
                FROM orderdetails OD 
                INNER JOIN orders O ON OD.HEADERID = O.ID
                WHERE O.CUSTOMERID=? AND 
                OD.QUANTITY!=(SELECT DISTINCT SUM(ID.STOCKOUTQUANTITY) FROM invoicingdetails ID WHERE ID.CUSTOMERID=O.CUSTOMERID AND ID.ORDERID=O.ID AND ID.ITEMID=OD.ITEMID AND ID.CANCELLED=0) 
                AND O.CANCELLED=0 AND OD.CANCELLED=0",array(
                    $_POST['FORM']['CUSTOMERID']
                ))->result();

                foreach($sql_check_items as $value){
                    $check_items = array(
                        'ORDERID'   => $value->ORDERID,
                        'CUSTOMERID'=> $value->CUSTOMERID,
                        'PONO'      => $value->PONO
                    );
                    array_push($items,$check_items);
                }

                $sql_unorder = $this->db->query("SELECT DISTINCT O.ID AS ORDERID, O.CUSTOMERID, O.PONO
                FROM orders O
                WHERE ( NOT EXISTS (SELECT DISTINCT IV.ORDERID, IV.ITEMID FROM invoicingdetails IV INNER JOIN invoicing IG ON IV.INVOICEID=IG.ID WHERE IV.CUSTOMERID=? AND IV.ORDERID=O.ID AND IV.CANCELLED=0 AND IG.CANCELLED=0 )) AND O.CANCELLED=0 AND O.POSTED=1 AND O.CUSTOMERID=? ORDER BY O.ID DESC",array(
                    $_POST['FORM']['CUSTOMERID'],
                    $_POST['FORM']['CUSTOMERID']
                ))->result();

                foreach($sql_unorder as $value){
                    $unorder = array(
                        'ORDERID'   => $value->ORDERID,
                        'CUSTOMERID'=> $value->CUSTOMERID,
                        'PONO'      => $value->PONO
                    );
                    array_push($items,$unorder);
                }
            }

        }
        else{

            if(isset($_POST['FORM']['CUSTOMERID'])){ 

                // display item pono that exist in stock out but not equal stockout quantity based on order quantity
                $sql_check_items = $this->db->query("SELECT DISTINCT O.ID AS ORDERID, O.CUSTOMERID, O.PONO
                FROM orderdetails OD 
                INNER JOIN orders O ON OD.HEADERID = O.ID
                WHERE O.CUSTOMERID=? AND 
                OD.QUANTITY!=(SELECT DISTINCT SUM(ID.STOCKOUTQUANTITY) FROM invoicingdetails ID WHERE ID.CUSTOMERID=O.CUSTOMERID AND ID.ORDERID=O.ID AND ID.ITEMID=OD.ITEMID AND ID.CANCELLED=0) 
                AND O.CANCELLED=0 AND OD.CANCELLED=0",array(
                    $_POST['FORM']['CUSTOMERID']
                ))->result();

                foreach($sql_check_items as $value){
                    $check_items = array(
                        'ORDERID'   => $value->ORDERID,
                        'CUSTOMERID'=> $value->CUSTOMERID,
                        'PONO'      => $value->PONO
                    );
                    array_push($items,$check_items);
                }

                $sql_unorder = $this->db->query("SELECT DISTINCT O.ID AS ORDERID, O.CUSTOMERID, O.PONO
                FROM orders O
                WHERE ( NOT EXISTS (SELECT DISTINCT IV.PONO, IV.ITEMID FROM invoicingdetails IV INNER JOIN invoicing IG ON IV.INVOICEID=IG.ID WHERE IV.CUSTOMERID=? AND IV.ORDERID=O.ID AND IV.CANCELLED=0 AND IG.CANCELLED=0 )) AND O.CANCELLED=0 AND O.POSTED=1 AND O.CUSTOMERID=? ORDER BY O.ID DESC",array(
                    $_POST['FORM']['CUSTOMERID'],
                    $_POST['FORM']['CUSTOMERID']
                ))->result();

                foreach($sql_unorder as $value){
                    $unorder = array(
                        'ORDERID'   => $value->ORDERID,
                        'CUSTOMERID'=> $value->CUSTOMERID,
                        'PONO'      => $value->PONO
                    );
                    array_push($items,$unorder);
                }

                if( $sql_check_items == []){

                    $sql_current_edit_so = $this->db->query("SELECT DISTINCT ID.ORDERID, ID.CUSTOMERID, ID.PONO FROM invoicingdetails ID INNER JOIN invoicing I ON ID.INVOICEID=I.ID WHERE ID.INVOICEID=? AND ID.CUSTOMERID=? AND ID.CANCELLED=0 AND I.CANCELLED=0",array(
                            $_POST['FORM']['ID'],
                            $_POST['FORM']['CUSTOMERID']
                    ))->result();
                }
                else{

                    foreach ($sql_check_items as $value ) {
                        $sql_current_edit_so = $this->db->query("SELECT DISTINCT ID.ORDERID, ID.CUSTOMERID, ID.PONO FROM invoicingdetails ID INNER JOIN invoicing I ON ID.INVOICEID=I.ID WHERE ID.INVOICEID=? AND ID.CUSTOMERID=? AND ID.CANCELLED=0 AND I.CANCELLED=0",array(
                            $_POST['FORM']['ID'],
                            $_POST['FORM']['CUSTOMERID']
                        ))->result();
                    }

                }

                foreach($sql_current_edit_so as $value){
                    $current_edit_so = array(
                        'ORDERID'    => $value->ORDERID,
                        'CUSTOMERID' => $value->CUSTOMERID,
                        'PONO'       => $value->PONO
                    );
                    array_push($items,$current_edit_so);
                }
        
            }
        }

        $set_items = array_unique($items, SORT_REGULAR); 

        return array('CUSTOMER_ORDER_ID' => $set_items );         
    } 

    // ----------ORDER-------------
    public function Get_Form_Order_Info(){

        $sql = $this->db->query("SELECT O.ID, O.CUSTOMERID, O.ORDERID, C.CUSTOMERNAME, O.POSTED, O.POSTEDDATETIME, O.STOCKOUTDATE, O.PROCESSBY, U.NAME, O.REMARKS
            FROM invoicing O
            INNER JOIN customers C ON O.CUSTOMERID = C.ID
            INNER JOIN users U ON O.PROCESSBY = U.ID
            WHERE O.ID=? AND O.CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql); 
    }

    public function SearchOrder($CID, $ORDERID){

        // display new orders
        $sql = $this->db->query("SELECT O.ID, OD.ID as ORDERDETAILSID, O.PONO, O.ORDEREDBY, US.NAME, OD.HEADERID as ORDERID, O.CUSTOMERID, O.PONO, OD.ITEMID, IT.ITEM_NAME, OD.QUANTITY, OD.UNITID, U.UNIT, OD.PRICE, OD.VAT,
            (select DISTINCT VATVALUE FROM price where CUSTOMERID = O.CUSTOMERID AND ITEMID = OD.ITEMID AND CANCELLED=0 ) as VATVALUE,
            OD.VATAMOUNT, OD.NETOFVAT, OD.AMOUNT, 
            (SELECT SUM(ID.STOCKOUTQUANTITY) FROM invoicingdetails ID 
            INNER JOIN invoicing I ON ID.INVOICEID = I.ID
            WHERE ID.ORDERDETAILSID = OD.ID AND I.CANCELLED=0 AND ID.CANCELLED=0) as RECEIVEDQUANTITY
        FROM orders O
        INNER JOIN orderdetails OD ON O.ID = OD.HEADERID
        INNER JOIN items IT ON OD.ITEMID = I.ID
        INNER JOIN unit U ON OD.UNITID = U.ID 
        INNER JOIN users US ON O.ORDEREDBY = US.ID 
        WHERE O.CUSTOMERID=? AND O.ID=? AND O.CANCELLED=0 AND OD.CANCELLED=0",array(
            $CID,
            $ORDERID
        ))->result(); 

        return $sql;
    }


    public function Change_Order_No_Items(){ 

        if($_POST['FORM']['ID'] == 0){

            $data['LIST'] = array();

            // execute for new save
            foreach( $_POST['FORM']['ORDERID'] as $ORDERID){

                foreach($this->SearchOrder($_POST['CUSTOMERID'], $ORDERID) as $items){
                    array_push($data['LIST'],$items);
                }
            } 

            return $data;

        }else{

            $items = [];

            foreach( $_POST['FORM']['ORDERID'] as $ORDERID){

                $sql_exist_order = $this->db->query('SELECT ID.*, U.NAME, C.CUSTOMERNAME,
                    (select DISTINCT VATVALUE FROM price where CUSTOMERID = ID.CUSTOMERID AND ITEMID = ID.ITEMID AND CANCELLED=0 ) as VATVALUE,
                    (SELECT SUM(IV.STOCKOUTQUANTITY) FROM invoicingdetails IV where IV.ORDERDETAILSID = ID.ORDERDETAILSID AND IV.STOCKOUTID !=? AND IV.CANCELLED=0 ) as RECEIVEDQUANTITY 
                    FROM invoicingdetails ID
                    INNER JOIN customers C ON ID.CUSTOMERID = C.ID
                    INNER JOIN users U ON ID.ORDEREDBY = U.ID 
                    WHERE ID.INVOICEID=? AND ID.ORDERID=? AND ID.CANCELLED=0',array(
                        $_POST['FORM']['ID'],
                        $_POST['FORM']['ID'],
                        $ORDERID
                ))->result();

                foreach($sql_exist_order as $value){
                    $exist_order = array(
                        'ID'               => $value->ID,
                        'INVOICEID'       => $value->INVOICEID,
                        'ORDERDETAILSID'   => $value->ORDERDETAILSID,
                        'ORDEREDBY'        => $value->ORDEREDBY,
                        'NAME'             => $value->NAME,
                        'CUSTOMERID'       => $value->CUSTOMERID,
                        'CUSTOMERNAME'     => $value->CUSTOMERNAME,
                        'PONO'             => $value->PONO,
                        'ORDERID'          => $ORDERID,
                        'ITEMID'           => $value->ITEMID,
                        'PRICE'            => $value->PRICE,
                        'VAT'              => $value->VAT,
                        'VATVALUE'         => $value->VATVALUE,
                        'NETOFVAT'         => $value->NETOFVAT,
                        'AMOUNT'           => $value->AMOUNT,
                        'QUANTITY'         => $value->QUANTITY,
                        'RECEIVEDQUANTITY' => $value->RECEIVEDQUANTITY,
                        'STOCKOUTQUANTITY' => $value->STOCKOUTQUANTITY,
                        'CANCELLED'        => 0
                    );
                    array_push($items,$exist_order);
                }

                if (count($sql_exist_order) == 0) {

                    $sql_not_exist_order = $this->db->query('SELECT O.*, OD.*, OD.ID as ORDERDETAILSID, U.NAME, C.CUSTOMERNAME,
                    (select DISTINCT VATVALUE FROM price where CUSTOMERID = O.CUSTOMERID AND ITEMID = OD.ITEMID AND CANCELLED=0) as VATVALUE,
                    (SELECT SUM(IV.STOCKOUTQUANTITY) FROM invoicingdetails IV where IV.ORDERDETAILSID = OD.ID AND IV.INVOICEID !=? AND IV.CANCELLED=0 ) as RECEIVEDQUANTITY   
                        FROM orders O
                        INNER JOIN orderdetails OD ON O.ID = OD.HEADERID
                        INNER JOIN customers C ON O.CUSTOMERID = C.ID
                        INNER JOIN users U ON O.ORDEREDBY = U.ID 
                        WHERE O.CUSTOMERID=? AND O.ID=? AND O.CANCELLED=0 AND OD.CANCELLED=0',array(
                            $_POST['FORM']['ID'],
                            $_POST['FORM']['CUSTOMERID'],
                            $ORDERID
                    ))->result();

                    foreach($sql_not_exist_order as $value){
                        $not_exist_order = array(
                            'ID'               => 0,
                            'ORDERDETAILSID'   => $value->ORDERDETAILSID,
                            'ORDEREDBY'        => $value->ORDEREDBY,
                            'NAME'             => $value->NAME,
                            'CUSTOMERID'       => $value->CUSTOMERID,
                            'CUSTOMERNAME'     => $value->CUSTOMERNAME,
                            'PONO'             => $value->PONO,
                            'ORDERID'          => $ORDERID,
                            'ITEMID'           => $value->ITEMID,
                            'PRICE'            => $value->PRICE,
                            'VAT'              => $value->VAT,
                            'VATVALUE'         => $value->VATVALUE,
                            'NETOFVAT'         => $value->NETOFVAT,
                            'AMOUNT'           => $value->AMOUNT,
                            'QUANTITY'         => $value->QUANTITY,
                            'RECEIVEDQUANTITY' => $value->RECEIVEDQUANTITY,
                            'STOCKOUTQUANTITY' => 0,
                            'CANCELLED'        => 0
                        );
                        array_push($items,$not_exist_order);
                    }

                }

            }

            $set_items = array_unique($items, SORT_REGULAR); 

            return array('LIST' => $set_items );    
        }

    }

    // edit
    public function Id_Po_Invoice_Items_List(){ 

        $data['LIST'] = array();

        foreach( $_POST['STOCKOUTID'] as $stockoutno ){

            $sql = $this->db->query("SELECT DISTINCT ID.ID, INV.CUSTOMERID, ID.INVOICEID, ID.STOCKOUTID as STOCKNO, ID.PONO, ID.ORDEREDBY, U.NAME, ID.ITEMID, I.ITEM_NAME, ID.QUANTITY, ID.STOCKOUTQUANTITY, 
                (select SUM(INVOICEQUANTITY) FROM invoicingdetails 
                where STOCKOUTID = ID.STOCKOUTID AND ITEMID = ID.ITEMID AND INVOICEID != ID.INVOICEID AND ID != ID.ID AND CANCELLED=0) as DELIVEREDQUANTITY,
                ID.INVOICEQUANTITY, ID.PRICE, ID.VAT,
                (select DISTINCT VATVALUE FROM price where CUSTOMERID = INV.CUSTOMERID AND ITEMID = ID.ITEMID AND CANCELLED=0) as VATVALUE,
                ID.VATAMOUNT, ID.NETOFVAT, ID.AMOUNT, P.PRICETYPEID, PT.TYPE
            FROM invoicingdetails ID
            INNER JOIN invoicing INV ON ID.INVOICEID = INV.ID
            INNER JOIN items I ON ID.ITEMID = I.ID
            INNER JOIN users U ON ID.ORDEREDBY = U.ID
            LEFT  JOIN price P ON P.CUSTOMERID = INV.CUSTOMERID AND P.ITEMID = ID.ITEMID AND P.CANCELLED = 0
            LEFT  JOIN pricetype PT ON PT.ID = P.PRICETYPEID
            WHERE ID.INVOICEID=? AND ID.STOCKOUTID=? AND ID.CANCELLED=0 ORDER BY ID.ID DESC",array(
                $_POST['ID'],
                $stockoutno
            ))->result();

            foreach($sql as $items){
                array_push($data['LIST'], $items);
            }
        } 

        return $data;
    }

    public function Get_Form_Dropdown_Users_Info(){

        $sql = $this->db->query("SELECT * FROM users WHERE CANCELLED=0 ORDER BY NAME ASC")->result();

        return array('USERS' => $sql);
    }

    // customer dropdown filter
    public function Get_Form_Dropdown_Customer_Invoicing_Items(){

        if(isset($_POST['CUSTOMERID'])){
            $sql = $this->db->query("SELECT P.ID, P.ITEMID, I.ITEM_NAME, P.CUSTOMERID, P.PRICE
            FROM price P
            INNER JOIN items I ON P.ITEMID = I.ID
            WHERE P.CANCELLED=0 AND P.CUSTOMERID =? ORDER BY P.ID DESC",array(
                $_POST['CUSTOMERID']
            ))->result();

            return array('CUSTOMER_ITEMS'=>$sql); 
        }
               
    }

    // select stock out id
    public function Get_Form_Dropdown_Invoicing_Stock_Out_No(){

        // select stockoutid exists in table invoicing based on whose customer & sales rep
        $sql_check = $this->db->query("SELECT DISTINCT STOCKOUTID FROM invoicing WHERE CUSTOMERID=? AND SALESREPID=? AND ID!=? AND CANCELLED=0",array(
            $_POST['FORM']['CUSTOMERID'],
            $_POST['FORM']['SALESREPID'],
            $_POST['FORM']['ID']
        ))->result();

        // decode stockoutid exists in table invoicing based on whose customer
        $stockoutid = [];
        foreach($sql_check as $value){
            foreach(json_decode($value->STOCKOUTID) as $setstockout){
                array_push($stockoutid,$setstockout);
            }
        }
       
        if($sql_check == null){

            $sql = $this->db->query("SELECT DISTINCT SD.STOCKOUTID, SD.CUSTOMERID
            FROM stockoutdetails SD
            INNER JOIN stockout S ON SD.STOCKOUTID=S.ID
            WHERE SD.CUSTOMERID=? AND SD.ORDEREDBY=? AND S.POSTED=1 AND S.CANCELLED=0 AND SD.CANCELLED=0 ORDER BY SD.ID DESC",array(
                $_POST['FORM']['CUSTOMERID'],
                $_POST['FORM']['SALESREPID']
            ))->result();

        }
        else{

            $sql = $this->db->query("SELECT DISTINCT SD.STOCKOUTID, SD.CUSTOMERID
            FROM stockoutdetails SD
            INNER JOIN stockout S ON SD.STOCKOUTID=S.ID
            WHERE SD.CUSTOMERID=? AND SD.ORDEREDBY=? AND SD.STOCKOUTID NOT IN ?  
            AND S.POSTED=1 AND S.CANCELLED=0 AND SD.CANCELLED=0
            ORDER BY SD.ID DESC",array(
                $_POST['FORM']['CUSTOMERID'],
                $_POST['FORM']['SALESREPID'],
                $stockoutid
            ))->result();

        }

        return array('INVOICING_STOCK_OUT_NO' => $sql );  
    }

    // ----------ORDER----------
    public function Get_Form_Dropdown_Invoicing_Order_No(){

        // select stockoutid exists in table invoicing based on whose customer & sales rep
        $sql_check = $this->db->query("SELECT DISTINCT ORDERID FROM invoicing WHERE CUSTOMERID=? AND SALESREPID=? AND ID!=? AND CANCELLED=0",array(
            $_POST['FORM']['CUSTOMERID'],
            $_POST['FORM']['SALESREPID'],
            $_POST['FORM']['ID']
        ))->result();

        // decode stockoutid exists in table invoicing based on whose customer
        $orderid = [];
        foreach($sql_check as $value){
            foreach(json_decode($value->ORDERID) as $setorder){
                array_push($orderid,$setorder);
            }
        }

        if($sql_check == null){

            $sql = $this->db->query("SELECT DISTINCT OD.HEADERID, OD.CUSTOMERID
            FROM orderdetails SD
            INNER JOIN orders O ON OD.HEADERID=O.ID
            WHERE OD.CUSTOMERID=? AND OD.ORDEREDBY=? AND O.POSTED=1 AND O.CANCELLED=0 AND OD.CANCELLED=0 ORDER BY OD.ID DESC",array(
                $_POST['FORM']['CUSTOMERID'],
                $_POST['FORM']['SALESREPID']
            ))->result();

        }
        else{

            $sql = $this->db->query("SELECT DISTINCT OD.HEADERID, OD.CUSTOMERID
            FROM orderdetails OD
            INNER JOIN orders O ON OD.HEADERID=O.ID
            WHERE OD.CUSTOMERID=? AND OD.ORDEREDBY=? AND OD.HEADERID NOT IN ?  
            AND O.POSTED=1 AND O.CANCELLED=0 AND OD.CANCELLED=0
            ORDER BY OD.ID DESC",array(
                $_POST['FORM']['CUSTOMERID'],
                $_POST['FORM']['SALESREPID'],
                $orderid
            ))->result();

        }

        return array('INVOICING_ORDER_NO' => $sql );  
    }

    // select purchase order no
    public function Get_Form_Dropdown_Invoicing_Purchase_Order_No(){

        if(isset( $_POST['STOCKOUTID'] )){

            $data['INVOICING_PURCHASE_ORDER_NO'] = array();

            // loop through $PONO array
            foreach( $_POST['STOCKOUTID'] as $stockoutno){

                $sql = $this->db->query("SELECT DISTINCT SD.STOCKOUTID, SD.CUSTOMERID, SD.PONO
                FROM stockoutdetails SD
                INNER JOIN stockout S ON SD.STOCKOUTID = S.ID
                WHERE SD.CANCELLED=0 AND S.POSTED=1 AND SD.STOCKOUTID=? ORDER BY SD.ID DESC",array(
                    $stockoutno
                ))->result();

                foreach($sql as $items){
                    array_push($data['INVOICING_PURCHASE_ORDER_NO'],$items);
                }

            }

            return $data;
        }
               
    }

    public function CSI_List(){

        $sql = $this->db->query("SELECT CSINO FROM invoicing WHERE CANCELLED=0")->result();

        return array('LIST' => $sql);
    }

    public function Paid_Status_List(){

        $sql = $this->db->query("SELECT * FROM invoicingpaidstatus WHERE CANCELLED=0")->result();

        return array('PAID_STATUS' => $sql);
    }

    public function Invoice_Detail_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
        
            $this->db->update('invoicingdetails', array(
                'CANCELLEDBY'        => $this->session->ID, 
                'CANCELLEDDATETIME'  => date('Y-m-d H:i:s', time()), 
                'CANCELLED'          => 1
            ), array('ID'=>$_POST['ID']) );
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

}