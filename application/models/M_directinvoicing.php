<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_directinvoicing extends CI_Model{

    function __construct(){ 

        $this->load->database(); 

        // Without this code, POST variables from angularjs ajax cant access
        if(isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
            $_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
        }
    }

    // direct invoice saving
    public function Submit_Invoicing(){
            
        $data = array('ERROR' => '', 'SUCCESS'=> array());    
 
        $this->load->library('form_validation'); 
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim');
        $this->form_validation->set_rules('INVOICESALESREP','Invoice Sales Rep','trim');
        $this->form_validation->set_rules('CSINO','CSI No','trim');
        $this->form_validation->set_rules('DELIVERYDATE','Delivery Date','trim');
        $this->form_validation->set_rules('TERMS','Terms','trim');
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
                'INVOICESALESREP' => $this->input->post('INVOICESALESREP'),
                'CSINO'           => $this->input->post('CSINO'),
                'DELIVERYDATE'    => $this->input->post('DELIVERYDATE'),
                'TERMS'           => $this->input->post('TERMS'),
                'TOTALVATAMOUNT'  => $this->input->post('TOTALVATAMOUNT'),
                'TOTALAMOUNT'     => $this->input->post('TOTALAMOUNT'),
                'REMARKS'         => $this->input->post('REMARKS'),
                'POSTED'          => (Boolean)$this->input->post('POSTED'),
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
                $FORM['POSTEDBY'] = null;
                $FORM['POSTEDDATETIME'] = null; 
            }

            // for cancelled
            if ( $this->input->post('CANCELLED') == "true"){ 

                $FORM['CANCELLED'] = 1;
                $FORM['CANCELLEDBY'] = $this->session->ID;
                $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
            }
            else{

                $FORM['CANCELLED'] = 0;
                $FORM['CANCELLEDBY'] = null;
                $FORM['CANCELLEDDATETIME'] = null; 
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

                // set stockout id based on $data['ID']
                if($data['ID'] > 0){

                    $FORM['STOCKOUTID'] = '[0]';
                    $this->db->update('invoicing',$FORM, array( 
                        'ID' => $data['ID']
                    ));

                }

            }

            // for orderdetail
            foreach ( json_decode($this->input->post('DETAILS') ) as $value) {
 
                // if ( isset($_POST['ID']) ){
                if ( $value->ID > 0 ) {

                    // for new save and additional orders
                    $this->db->update('invoicingdetails', array(
                        'INVOICEID'        => $_POST['ID'],
                        'STOCKOUTID'       => 0,
                        'PONO'             => 0,
                        'ORDEREDBY'        => $this->input->post('INVOICESALESREP'),
                        'ITEMID'           => $value->ITEMID,
                        'QUANTITY'         => $value->INVOICEQUANTITY,
                        'STOCKOUTQUANTITY' => $value->INVOICEQUANTITY,
                        'INVOICEQUANTITY'  => $value->INVOICEQUANTITY,
                        'PRICE'            => $value->PRICE,
                        'VAT'              => $value->VAT,
                        'VATAMOUNT'        => $value->VATAMOUNT,
                        'NETOFVAT'         => $value->NETOFVAT,
                        'AMOUNT'           => $value->AMOUNT

                   ), array('ID' => $value->ID ));

                }
                else{

                   // for new save and additional orders
                    $this->db->insert('invoicingdetails', array(
                        'INVOICEID'         => ( isset($data['ID']) ? $data['ID'] : $_POST['ID'] ),
                        'STOCKOUTID'        => 0,
                        'PONO'              => 0,
                        'ORDEREDBY'         => $this->input->post('INVOICESALESREP'),
                        'ITEMID'            => $value->ITEMID,
                        'QUANTITY'          => $value->INVOICEQUANTITY,
                        'STOCKOUTQUANTITY'  => $value->INVOICEQUANTITY,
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

            if( $this->input->post('POSTED') == "true" ){

                $customername = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                    $this->input->post('CUSTOMERID')
                ))->result();

                // users with active on invoicing
                $msg_priviledge = $this->db->query('SELECT ID, NAME, MOBILENO FROM users WHERE MSGINVOICING=1 AND CANCELLED=0')->result();
                foreach ($msg_priviledge as $key => $value){

                    // execute sms to sales 
                    $msgmobileno = $value->MOBILENO;
                    $msgmobileno = preg_replace('/\D/', '', $msgmobileno);
                    $date        = new DateTime();

                    if( strlen($msgmobileno) == 11){

                        $sms = array(
                            'CLIENT'        => "Sales Management System",
                            'TITLE'         => "New Invoice" . "-" . $date->format("Y-m-d H:i:s.v"),
                            'HEADERID'      => $this->input->post('ID'),
                            'MOBILENO'      => $msgmobileno, 
                            'BODY'          => "You have received a new invoice." .
                                               "\n\nINVOICE REFERENCE" .
                                               "\n Customer:" . $customername[0]->CUSTOMERNAME .
                                               "\n SI No.:" . $this->input->post('CSINO'),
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

        }

        $data['ERROR'] .= validation_errors();
        return $data;
    }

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
                    "body"         => 'You have received a new Invoice from ' . $customer_name[0]->CUSTOMERNAME .
                                      ' with SI NO ' . $SINO . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/directinvoicing/" . $NEWID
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
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/directinvoicing/" . $UPDATEID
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

                $this->db->update('invoicing',$FORM, array( 
                    'ID' => $this->input->post('ID')
                )); 
            }

        }

        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Get_Form_Invoicing_Info(){

        $sql = $this->db->query("SELECT I.ID, I.CUSTOMERID, I.INVOICESALESREP, I.STOCKOUTID, I.CSINO, I.DELIVERYDATE, I.TERMS, I.REMARKS, I.UPLOAD, I.POSTED, I.POSTEDDATETIME
            FROM invoicing I
            INNER JOIN customers C ON I.CUSTOMERID = C.ID
            INNER JOIN users U ON I.INVOICESALESREP = U.ID
            WHERE I.ID=? AND I.CANCELLED=0", array($_POST['ID']))->row();

        $sql->PAIDDETAILS = $this->db->query("SELECT RD.RECEIPTID, R.RECEIPTDATE, R.ORNO, RD.PAY, RD.EWT, RD.SUBTOTAL
            FROM receiptdetails RD
            INNER JOIN receipt R ON RD.RECEIPTID = R.ID
            WHERE RD.INVOICEID=? AND R.POSTED=1 AND RD.CANCELLED=0 AND R.CANCELLED=0 ORDER BY RD.ID DESC",array($_POST['ID']))->result();  

        return array('FORM' => $sql);
    }

    public function SearchInvoice($CUSTOMERID, $STOCKOUTID){

        // display new invoice
        $sql = $this->db->query("SELECT S.ID as STOCKNO, SD.STOCKOUTID, SD.CUSTOMERID, SD.PONO, SD.ORDEREDBY, U.NAME, SD.ITEMID, I.ITEM_NAME, SD.QUANTITY, SD.STOCKOUTQUANTITY,
        (select SUM(INVOICEQUANTITY) FROM invoicingdetails 
        where STOCKOUTID = S.ID AND ITEMID = SD.ITEMID AND CANCELLED=0) as DELIVEREDQUANTITY,
        SD.PRICE, SD.VAT,
        (select DISTINCT VATVALUE FROM price where CUSTOMERID = SD.CUSTOMERID AND ITEMID = SD.ITEMID AND CANCELLED=0 ) as VATVALUE,
        P.PRICETYPEID, PT.TYPE
        FROM stockout S
        INNER JOIN stockoutdetails SD ON S.ID = SD.STOCKOUTID
        INNER JOIN items I ON SD.ITEMID = I.ID
        INNER JOIN users U ON SD.ORDEREDBY = U.ID
        LEFT  JOIN price P ON P.CUSTOMERID = SD.CUSTOMERID AND P.ITEMID = SD.ITEMID AND P.CANCELLED = 0
        LEFT  JOIN pricetype PT ON PT.ID = P.PRICETYPEID
        WHERE SD.CUSTOMERID=? AND SD.STOCKOUTID=? AND S.CANCELLED=0 AND SD.CANCELLED=0 ORDER BY S.ID DESC",array(
            $CUSTOMERID,
            $STOCKOUTID
        ))->result(); 

        return $sql;
    }

    // edit
    public function Id_Po_Invoice_Items_List(){ 

        $data['LIST'] = array();

        foreach( $_POST['STOCKOUTID'] as $stockoutno ){

            $sql = $this->db->query("SELECT ID.ID, INV.CUSTOMERID, ID.INVOICEID, ID.STOCKOUTID as STOCKNO, ID.PONO, ID.ORDEREDBY, U.NAME, ID.ITEMID, I.ITEM_NAME, ID.QUANTITY, ID.STOCKOUTQUANTITY, 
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

    // select stock out no
    public function Get_Form_Dropdown_Invoicing_Stock_Out_No(){

        // select stockoutid exists in table invoicing based on whose customer
        $sql_check = $this->db->query("SELECT DISTINCT STOCKOUTID FROM invoicing WHERE CUSTOMERID=? AND ID!=? AND CANCELLED=0",array(
            $_POST['FORM']['CUSTOMERID'],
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
            WHERE SD.CUSTOMERID=? AND S.POSTED=1 AND SD.CANCELLED=0 ORDER BY SD.ID DESC",array(
                $_POST['FORM']['CUSTOMERID']
            ))->result();

        }
        else{

            $sql = $this->db->query("SELECT DISTINCT SD.STOCKOUTID, SD.CUSTOMERID
            FROM stockoutdetails SD
            INNER JOIN stockout S ON SD.STOCKOUTID=S.ID
            WHERE SD.CUSTOMERID=? AND SD.STOCKOUTID NOT IN ?  
            AND S.POSTED=1 AND SD.CANCELLED=0
            ORDER BY SD.ID DESC",array(
                $_POST['FORM']['CUSTOMERID'],
                $stockoutid
            ))->result();

        }

        return array('INVOICING_STOCK_OUT_NO' => $sql );  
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