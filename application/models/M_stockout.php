<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_stockout extends CI_Model{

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
     
                
        $sql = $this->db->query("SELECT S.ID, S.CREATEDBY, S.STOCKDATE, S.POSTED, S.POSTEDDATETIME,
                C.CUSTOMERNAME,
                U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION,            
                U1.NAME AS STOCKNAME, U1.AVATAR AS AVATAR1, U1.DESIGNATION AS DESIGNATION1
                    
            FROM stockout S
            INNER JOIN orders O ON O.ID = S.SOID
            INNER JOIN customers C ON C.ID = O.CUSTOMERID
            INNER JOIN users U ON U.ID = O.ORDEREDBY 
            INNER JOIN users U1 ON U1.ID = S.STOCKBY 
            WHERE  S.STOCKDATE BETWEEN ? AND ? 
            AND (S.ID=? OR S.SOID = ? OR C.CUSTOMERNAME LIKE ? OR U.NAME LIKE ?) 
            AND S.CANCELLED=0
            ORDER BY S.STOCKDATE DESC, S.ID DESC ", $arrayData)->result();

        return $sql;
    }

    public function Unstock_Orders(){

        $sql = $this->db->query("SELECT O.ID, O.PONO, O.PODATE, 
                C.CUSTOMERNAME,
                U.NAME AS SALESREPNAME, U.AVATAR, U.DESIGNATION ,
                I.ITEM_NAME,
                OD.QUANTITY,
                SUM(SOD.QUANTITY) AS OUT_QUANTITY

            FROM orders O 
            INNER JOIN customers C ON C.ID = O.CUSTOMERID
            INNER JOIN users U ON U.ID = O.ORDEREDBY  

            INNER JOIN orderdetails OD ON OD.HEADERID = O.ID
            INNER JOIN items I ON I.ID = OD.ITEMID
            LEFT JOIN stockoutdetails SOD ON SOD.SODID = OD.ID AND SOD.CANCELLED=0
            WHERE O.POSTED=1 AND O.CANCELLED=0 AND OD.ISOUT=0 AND OD.CANCELLED=0
            GROUP BY O.ID, OD.ID
            ORDER BY O.PODATE DESC, C.CUSTOMERNAME")->result();

        return $sql;
    }



    // ========================= BELOW IS DEPRECATED ======================================= //

    public function Submit_Stockout(){ 
 
        $data = array('ERROR' => '', 'SUCCESS'=> array());  
 
        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');
        $this->form_validation->set_rules('CUSTOMERID','Customer ID','trim');
        $this->form_validation->set_rules('POSTED','Posted','trim');
        $this->form_validation->set_rules('REMARKS','Remarks','trim'); 
        $this->form_validation->set_rules('TOTALAMOUNT','Total Amount','trim');
 
        if ( $this->form_validation->run() ) {    
   
            $FORM = array( 
                'CUSTOMERID'  => $this->input->post('CUSTOMERID'),
                'ORDERID'     => json_encode( $this->input->post('ORDERID')),
                'POSTED'      => (Boolean)$this->input->post('POSTED'),
                'REMARKS'     => $this->input->post('REMARKS'),
                'TOTALAMOUNT' => $this->input->post('TOTALAMOUNT'),
                'CANCELLED'   => (Boolean)$this->input->post('CANCELLED') 
            );
    
            // for posted  
            if ($this->input->post('POSTED') == TRUE){   

                $FORM['POSTEDBY']       = $this->session->ID;
                $FORM['POSTEDDATETIME'] = date('Y-m-d H:i:s', time()); 
            }
            
            if( $this->input->post('ID') > 0 ){ 
 
                // for delete
                if( $this->input->post('CANCELLED') == TRUE){
                    $FORM['CANCELLEDBY']       = $this->session->ID;
                    $FORM['CANCELLEDDATETIME'] = date('Y-m-d H:i:s', time());
                }  

                $FORM['PROCESSBY']   = $this->session->ID;
                $FORM['STOCKOUTDATE'] = date('Y-m-d H:i:s', time());

                //execute update
                $FORM['UPDATEDBY'] = $this->session->ID;
                $FORM['UPDATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->update('stockout',$FORM, array(
                    'ID' => $this->input->post('ID')
                ));

                if ($this->input->post('POSTED') == TRUE){
                    $this->Send_Push_Notification_Update(
                        $this->input->post('CUSTOMERID'),
                        $this->input->post('ID')
                    );
                }
                
            }
            else{

                $FORM['PROCESSBY']   = $this->session->ID;
                $FORM['STOCKOUTDATE'] = date('Y-m-d H:i:s', time());

                // execute new
                $FORM['CREATEDBY'] = $this->session->ID;
                $FORM['CREATEDDATETIME'] = date('Y-m-d H:i:s', time());
                $this->db->insert('stockout', $FORM);
                $data['ID'] = $this->db->insert_id();

                if ($this->input->post('POSTED') == TRUE){
                    $this->Send_Push_Notification_New(
                        $this->input->post('CUSTOMERID'),
                        $data['ID']
                    );
                }

            }

            // execute update and save stockout details
            foreach($this->input->post('DETAILS[]') as $key => $value){

                if ( $this->input->post('ID') > 0 ) {

                    if ( intval($value['ID']) == 0 ) {

                        // for new save and additional stock out
                        $this->db->insert('stockoutdetails', array(
                            'STOCKOUTID'       => $this->input->post('ID'),
                            'ORDERDETAILSID'   => $value['ORDERDETAILSID'],
                            'ORDEREDBY'        => $value['ORDEREDBY'],
                            'CUSTOMERID'       => $this->input->post('CUSTOMERID'),
                            'PONO'             => $value['PONO'],
                            'ORDERID'          => $value['ORDERID'],
                            'ITEMID'           => $value['ITEMID'],
                            'PRICE'            => $value['PRICE'],
                            'VAT'              => $value['VAT'],
                            'NETOFVAT'         => $value['NETOFVAT'],
                            'AMOUNT'           => $value['AMOUNT'],
                            'QUANTITY'         => $value['QUANTITY'],
                            'STOCKOUTQUANTITY' => $value['STOCKOUTQUANTITY'],
                            'CANCELLED'        => 0
                        ));
                    }
                    else{

                        $this->db->update('stockoutdetails', array(
                            'STOCKOUTQUANTITY' => $value['STOCKOUTQUANTITY'],
                            'CANCELLED'        => 0
                        ),array(
                            'ID' =>  $value['ID'] 
                        ));
                        
                    }

                }
                else{
                    
                    // for new save and additional stock out
                    $this->db->insert('stockoutdetails', array(
                        'STOCKOUTID'       => $data['ID'],
                        'ORDERDETAILSID'   => $value['ORDERDETAILSID'],
                        'ORDEREDBY'        => $value['ORDEREDBY'],
                        'CUSTOMERID'       => $value['CUSTOMERID'],
                        'PONO'             => $value['PONO'],
                        'ORDERID'          => $value['ORDERID'],
                        'ITEMID'           => $value['ITEMID'],
                        'PRICE'            => $value['PRICE'],
                        'VAT'              => $value['VAT'],
                        'NETOFVAT'         => $value['NETOFVAT'],
                        'AMOUNT'           => $value['AMOUNT'],
                        'QUANTITY'         => $value['QUANTITY'],
                        'STOCKOUTQUANTITY' => $value['STOCKOUTQUANTITY'],
                        'CANCELLED'        => 0
                    ));
                }

            }

            // cancelled the remove item
            if($this->input->post('ID') > 0){
                if($this->input->post('REMOVEITEM') != null){
                    foreach ( $this->input->post('REMOVEITEM') as $value){
                        $this->db->update('stockoutdetails', array(
                            'CANCELLED'         => 1,
                            'CANCELLEDBY'       => $this->session->ID,
                            'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                        ), array('ID' => $value['ID'] ));
                    }
                }
            }

            // remove unselected details based from dopdown order id
            $arr_orderid = array();
            foreach($this->input->post('CURRENTDETAILS[]') as $key => $currentdetails){

                $arr_orderid[] = $currentdetails['ORDERID'];
            }
            foreach($arr_orderid as $per_orderid){
                if (!in_array($per_orderid, $this->input->post('ORDERID') )){

                    $this->db->update('stockoutdetails', array(
                        'CANCELLED'         => 1,
                        'CANCELLEDBY'       => $this->session->ID,
                        'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
                    ),array(
                        'STOCKOUTID' => $_POST['ID'],
                        'ORDERID'    => $per_orderid
                    ));
                }
            }
     
            // update order status to acknowledge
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
                            $smsqry = $this->db->query('SELECT DISTINCT O.ID, C.CUSTOMERNAME, C.REPMOBILENO, O.PONO, OSD.STATUSID, U.NAME, U.MOBILENO, SD.STOCKOUTID
                            FROM orders O
                            INNER JOIN orderdetails OD ON O.ID = OD.HEADERID
                            INNER JOIN orderstatusdetails OSD ON O.ID = OSD.HEADERID
                            INNER JOIN customers C ON O.CUSTOMERID = C.ID
                            INNER JOIN users U ON O.ORDEREDBY = U.ID
                            INNER JOIN stockoutdetails SD ON O.ID = SD.ORDERID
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

                            $stockout = $this->db->query('SELECT DISTINCT O.ID, C.CUSTOMERNAME, C.REPMOBILENO, O.PONO, OSD.STATUSID, U.NAME, U.MOBILENO, SD.STOCKOUTID
                            FROM orders O
                            INNER JOIN orderdetails OD ON O.ID = OD.HEADERID
                            INNER JOIN orderstatusdetails OSD ON O.ID = OSD.HEADERID
                            INNER JOIN customers C ON O.CUSTOMERID = C.ID
                            INNER JOIN users U ON O.ORDEREDBY = U.ID
                            INNER JOIN stockoutdetails SD ON O.ID = SD.ORDERID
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
                                        "body"         => 'New Stockout, Customer: ' . $stockout[0]->CUSTOMERNAME . ' & Stockout ID: ' . $stockout[0]->STOCKOUTID,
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


    // firebase send push notification
    public function Send_Push_Notification_New($CUSTOMERID,$NEWID){ 

        // get the user token list from all devices logged in based on MSGSTOCKOUT=1
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGSTOCKOUT=1 AND UT.CANCELLED=0')->result();

        foreach ($check_token as $key => $value){

            $customer_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                $CUSTOMERID
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new Stockout for ' . $customer_name[0]->CUSTOMERNAME .
                                      ' with Stockout ID ' . $NEWID . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/stockout/" . $NEWID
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
    public function Send_Push_Notification_Update($CUSTOMERID,$UPDATEID){ 

        // get the user token list from all devices logged in based on MSGSTOCKOUT=1 
        $check_token = $this->db->query('SELECT UT.ID, UT.USERID, UT.TOKEN 
            FROM usertoken UT
            INNER JOIN users U ON UT.USERID = U.ID
            WHERE U.MSGSTOCKOUT=1 AND UT.CANCELLED=0')->result();

        foreach($check_token as $key => $value){

            $customer_name = $this->db->query('SELECT DISTINCT ID, CUSTOMERNAME FROM customers WHERE ID=? AND CANCELLED=0',array(
                $CUSTOMERID
            ))->result();

            $url = "https://fcm.googleapis.com/fcm/send";

            $fields  = array(
                "to" => $value->TOKEN,
                "notification" => array(
                    "body"         => 'You have received a new Stockout for ' . $customer_name[0]->CUSTOMERNAME .
                                      ' with Stockout ID ' . $UPDATEID . '.',
                    "title"        => 'Sales Management System',
                    "icon"         => 'https://sales.cerebrodiagnostics.com/sms_files/firebase-notify.png',
                    "click_action" => "https://sales.cerebrodiagnostics.com/#!/stockout/" . $UPDATEID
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

    public function Stockout_List(){

        $sql = $this->db->query("SELECT S.ID, S.STOCKOUTDATE, S.CUSTOMERID, C.CUSTOMERNAME, S.ORDERID, S.REMARKS, S.TOTALAMOUNT, S.POSTED,
            (SELECT DISTINCT COUNT(INV.STOCKOUTID) FROM invoicingdetails INV INNER JOIN invoicing I ON INV.INVOICEID = I.ID WHERE INV.STOCKOUTID = S.ID AND I.CANCELLED = 0) AS PROCESSSTOCKOUT
            FROM stockout S
            INNER JOIN customers C ON S.CUSTOMERID = C.ID
            WHERE S.CANCELLED=0 AND 
            S.STOCKOUTDATE IN ( SELECT STOCKOUTDATE FROM stockout WHERE STOCKOUTDATE>=? and STOCKOUTDATE<=? )
            AND ( S.ID LIKE? or C.CUSTOMERNAME LIKE? or S.ORDERID LIKE? or S.TOTALAMOUNT LIKE? )
            ORDER BY S.ID DESC",array(
                $_POST['DATE_FROM'],
                $_POST['DATE_TO'],
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%',
                '%'.$_POST['name'].'%'
        ))->result(); 

        return array('LIST'=>$sql);
    }

    public function Get_Form_Stockout_Info(){

        $sql = $this->db->query("SELECT S.ID, S.CUSTOMERID, S.ORDERID, C.CUSTOMERNAME, S.POSTED, S.POSTEDDATETIME, S.STOCKOUTDATE, S.PROCESSBY, U.NAME, S.REMARKS
            FROM stockout S
            INNER JOIN customers C ON S.CUSTOMERID = C.ID
            INNER JOIN users U ON S.PROCESSBY = U.ID
            WHERE S.ID=? AND S.CANCELLED=0", array($_POST['ID']))->row();

        return array('FORM' => $sql); 
    }

    public function Get_Form_Dropdown_Users_Info(){

        $sql = $this->db->query("SELECT * FROM users WHERE CANCELLED=0 ORDER BY NAME ASC")->result();

        return array('USERS' => $sql);
    }

    public function Get_Order_ID_List(){

        $items = []; 

        if(intval($_POST['FORM']['ID']) ==0){

            if(isset($_POST['FORM']['CUSTOMERID'])){

                // display item pono that exist in stock out but not equal stockout quantity based on order quantity
                $sql_check_items = $this->db->query("SELECT DISTINCT O.ID AS ORDERID, O.CUSTOMERID, O.PONO
                FROM orderdetails OD 
                INNER JOIN orders O ON OD.HEADERID = O.ID
                WHERE O.CUSTOMERID=? AND 
                OD.QUANTITY!=(SELECT DISTINCT SUM(SD.STOCKOUTQUANTITY) FROM stockoutdetails SD WHERE SD.CUSTOMERID=O.CUSTOMERID AND SD.ORDERID=O.ID AND SD.ITEMID=OD.ITEMID AND SD.CANCELLED=0) 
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

                // display pono which not exist on stockoutdetails
                $sql_unstockout = $this->db->query("SELECT DISTINCT O.ID AS ORDERID, O.CUSTOMERID, O.PONO
                FROM orders O
                WHERE ( NOT EXISTS (SELECT DISTINCT SA.ORDERID, SA.ITEMID FROM stockoutdetails SA INNER JOIN stockout SOA ON SA.STOCKOUTID=SOA.ID WHERE SA.CUSTOMERID=? AND SA.ORDERID=O.ID AND SA.CANCELLED=0 AND SOA.CANCELLED=0 )) AND O.CANCELLED=0 AND O.POSTED=1 AND O.CUSTOMERID=? ORDER BY O.ID DESC",array(
                    $_POST['FORM']['CUSTOMERID'],
                    $_POST['FORM']['CUSTOMERID']
                ))->result();

                foreach($sql_unstockout as $value){
                    $unstockout = array(
                        'ORDERID'   => $value->ORDERID,
                        'CUSTOMERID'=> $value->CUSTOMERID,
                        'PONO'      => $value->PONO
                    );
                    array_push($items,$unstockout);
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
                OD.QUANTITY!=(SELECT DISTINCT SUM(SD.STOCKOUTQUANTITY) FROM stockoutdetails SD WHERE SD.CUSTOMERID=O.CUSTOMERID AND SD.ORDERID=O.ID AND SD.ITEMID=OD.ITEMID AND SD.CANCELLED=0) 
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

                // display pono which not exist on stockoutdetails
                $sql_unstockout = $this->db->query("SELECT DISTINCT O.ID AS ORDERID, O.CUSTOMERID, O.PONO
                FROM orders O
                WHERE ( NOT EXISTS (SELECT DISTINCT SA.PONO, SA.ITEMID FROM stockoutdetails SA INNER JOIN stockout SOA ON SA.STOCKOUTID=SOA.ID WHERE SA.CUSTOMERID=? AND SA.ORDERID=O.ID AND SA.CANCELLED=0 AND SOA.CANCELLED=0 )) AND O.CANCELLED=0 AND O.POSTED=1 AND O.CUSTOMERID=? ORDER BY O.ID DESC",array(
                    $_POST['FORM']['CUSTOMERID'],
                    $_POST['FORM']['CUSTOMERID']
                ))->result();

                foreach($sql_unstockout as $value){
                    $unstockout = array(
                        'ORDERID'   => $value->ORDERID,
                        'CUSTOMERID'=> $value->CUSTOMERID,
                        'PONO'      => $value->PONO
                    );
                    array_push($items,$unstockout);
                }

                // check if is there item pono that exist in stock out but not equal stockout quantity based on order quantity
                if( $sql_check_items == []){

                    // select pono based on certain stockout id and customer
                    $sql_current_edit_so = $this->db->query("SELECT DISTINCT SD.ORDERID, SD.CUSTOMERID, SD.PONO FROM stockoutdetails SD INNER JOIN stockout S ON SD.STOCKOUTID=S.ID WHERE SD.STOCKOUTID=? AND SD.CUSTOMERID=? AND SD.CANCELLED=0 AND S.CANCELLED=0",array(
                            $_POST['FORM']['ID'],
                            $_POST['FORM']['CUSTOMERID']
                    ))->result();
                }
                else{

                    // select pono on certain stockout id once open the form
                    foreach ($sql_check_items as $value ) {
                        $sql_current_edit_so = $this->db->query("SELECT DISTINCT SD.ORDERID, SD.CUSTOMERID, SD.PONO FROM stockoutdetails SD INNER JOIN stockout S ON SD.STOCKOUTID=S.ID WHERE SD.STOCKOUTID=? AND SD.CUSTOMERID=? AND SD.CANCELLED=0 AND S.CANCELLED=0",array(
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

        return array('CUSTOMER_STOCK_OUT_ORDER_ID' => $set_items );         
    } 

    public function SearchOrder($CID, $ORDERID){

        // display new orders
        $sql = $this->db->query("SELECT O.ID, OD.ID as ORDERDETAILSID, O.PONO, O.ORDEREDBY, US.NAME, OD.HEADERID as ORDERID, O.CUSTOMERID, O.PONO, OD.ITEMID, I.ITEM_NAME, OD.QUANTITY, OD.UNITID, U.UNIT, OD.PRICE, OD.VAT,
            (select DISTINCT VATVALUE FROM price where CUSTOMERID = O.CUSTOMERID AND ITEMID = OD.ITEMID AND CANCELLED=0 ) as VATVALUE,
            OD.VATAMOUNT, OD.NETOFVAT, OD.AMOUNT, 
            (SELECT SUM(SD.STOCKOUTQUANTITY) FROM stockoutdetails SD 
            INNER JOIN stockout S ON SD.STOCKOUTID = S.ID
            WHERE SD.ORDERDETAILSID = OD.ID AND S.CANCELLED=0 AND SD.CANCELLED=0) as RECEIVEDQUANTITY
        FROM orders O
        INNER JOIN orderdetails OD ON O.ID = OD.HEADERID
        INNER JOIN items I ON OD.ITEMID = I.ID
        INNER JOIN unit U ON OD.UNITID = U.ID 
        INNER JOIN users US ON O.ORDEREDBY = US.ID 
        WHERE O.CUSTOMERID=? AND O.ID=? AND O.CANCELLED=0 AND OD.CANCELLED=0",array(
            $CID,
            $ORDERID
        ))->result(); 

        return $sql;
    }

    // show queries when add new stock from grid, result on grid
    public function Change_Stock_Out_Items(){ 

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

                // display id that exist in stockout details
                $sql_exist_stockout = $this->db->query('SELECT SD.*, U.NAME, C.CUSTOMERNAME,
                    (select DISTINCT VATVALUE FROM price where CUSTOMERID = SD.CUSTOMERID AND ITEMID = SD.ITEMID AND CANCELLED=0 ) as VATVALUE,
                    (SELECT SUM(SO.STOCKOUTQUANTITY) FROM stockoutdetails SO where SO.ORDERDETAILSID = SD.ORDERDETAILSID AND SO.STOCKOUTID !=? AND SO.CANCELLED=0 ) as RECEIVEDQUANTITY 
                    FROM stockoutdetails SD
                    INNER JOIN customers C ON SD.CUSTOMERID = C.ID
                    INNER JOIN users U ON SD.ORDEREDBY = U.ID 
                    WHERE SD.STOCKOUTID=? AND SD.ORDERID=? AND SD.CANCELLED=0',array(
                        $_POST['FORM']['ID'],
                        $_POST['FORM']['ID'],
                        $ORDERID
                ))->result();

                foreach($sql_exist_stockout as $value){
                    $exist_stockout = array(
                        'ID'               => $value->ID,
                        'STOCKOUTID'       => $value->STOCKOUTID,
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
                    array_push($items,$exist_stockout);
                }

                // select order details which not exist in stockout details
                if (count($sql_exist_stockout) == 0) {

                    $sql_not_exist_stockout = $this->db->query('SELECT O.*, OD.*, OD.ID as ORDERDETAILSID, U.NAME, C.CUSTOMERNAME,
                    (select DISTINCT VATVALUE FROM price where CUSTOMERID = O.CUSTOMERID AND ITEMID = OD.ITEMID AND CANCELLED=0) as VATVALUE,
                    (SELECT SUM(SO.STOCKOUTQUANTITY) FROM stockoutdetails SO where SO.ORDERDETAILSID = OD.ID AND SO.STOCKOUTID !=? AND SO.CANCELLED=0 ) as RECEIVEDQUANTITY   
                        FROM orders O
                        INNER JOIN orderdetails OD ON O.ID = OD.HEADERID
                        INNER JOIN customers C ON O.CUSTOMERID = C.ID
                        INNER JOIN users U ON O.ORDEREDBY = U.ID 
                        WHERE O.CUSTOMERID=? AND O.ID=? AND O.CANCELLED=0 AND OD.CANCELLED=0',array(
                            $_POST['FORM']['ID'],
                            $_POST['FORM']['CUSTOMERID'],
                            $ORDERID
                    ))->result();

                    foreach($sql_not_exist_stockout as $value){
                        $not_exist_stockout = array(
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
                        array_push($items,$not_exist_stockout);
                    }

                }

            }

            $set_items = array_unique($items, SORT_REGULAR); 

            return array('LIST' => $set_items );    
        }

    } 

    // show queries when edit stock on grid
     public function Get_Stock_Out_Items(){
        
        $data['LIST'] = [];

            foreach($_POST['FORM']['ORDERID'] as $ORDERID){

                $sql = $this->db->query("SELECT S.ID, SD.ID, SD.ORDERDETAILSID, O.PONO, SD.ORDEREDBY, U.NAME, SD.ORDERID, SD.ITEMID, I.ITEM_NAME, SD.PRICE, SD.VAT,
                (select DISTINCT VATVALUE FROM price where CUSTOMERID = SD.CUSTOMERID AND ITEMID = SD.ITEMID AND CANCELLED=0 ) as VATVALUE,
                SD.NETOFVAT, SD.AMOUNT, SD.QUANTITY, SD.STOCKOUTQUANTITY,
                (SELECT DISTINCT SUM(SO.STOCKOUTQUANTITY) FROM stockoutdetails SO 
                INNER JOIN stockout ST ON SO.STOCKOUTID = ST.ID
                WHERE SO.ORDERDETAILSID = SD.ORDERDETAILSID AND SO.STOCKOUTID != SD.STOCKOUTID AND ST.CANCELLED=0 AND SO.CANCELLED=0 ) as RECEIVEDQUANTITY
                FROM stockout S
                INNER JOIN stockoutdetails SD ON S.ID = SD.STOCKOUTID
                INNER JOIN items I ON SD.ITEMID = I.ID
                INNER JOIN users U ON SD.ORDEREDBY = U.ID
                INNER JOIN orders O ON SD.ORDERID = O.ID 
                WHERE S.ID=? AND O.ID=? AND SD.CANCELLED=0 ORDER BY SD.ID DESC",array(
                    $_POST['ID'],
                    $ORDERID
                ))->result(); 

                foreach($sql as $value){
                    array_push( $data['LIST'], $value);
                }

            }

        return $data;
    }

    // customer PO items on grid based on whose customer
    public function Get_Form_Dropdown_Customer_Order_Items(){

        if(isset($_POST['CUSTOMERID'])){
            $sql = $this->db->query("SELECT P.ID, P.ITEMID, I.ITEM_NAME, P.UNITID, U.UNIT, P.CUSTOMERID, P.PRICE, P.VATINC, P.VAT
            FROM price P
            INNER JOIN items I ON P.ITEMID = I.ID
            INNER JOIN unit U ON P.UNITID = U.ID
            WHERE P.CANCELLED=0 AND P.CUSTOMERID =? ORDER BY P.ID DESC",array(
                $_POST['CUSTOMERID']
            ))->result();

            return array('CUSTOMER_ITEMS'=>$sql);  
        }
               
    }

    public function Cancel_Stockout(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
            $this->db->update('stockout', array(  
                'CANCELLED'         => 1,
                'CANCELLEDBY'       => $this->session->ID,
                'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time())
            ), array('ID'=>$_POST['ID']));
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

    public function Stockout_Detail_Cancel(){

        $data = array('ERROR' => '', 'SUCCESS'=> array());

        $this->load->library('form_validation');
        $this->form_validation->set_rules('ID','ID','trim');

        if ( $this->form_validation->run() ) {
        
            $this->db->update('stockoutdetails', array(
                'CANCELLEDBY'       => $this->session->ID, 
                'CANCELLEDDATETIME' => date('Y-m-d H:i:s', time()), 
                'CANCELLED'         => 1
            ), array('ID'=>$_POST['ID']) );
        }
        $data['ERROR'] .= validation_errors();

        return $data;
    }

}