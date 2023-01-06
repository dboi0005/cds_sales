<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_orders extends CI_Model{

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
            $_POST['name'],    
            '%'.$_POST['name'].'%',  
            '%'.$_POST['name'].'%'
        );

        if( $this->session->isSales ){
            $arrayData[] = $this->session->ID;
            $salesRep = " AND O.ORDEREDBY=? ";
        }
        else{ $salesRep = ""; }
        
        
        $sql = $this->db->query("SELECT O.ID, O.ORDEREDBY, O.PONO, O.PODATE, O.TERMS, O.TARGETDELIVERY, O.TOTALVATAMOUNT, O.TOTALNETOFVAT, O.TOTALAMOUNT, O.POSTED, O.POSTEDDATETIME, O.UPLOAD,
                C.CUSTOMERNAME,
                U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION,
                (SELECT L.LOGSTATUS FROM logs L WHERE L.REFID=O.ID AND L.LOGSOURCE='SO' ORDER BY L.LOGDATE DESC, L.ID DESC LIMIT 1 ) AS LOGSTATUS            
                    
            FROM orders O
            INNER JOIN customers C ON C.ID = O.CUSTOMERID
            INNER JOIN users U ON U.ID = O.ORDEREDBY 
            WHERE  O.PODATE BETWEEN ? AND ? 
            AND (O.ID=? OR O.PONO = ? OR C.CUSTOMERNAME LIKE ? OR U.NAME LIKE ?) 
            AND O.CANCELLED=0
            $salesRep
            ORDER BY O.PODATE DESC, O.ID DESC ", $arrayData)->result();

        return $sql;
    }

    public function Form($ID){

        $sql = $this->db->query("SELECT * FROM orders WHERE ID=? AND CANCELLED=0", array($ID))->row();

        if( $sql ){

            $sql->DETAILS = $this->db->query("SELECT D.*,
                    I.ITEM_NAME,
                    U.UNIT
                FROM orderdetails D  
                INNER JOIN items I ON I.ID = D.ITEMID
                INNER JOIN unit U ON U.ID = D.UNITID
                WHERE D.HEADERID=? AND D.CANCELLED=0 
                ORDER BY I.ITEM_NAME, U.UNIT ",array($sql->ID))->result();

            $sql->LOGS = $this->db->query("SELECT L.*, U.NAME AS LOGNAME, U.AVATAR, U.DESIGNATION
                FROM logs L
                INNER JOIN users U ON U.ID = L.LOGBY
                WHERE L.REFID=? AND L.LOGSOURCE='SO'
                ORDER BY L.LOGDATE DESC, L.ID DESC", $sql->ID)->result();

            $sql->REMOVE_DETAILS = array();
        }
        
        return $sql;
    }


    public function Submit_Form(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim|required');
        $this->form_validation->set_rules('ORDEREDBY','Sales Rep','trim|required');
        $this->form_validation->set_rules('PONO','PO No','trim|required');
        $this->form_validation->set_rules('PODATE','Po Date','trim|required');
        $this->form_validation->set_rules('TERMS','Terms','trim|required');
        $this->form_validation->set_rules('TARGETDELIVERY','Target Delivery','trim|required');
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
                'ORDEREDBY'         => $this->input->post('ORDEREDBY'),
                'PONO'              => $this->input->post('PONO'),
                'PODATE'            =>  date('Y-m-d H:i:s',strtotime($this->input->post('PODATE'))),
                'TERMS'             => $this->input->post('TERMS'),
                'TARGETDELIVERY'    =>  date('Y-m-d H:i:s',strtotime($this->input->post('TARGETDELIVERY'))),
                'TOTALVATAMOUNT'    => $this->input->post('TOTALVATAMOUNT'),
                'TOTALNETOFVAT'     => $this->input->post('TOTALNETOFVAT'),
                'TOTALAMOUNT'       => $this->input->post('TOTALAMOUNT'),
                'REMARKS'           => $this->input->post('REMARKS'),
                'POSTED'            => (Boolean)$this->input->post('POSTED'),
                'POSTEDBY'          => $this->input->post('POSTEDBY'),
                'POSTEDDATETIME'    => (Boolean)$this->input->post('POSTED') ? date('Y-m-d H:i:s',strtotime($this->input->post('POSTEDDATETIME'))) : NULL,
            );


            $sql = $this->db->query("SELECT ID, PONO FROM orders WHERE ID!=? AND CUSTOMERID=? AND PONO=? AND PONO!='0' AND CANCELLED=0",array(
                $this->input->post('ID'),
                $this->input->post('CUSTOMERID'),
                $this->input->post('PONO')
            ))->row();

            if( $sql ){
                $data['ERROR'] = 'PO No.'.$sql->PONO.' is already used by Sales Order ID: '.$sql->ID;
            }
            else{

                if( $this->input->post('ID') > 0 ){
                    $FORM['ID'] = $this->input->post('ID');
                    $this->db->update('orders', $FORM, array('ID' => $FORM['ID']));
                }
                else{                    
                    
                    $FORM['CANCELLED'] = 0;
                    $FORM['CREATEDBY'] = $this->session->ID;
                    $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s',time());
    
                    $this->db->insert('orders', $FORM);
    
                    $FORM['ID'] = $this->db->insert_id();
                }
    
                foreach ($this->input->post('REMOVE_DETAILS[]') as $key => $value) {
                    $this->db->update('orderdetails', array(
                        'CANCELLED' => 1,
                        'CANCELLEDBY' => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s',time())
                    ),array('ID' => $value['ID'], 'CANCELLED' => 0));
                }
    
                foreach ($this->input->post('DETAILS[]') as $key => $value) {
    
                    $DETAIL = array(
                        'HEADERID'     => $FORM['ID'],
                        'ITEMID'        => $value['ITEMID'],
                        'UNITID'        => $value['UNITID'],
                        'QUANTITY'      => $value['QUANTITY'],
                        'PRICE'         => $value['PRICE'],
                        'VAT'           => (Boolean)$value['VAT'],
                        'NETOFVAT'      => $value['NETOFVAT'],
                        'VATAMOUNT'     => $value['VATAMOUNT'],
                        'AMOUNT'        => $value['AMOUNT'],
                        'CANCELLED'     => (Boolean)$value['CANCELLED'] ? 1 : 0,
                    );
                    
                    if( $value['ID'] > 0){
                        $this->db->update('orderdetails', $DETAIL, array('ID' => $value['ID']));
                    }
                    else{
                        $this->db->insert('orderdetails', $DETAIL);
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

        $webPath = 'uploads/salesorder';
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

            $this->db->update('orders', array('UPLOAD' => $webPath), array('ID'=> $INVOICEID));
            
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

    

    
    
    // ========================= BELOW IS DEPRECATED ======================================= //

    public function Submit_Orders(){ 
 
        $data = array('ERROR' => '', 'SUCCESS'=> array());
 
        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim'); 
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim');
        $this->form_validation->set_rules('ORDEREDBY','Ordered By','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
        $this->form_validation->set_rules('TARGETDELIVERY','Target Delivery','trim');
        $this->form_validation->set_rules('PODATE','PO Date','trim');
        $this->form_validation->set_rules('WITHPONO','With PO No','trim');
        $this->form_validation->set_rules('PONO','PO No','trim'); 
        $this->form_validation->set_rules('TERMS','Terms','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim');
        $this->form_validation->set_rules('TOTALVATAMOUNT','Total Vat Amount','trim');
        $this->form_validation->set_rules('TOTALNETOFVAT','Total Net Of Vat','trim');
        $this->form_validation->set_rules('TOTALAMOUNT','Total Amount','trim');
       
        if ( $this->form_validation->run() ){     
 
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
                'CUSTOMERID'     => $this->input->post('CUSTOMERID'),
                'ORDEREDBY'      => $this->input->post('ORDEREDBY'),
                'POSTED'         => $this->input->post('POSTED'),
                'TARGETDELIVERY' => $this->input->post('TARGETDELIVERY'),
                'PODATE'         => $this->input->post('PODATE'),
                'WITHPONO'       => $this->input->post('WITHPONO'),
                'PONO'           => $this->input->post('PONO'), 
                'TERMS'          => $this->input->post('TERMS'), 
                'REMARKS'        => $this->input->post('REMARKS'),
                'TOTALVATAMOUNT' => $this->input->post('TOTALVATAMOUNT'),
                'TOTALNETOFVAT'  => $this->input->post('TOTALNETOFVAT'),
                'TOTALAMOUNT'    => $this->input->post('TOTALAMOUNT'),
                'CANCELLED'      => 0
            );

            // identify if there is image in upload file
            if($uploadData) {
                $FORM['UPLOAD'] = 'uploads/' . $file_name .'.'. $extension;
            }

            // check if with po or none
            if($this->input->post('WITHPONO') == "true"){
                $FORM['WITHPONO'] = 1; 
                $FORM['PONO']     = $this->input->post('PONO');
            }
            else{
                $FORM['WITHPONO'] = 0;
                $FORM['PONO']     = 0;
            } 

            // for posted
            if($this->input->post('POSTED') == "true"){
                $FORM['POSTED']         = 1;
                $FORM['POSTEDBY']       = $this->session->ID;
                $FORM['POSTEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{
                $FORM['POSTED'] = 0;
            }
            
            if( $this->input->post('ID') > 0 ){

                // for delete
                if( $this->input->post('CANCELLED') == "true" ){
                    $FORM['CANCELLED']         = 1;
                    $FORM['CANCELLEDBY']       = $this->session->ID;
                    $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
                } 

                //execute update
                $FORM['UPDATEDBY'] = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('orders',$FORM, array(
                    'ID' => $this->input->post('ID')
                ));

                if($this->input->post('POSTED') == "true"){
                    $this->Send_Push_Notification_Update(
                        $this->input->post('CUSTOMERID'),
                        $this->input->post('ORDEREDBY'),
                        $this->input->post('ID')
                    );
                }
            }
            else{

                // execute new
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('orders', $FORM);
                $data['ID'] = $this->db->insert_id();

                if($this->input->post('POSTED') == "true"){
                    $this->Send_Push_Notification_New(
                        $this->input->post('CUSTOMERID'),
                        $this->input->post('ORDEREDBY'),
                        $data['ID']
                    );
                }
            } 

            // identify if there is status already set for current order
            if($this->input->post('POSTED') == "true"){

                // check if already set 'ordered' status in current order id
                $check_status = $this->db->query('SELECT O.ID FROM orders O
                    INNER JOIN orderstatusdetails OSD ON O.ID = OSD.HEADERID 
                    WHERE OSD.STATUSID=1 AND O.ID=? AND O.CANCELLED=0',array(
                    ( isset($data['ID']) ? $data['ID'] : $_POST['ID'] )
                ))->result();
 
                // set order status
                if(count($check_status) == 0){

                    $this->db->insert('orderstatusdetails', array(
                        'HEADERID'        => ( isset($data['ID']) ? $data['ID'] : $_POST['ID'] ),
                        'STATUSID'        => 1,
                        'DATE'            => date('Y-m-d H:i:s', time()),
                        'STATUSBY'        => $this->session->ID,
                        'STATUSDATETIME'  => date('Y-m-d H:i:s', time()),
                        'REMARKS'         => 'Ordered already in processed',
                        'CANCELLED'       => 0
                    ));

                    // send message to customer representative
                    $this->Message_Customer_Rep();

                    // send message based on active in order priviledge
                    $customer = $this->db->query('SELECT * FROM customers WHERE ID=? AND CANCELLED=0',array( 
                        $this->input->post('CUSTOMERID')
                    ))->result();

                    $sales = $this->db->query('SELECT * FROM users WHERE ID=? AND CANCELLED=0',array( 
                        $this->input->post('ORDEREDBY')
                    ))->result();

                    // users with active on sales order || logistic officer prio
                    $msg_privilege = $this->db->query('SELECT ID, NAME, MOBILENO FROM users WHERE MSGSALESORDER=1 AND CANCELLED=0')->result();
                    foreach ($msg_privilege as $key => $value){

                        // stock out incharge no || logistic officer
                        $somobileno = $value->MOBILENO;
                        $somobileno = preg_replace('/\D/', '', $somobileno);
                        $date       = new DateTime();

                        if( strlen($somobileno) == 11 ){

                            $sms = array(
                                'CLIENT'        => "Sales Management System",
                                'TITLE'         => "New Sales Order" . "-" . $date->format("Y-m-d H:i:s.v"),
                                'HEADERID'      => $this->input->post('ID'),
                                'MOBILENO'      => $somobileno,
                                'BODY'          => "You have received a new sales order." . 
                                                   " \n\n SALES ORDER REFERENCE" .
                                                   " \n Order ID:" . ( isset($data['ID']) ? $data['ID'] : $_POST['ID'] ) . 
                                                   " \n Client:" . $customer[0]->CUSTOMERNAME .
                                                   " \n Sales:" . $sales[0]->NAME,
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
                                //     // return false;
                                // }
                                // else{  
                                //     // return true;
                                // }
                            }
                        }else{
                            // return false;
                        }
                    }
                    //------------------ end from text message ------------------

                }

            }

            // execute update and save order details
            if( json_decode($this->input->post('DETAILS')) != null){

                // for order details
                foreach( json_decode($this->input->post('DETAILS') ) as $value){
     
                    if( $value->ID == 0 ) {

                        // for new save and additional orders
                        $this->db->insert('orderdetails', array(
                            'HEADERID'  => ( isset($data['ID']) ? $data['ID'] : $_POST['ID'] ),
                            'ITEMID'    => $value->ITEMID,
                            'UNITID'    => $value->UNITID,
                            'QUANTITY'  => $value->QUANTITY,
                            'PRICE'     => $value->PRICE,
                            'VAT'       => $value->VAT,
                            'VATAMOUNT' => $value->VATAMOUNT,
                            'NETOFVAT'  => $value->NETOFVAT,
                            'AMOUNT'    => $value->AMOUNT,
                            'CANCELLED' => 0
                        ));
                    }
                    else{

                        // update only
                        $this->db->update('orderdetails', array(
                            'HEADERID'  => $_POST['ID'],
                            'ITEMID'    => $value->ITEMID,
                            'UNITID'    => $value->UNITID,
                            'QUANTITY'  => $value->QUANTITY,
                            'PRICE'     => $value->PRICE,
                            'VAT'       => $value->VAT,
                            'VATAMOUNT' => $value->VATAMOUNT,
                            'NETOFVAT'  => $value->NETOFVAT,
                            'AMOUNT'    => $value->AMOUNT

                        ), array('ID' => $value->ID ));
                    }
                }

            }

            // cancelled the remove item
            if($this->input->post('ID') > 0){ 
                if(json_decode($this->input->post('REMOVEITEM')) != null) {
                    foreach ( json_decode($this->input->post('REMOVEITEM')) as $value){
                        $this->db->update('orderdetails', array(
                            'CANCELLED'         => 1,
                            'CANCELLEDBY'       => $this->session->ID,
                            'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value->ID ));
                    }
                }
            } 

            if(json_decode($this->input->post('STATUSDETAILS')) != null){

                // for order status details
                foreach ( json_decode($this->input->post('STATUSDETAILS') ) as $value) {
     
                    if( $value->ID == 0 ){

                        $this->db->insert('orderstatusdetails', array(
                            'HEADERID'       => ( isset($data['ID']) ? $data['ID'] : $_POST['ID'] ),
                            'STATUSID'       => $value->STATUSID,
                            'DATE'           => $value->DATE,
                            'STATUSBY'       => $this->session->ID,
                            'STATUSDATETIME' => date('Y-m-d H:i:s', time()),
                            'REMARKS'        => $value->REMARKS,
                            'CANCELLED'      => 0
                        ));
 
                    } 
                    else{

                        // update only
                        $this->db->update('orderstatusdetails', array(
                            'HEADERID' => $_POST['ID'],
                            'STATUSID' => $value->STATUSID,
                            'REMARKS'  => $value->REMARKS
                        ), array('ID'  => $value->ID ));

                    }
                }
            }  


        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

    // firebase send push notification
    public function Send_Push_Notification_New($CUSTOMERID,$ORDEREDBY,$NEWID){ 

        // get the user token list from all devices logged in based on U.MSGSALESORDER=1 
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGSALESORDER=1 AND UT.CANCELLED=0')->result();

        foreach ($check_token as $key => $value){

            $customer_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                $CUSTOMERID
            ))->result();

            $sales_rep = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
                $ORDEREDBY
            ))->result();
            
            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new sales order from ' . $customer_name[0]->CUSTOMERNAME .
                                      ', processed by ' . $sales_rep[0]->NAME . 
                                      ' with Order ID ' . $NEWID . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => 'https://sales.cerebrodiagnostics.com/#!/orders/' . $NEWID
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
    public function Send_Push_Notification_Update($CUSTOMERID,$SALESREP,$UPDATEID){ 

        // get the user token list from all devices logged in based on U.MSGSALESORDER=1 
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGSALESORDER=1 AND UT.CANCELLED=0')->result();

        foreach($check_token as $key => $value){

            $customer_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                $CUSTOMERID
            ))->result();

            $sales_rep = $this->db->query('SELECT DISTINCT ID, NAME FROM users WHERE ID=? AND CANCELLED=0',array(
                $SALESREP
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new sales order from ' . $customer_name[0]->CUSTOMERNAME .
                                      ', processed by ' . $sales_rep[0]->NAME . 
                                      ' with Order ID ' . $UPDATEID . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => 'https://sales.cerebrodiagnostics.com/#!/orders/' . $UPDATEID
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

                $this->db->update('orders',$FORM, array( 
                    'ID' => $this->input->post('ID')
                )); 
            }

        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Submit_Status(){ 

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('HEADERID','Header ID','trim');
        $this->form_validation->set_rules('STATUSID','Status ID','trim');
        $this->form_validation->set_rules('DATE','Date','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim|required');

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'HEADERID'  => $this->input->post('HEADERID'),
                'STATUSID'  => $this->input->post('STATUSID'),
                'DATE'      => date("Y-m-d", strtotime( $this->input->post('DATE') )),
                'REMARKS'   => $this->input->post('REMARKS'),
                'CANCELLED' => 0
            );

            $FORM['STATUSBY']       = $this->session->ID;
            $FORM['STATUSDATETIME'] = date('Y-m-d H:i:s', time());
            $this->db->insert('orderstatusdetails', $FORM);
            $data['ID'] = $this->db->insert_id();

        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Submit_Order_Acknowledge(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('HEADERID','Header ID','trim');
        $this->form_validation->set_rules('DATEFROM','Date From','trim');
        $this->form_validation->set_rules('DATETO','Date To','trim');
        $this->form_validation->set_rules('MESSAGE','Message','trim|required');

        if ( $this->form_validation->run() ) { 

            $FORM = array(
                'HEADERID'         => $this->input->post('HEADERID'),
                'STATUS'           => 1,
                'DATEACKNOWLEDGE'  => date('Y-m-d H:i:s', time()),
                'DATEFROM'         => date('Y-m-d H:i:s',strtotime( $this->input->post('DATEFROM') ) ),
                'DATETO'           => date('Y-m-d H:i:s',strtotime( $this->input->post('DATETO') ) ),
                'MESSAGE'          => $this->input->post('MESSAGE'),
                'CANCELLED'        => 0
            );

            $qry = $this->db->query('SELECT ID FROM orderacknowledge WHERE HEADERID=? AND CANCELLED=0',array( 
                $this->input->post('HEADERID')
            ))->result();

            if( count($qry) == 0 ){

                // execute new
                $FORM['CREATEDBY']       = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('orderacknowledge', $FORM);
                $data['ID'] = $this->db->insert_id();
            }
            else{

                //execute update
                $FORM['UPDATEDBY']       = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('orderacknowledge',$FORM, array(
                    'ID' => $qry[0]->ID
                ));
            }

            $customerqry = $this->db->query('SELECT OK.ID, OK.HEADERID, C.CUSTOMERNAME, C.REPMOBILENO 
                FROM orderacknowledge OK
                INNER JOIN orders O ON OK.HEADERID = O.ID
                INNER JOIN customers C ON O.CUSTOMERID = C.ID
                WHERE OK.HEADERID=? AND OK.CANCELLED=0 AND O.CANCELLED=0',array( 
                $this->input->post('HEADERID')
            ))->result();

            // customer item
            $mobileno = $customerqry[0]->REPMOBILENO;
            $mobileno = preg_replace('/\D/', '', $mobileno);

            if( strlen($mobileno) == 11 ){

                $sms = array(
                    'CLIENT'        => "Sales Management System",
                    'TITLE'         => "Order Acknowledge" . "-" . date('Y-m-d H:i:s', time()),
                    'HEADERID'      => $this->input->post('HEADERID'),
                    'MOBILENO'      => $mobileno, 
                    'BODY'          => $this->input->post('MESSAGE') . "\n\n -- system generated & no reply --",
                    'DATETOPROCESS' => date('Y-m-d H:i:s', time()),
                    'DATECREATED'   => date('Y-m-d H:i:s', time()),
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

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Message_Customer_Rep(){

        $data = array('ERROR' => '', 'SUCCESS'=> array()); 
 
        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim');
        $this->form_validation->set_rules('PONO','PO No','trim');
        $this->form_validation->set_rules('ORDEREDBY','Ordered By','trim');
       
        if( $this->form_validation->run() ){     
            $FORM = array(
                'ID'         => $this->input->post('ID'),
                'CUSTOMERID' => $this->input->post('CUSTOMERID'),
                'PONO'       => $this->input->post('PONO'),
                'ORDEREDBY'  => $this->input->post('ORDEREDBY')
            );
        }

        $customer = $this->db->query('SELECT * FROM customers WHERE ID=? AND CANCELLED=0',array( 
            $this->input->post('CUSTOMERID')
        ))->result();

        // customer representative mobile no
        $repmobileno = $customer[0]->REPMOBILENO;
        $repmobileno = preg_replace('/\D/', '', $repmobileno);
        $date        = new DateTime();

        if(strlen($repmobileno) == 11){

            $sms = array(
                'CLIENT'        => $customer[0]->CUSTOMERNAME,
                'TITLE'         => "Received Order" . "-" . $date->format("Y-m-d H:i:s.v"),
                'HEADERID'      => $customer[0]->ID,
                'MOBILENO'      => $repmobileno, 
                'BODY'          => "We have received your order. We will notify you as soon as its ready." .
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

    public function Orders_List(){

        $usercategories = intval($this->session->USER_CATEGORIES);
        $userid         = intval($this->session->ID); 
        
        if($usercategories !=2 && $usercategories !=3){

            $sql = $this->db->query("SELECT O.ID, O.PODATE, O.CUSTOMERID, C.CUSTOMERNAME, O.PONO, O.ORDEREDBY, U.NAME, O.TOTALAMOUNT, O.POSTED,
                (SELECT DISTINCT COUNT(SD.ORDERID) FROM stockoutdetails SD INNER JOIN stockout S ON SD.STOCKOUTID = S.ID WHERE SD.ORDERID = O.ID AND S.CANCELLED = 0) AS PROCESSORDER,
                (SELECT MAX(STATUSID) FROM orderstatusdetails WHERE HEADERID = O.ID AND CANCELLED = 0) AS STATUSID,
                (SELECT SUM(QUANTITY) FROM orderdetails WHERE HEADERID = O.ID AND CANCELLED = 0) AS TOTALSOQUANTITY,
                (SELECT SUM(INVOICEQUANTITY) FROM invoicingdetails WHERE PONO = O.PONO AND CANCELLED = 0) AS TOTALINVOICEQUANTITY
                FROM orders O
                INNER JOIN users U ON O.ORDEREDBY = U.ID
                INNER JOIN customers C ON O.CUSTOMERID = C.ID
                WHERE O.CANCELLED=0 AND O.ORDEREDBY=$userid AND 
                O.PODATE IN ( SELECT PODATE FROM orders WHERE PODATE>=? and PODATE<=? ) 
                AND ( O.ID LIKE? or O.PODATE LIKE? or C.CUSTOMERNAME LIKE? or O.PONO LIKE? or O.TOTALAMOUNT LIKE? )
                ORDER BY O.ID DESC",array(
                    $_POST['DATE_FROM'],
                    $_POST['DATE_TO'],
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%',
                    '%'.$_POST['name'].'%'
            ))->result();

        }
        else{

            $sql = $this->db->query("SELECT O.ID, O.PODATE, O.CUSTOMERID, C.CUSTOMERNAME, O.PONO, O.ORDEREDBY, U.NAME, O.TOTALAMOUNT, O.POSTED,
                (SELECT DISTINCT COUNT(SD.ORDERID) FROM stockoutdetails SD INNER JOIN stockout S ON SD.STOCKOUTID = S.ID WHERE SD.ORDERID = O.ID AND S.CANCELLED = 0) AS PROCESSORDER,
                (SELECT DISTINCT MAX(STATUSID) FROM orderstatusdetails WHERE HEADERID = O.ID AND CANCELLED = 0) AS STATUSID,
                (SELECT DISTINCT SUM(QUANTITY) FROM orderdetails WHERE HEADERID = O.ID AND CANCELLED = 0) AS TOTALSOQUANTITY,
                (SELECT DISTINCT SUM(INVOICEQUANTITY) FROM invoicingdetails WHERE PONO = O.PONO AND CANCELLED = 0) AS TOTALINVOICEQUANTITY
                FROM orders O
                INNER JOIN users U ON O.ORDEREDBY = U.ID
                INNER JOIN customers C ON O.CUSTOMERID = C.ID
                WHERE O.CANCELLED=0 AND 
                O.PODATE IN ( SELECT PODATE FROM orders WHERE PODATE>=? and PODATE<=? ) 
                AND ( O.ID LIKE? or O.PODATE LIKE? or C.CUSTOMERNAME LIKE? or O.PONO LIKE? or U.NAME LIKE? or O.TOTALAMOUNT LIKE? )
                ORDER BY O.ID DESC",array(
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

    public function Get_Form_Orders_Info(){

        $sql = $this->db->query("SELECT O.*
            FROM orders O 
            INNER JOIN users U ON O.ORDEREDBY = U.ID
            INNER JOIN customers C ON O.CUSTOMERID = C.ID
            WHERE O.ID=? AND O.CANCELLED=0", array($_POST['ID']))->row();

        $sql->DETAILS = $this->db->query("SELECT O.ID, O.ITEMID, I.ITEM_NAME, O.UNITID, U.UNIT, O.QUANTITY, O.PRICE, O.VAT, O.VATAMOUNT, O.NETOFVAT, O.AMOUNT
            FROM orderdetails O
            INNER JOIN items I ON O.ITEMID = I.ID
            INNER JOIN unit U ON O.UNITID = U.ID
            WHERE O.HEADERID=? AND O.CANCELLED=0 ORDER BY O.ID DESC",array($_POST['ID']))->result();

        $sql->STATUSDETAILS = $this->db->query("SELECT OSD.ID, OSD.STATUSID, OS.STATUS, OSD.DATE, OSD.REMARKS
            FROM orderstatusdetails OSD
            INNER JOIN orderstatus OS ON OSD.STATUSID = OS.ID
            WHERE OSD.HEADERID=? AND OSD.CANCELLED=0",array($_POST['ID']))->result();

        $sql->PAIDDETAILS = $this->db->query("SELECT OA.ID, OA.HEADERID, OA.DATEACKNOWLEDGE, OA.DATEFROM, OA.DATETO, OA.MESSAGE
            FROM orderacknowledge OA
            WHERE OA.HEADERID=? AND OA.CANCELLED=0",array($_POST['ID']))->result();  

        return array('FORM' => $sql); 
    }

    public function Get_Order_Acknowledge(){

        $sql = $this->db->query("SELECT *
            FROM orderacknowledge
            WHERE HEADERID=? AND CANCELLED=0",array($_POST['ID']))->result();  

        return array('MSG' => $sql); 
    }

    public function Status_List(){

        $sql = $this->db->query("SELECT * FROM orders WHERE ID=? AND CANCELLED=0", array($_POST['ID']))->result();

        return array('LIST' => $sql);
    }

    public function Purchase_Order_List(){

        $sql = $this->db->query("SELECT PONO FROM orders WHERE CANCELLED=0")->result();

        return array('LIST' => $sql);
    }

    public function Order_Status_List(){

        $sql = $this->db->query("SELECT * FROM orderstatus WHERE CANCELLED=0")->result();

        return array('STATUS' => $sql);
    }

    public function Get_Form_Dropdown_Status_List(){

        $sql = $this->db->query("SELECT * FROM orderstatus WHERE ID!=0 AND ID!=6 AND CANCELLED=0")->result();

        return array('STATUS' => $sql);
    }

    public function Get_Form_Dropdown_Users_Info(){

        $sql = $this->db->query("SELECT * FROM users WHERE CANCELLED=0 ORDER BY NAME ASC")->result();

        return array('USERS' => $sql);
    }

    // customer puchase order
    public function Get_Form_Dropdown_Customer_Purchase_Order(){

        if(isset($_POST['CUSTOMERID'])){
            $sql = $this->db->query("SELECT *
            FROM orders
            WHERE CANCELLED=0 AND POSTED=1 AND CUSTOMERID=? ORDER BY ID DESC",array(
                $_POST['CUSTOMERID']
            ))->result();

            return array('CUSTOMER_PURCHASE_ORDER'=>$sql);  
        }
               
    }

    // customer PO items on grid based on whose customer
    public function Get_Form_Dropdown_Customer_Order_Items(){

        if(isset($_POST['CUSTOMERID'])){
            $sql = $this->db->query("SELECT P.ID, P.ITEMID, I.ITEM_NAME, P.UNITID, U.UNIT, P.CUSTOMERID, P.PRICE, P.VAT, P.VATVALUE, P.PRICETYPEID, PT.TYPE
            FROM price P
            INNER JOIN items I ON P.ITEMID = I.ID
            INNER JOIN unit U ON P.UNITID = U.ID
            LEFT JOIN pricetype PT ON P.PRICETYPEID = PT.ID
            WHERE P.CANCELLED=0 AND P.CUSTOMERID =? ORDER BY P.ID DESC",array(
                $_POST['CUSTOMERID']
            ))->result();

            return array('CUSTOMER_ITEMS'=>$sql);  
        }
                
    }

    public function Unposted_Order(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('orders', array(  
                'POSTED'         => 0,
                'POSTEDBY'       => $this->session->ID,
                'POSTEDDATETIME' => date('Y-m-d H:i:s', time())
            ), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Order_Detail_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('orderdetails', array(  
                'CANCELLED'         => 1,
                'CANCELLEDBY'       => $this->session->ID,
                'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
            ), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    } 

    public function Order_Status_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('orderstatusdetails', array(  
                'CANCELLED'         => 1,
                'CANCELLEDBY'       => $this->session->ID,
                'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
            ), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

}