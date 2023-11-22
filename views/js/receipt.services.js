
app.factory('ReceiptServices',function ($http, $filter, $mdDialog,  Global ) {
    
    var searchData = null;
    var data = [];
    var list = [];

    function Format(detail){
        detail.ID  = parseInt(detail.ID);
        detail.CUSTOMERID  = detail.CUSTOMERID ? parseInt(detail.CUSTOMERID) : null;
        detail.SALESREPID  = detail.SALESREPID ? parseInt(detail.SALESREPID) : null;
        
        if(typeof detail.RECEIPTDATE != 'object'){ detail.RECEIPTDATE = new Date(detail.RECEIPTDATE); }

        detail.UPLOAD = detail.UPLOAD ? Global.BaseUrl(detail.UPLOAD) : '';
        
        if( detail.PAYMENTTYPE == 'CHEQUE'){
            if( typeof detail.CHEQUEDATETIME != 'object'){ detail.CHEQUEDATETIME = new Date(detail.CHEQUEDATETIME); }
        }
        
        detail.CHEQUEAMOUNT = detail.CHEQUEAMOUNT == null ? 0 : parseFloat(detail.CHEQUEAMOUNT);

        detail.TOTALAMOUNT = parseFloat(detail.TOTALAMOUNT);
        detail.TOTALEWTAMOUNT = parseFloat(detail.TOTALEWTAMOUNT);
        detail.TOTALNETAMOUNT = parseFloat(detail.TOTALNETAMOUNT);
        detail.TOTALDEPOSITEDAMOUNT = detail.TOTALDEPOSITEDAMOUNT == null ? 0 : parseFloat(detail.TOTALDEPOSITEDAMOUNT);

        if ( typeof detail.POSTED != 'boolean' ){ 
            detail.POSTED = detail.POSTED == 1 ? true : false; 
            detail.POSTEDBY = parseInt(detail.POSTEDBY);
        }

        if( detail.POSTED  && typeof detail.POSTEDDATETIME != 'object'){ detail.POSTEDDATETIME = new Date(detail.POSTEDDATETIME); }
        
        if ( typeof detail.ISRECEIVED != 'boolean' ){ detail.ISRECEIVED = detail.ISRECEIVED == 1 ? true : false; }
        
        if(typeof detail.CREATEDDATETIME != 'object'){ detail.CREATEDDATETIME = new Date(detail.CREATEDDATETIME); }

        if(typeof detail.DEPOSITEDDATE != 'object'){ detail.DEPOSITEDDATE = new Date(detail.DEPOSITEDDATE); }
        
        if( detail.DETAILS ){
            detail.DETAILS.forEach((v)=>{
                v.ID = parseInt(v.ID);
                v.INVOICEID = parseInt(v.INVOICEID);
                v.INVOICENO = parseInt(v.INVOICENO);

                if(typeof v.INVOICEDATE != 'object'){ v.INVOICEDATE = new Date(v.INVOICEDATE); }

                v.INVOICEAMOUNT = v.INVOICEAMOUNT != null ? parseFloat(v.INVOICEAMOUNT) : 0;

                v.AGING = v.AGING != null ? parseInt(v.AGING) : null;


                v.PAIDAMOUNT = v.PAIDAMOUNT != null ? parseFloat(v.PAIDAMOUNT) : 0;
                v.EWTAMOUNT = parseFloat(v.EWTAMOUNT);
                v.PAYAMOUNT = parseFloat(v.PAYAMOUNT);
                v.NETAMOUNT = parseFloat(v.NETAMOUNT);
                
                if ( typeof v.CANCELLED != 'boolean' ){ v.CANCELLED = v.CANCELLED == 1 ? true : false; }
                
                v.isOverPayment = false;
            })
        }

        if( detail.CHEQUES ){
            detail.CHEQUES.forEach((v)=>{
                v.ID = parseInt(v.ID);
                v.RECEIPTID = parseInt(v.RECEIPTID);

                if(typeof v.CHEQUEDATE != 'object'){ v.CHEQUEDATE = new Date(v.CHEQUEDATE); }
                
                v.CHEQUEAMOUNT = v.CHEQUEAMOUNT != null ? parseFloat(v.CHEQUEAMOUNT) : 0;
                
                if(typeof v.ISDEPOSITED != 'boolean' ){ v.ISDEPOSITED = v.ISDEPOSITED == 1 ? true : false; }                
                if(typeof v.DEPOSITEDDATE != 'object'){ v.DEPOSITEDDATE = new Date(v.DEPOSITEDDATE); }

                if(typeof v.CANCELLED != 'boolean' ){ v.CANCELLED = v.CANCELLED == 1 ? true : false; }                
            })
        }

        detail.AVATAR = Global.Avatar_Check(detail.AVATAR);
        
        detail.isCancelling = false;
        return detail;
    }

    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;

            return $http.post(Global.BaseUrl('receipt/search'), Global.Form_Date_String_Format(OPTIONS) , Global.AjaxConfig()).then(function(response){      
                data = [];

                response.data.forEach((v)=>{
                    data.push(Format(v));
                })

                return true;

            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        Load_List: function(){
            return $http.get( Global.BaseUrl('receipt/list'), Global.AjaxConfig()).then(function(response){      
                list = [];

                response.data.forEach((v)=>{
                    list.push(Format(v))
                });
                
                return true;
            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        Load_Form: function(ID){
            return $http.post(Global.BaseUrl('receipt/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
                if( response.data.ID ){
                    return Format(response.data);
                }
                else{
                    return false;
                }

            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        Load_List_Customer_Invoice: function(OPTIONS){
            return $http.post(Global.BaseUrl('receipt/list-customer-invoice'), OPTIONS , Global.AjaxConfig()).then(function(response){      
                
                response.data.forEach((v)=>{
                    v.ID = parseInt(v.ID);
                    v.CSINO = parseInt(v.CSINO);
                    if(typeof v.DELIVERYDATE != 'object'){ v.DELIVERYDATE = new Date(v.DELIVERYDATE); }
                    
                    v.AGING = parseInt(v.AGING);
                    v.TOTALAMOUNT = parseFloat(v.TOTALAMOUNT);
                    v.PAIDAMOUNT = v.PAIDAMOUNT != null ? parseFloat(v.PAIDAMOUNT) : 0;                   
                    
                    v.isSelect = false;
                })

                return response.data;

            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        Data: function(){
            return data;
        },
        List: function(){
            return list;
        },
        Search_Data: function(){
            return searchData;
        },
        Clear_Data: function(){
            data = [];
        },
        Update_Data: function(temp){

            var isFound = false;

            data.forEach((v, k)=>{
                if( v.ID == temp.ID){
                    let dd = data[k];

                    angular.forEach(v, function (v1, k1) {
                        angular.forEach(temp, function (v2, k2) {
                            if (k1 != 'ID' && k1 == k2) {
                                dd[k2] = v2;
                                isFound = true;
                            }
                        })
                    })           
                }
            })

            if( ! isFound && data.length > 0 ){
                data.push(temp);
            }

            if( data.length > 0 ){
                data = $filter('filter')( data, ['-RECEIPTDATE']);
            }
        },
        Delete: function(ID){
            return $http.post(Global.BaseUrl('receipt/submit-delete'), {ID: ID} , Global.AjaxConfig()).then(function(response){      
                
                if( response.data.ERROR != '' ){
                    Global.Alert(response.data.ERROR);
                    return false;
                }
                else{
                    Global.Toast('Deleted')
                    return true;
                }

            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        
        View_Invoice_OR_Logs(INVOICEID){

            $mdDialog.show({
                templateUrl: 'views/dialog_or_invoice_logs.html',
                locals:{
                    INVOICEID: INVOICEID
                },
                clickOutsideToClose: true,
                escapeToClose: true,
                fullscreen: true,
                controller: function($scope, $mdDialog, $http, INVOICEID){
                    
                    $scope.isLoading = true;          
                    $scope.TITLE = '';
                    $scope.data = [];

                    $scope.summary = {
                        totalEwt: 0,
                        totalNet: 0
                    }

                    $scope.Init = function(){

                        $http.get(Global.BaseUrl('receipt/list-invoice-or-logs/'+ INVOICEID), Global.AjaxConfig()).then(function(response){      

                            response.data.forEach((v)=>{
                                if(typeof v.RECEIPTDATE != 'object'){ v.RECEIPTDATE = new Date(v.RECEIPTDATE); }
                                if(v.CHEQUENO && typeof v.CHEQUEDATETIME != 'object'){ v.CHEQUEDATETIME = new Date(v.CHEQUEDATETIME); }

                                v.EWTAMOUNT = v.EWTAMOUNT != null ? parseFloat(v.EWTAMOUNT) : 0;
                                v.NETAMOUNT = v.NETAMOUNT != null ? parseFloat(v.NETAMOUNT) : 0;

                                v.AVATAR = Global.Avatar_Check(v.AVATAR);

                                $scope.summary.totalEwt += v.EWTAMOUNT;
                                $scope.summary.totalNet += v.NETAMOUNT;
                            })

                            $scope.data = response.data;
                            $scope.isLoading = false;  
                            
                        }, function(err){
                            Global.Alert(err);
                            $scope.isLoading = false;  
                        })
                    }
    
                    $scope.Close = function () {
                        $mdDialog.cancel();
                    };
                }
            })
            .then(function(answer) {
            
            }, function() {
                
            });
        },
        Form_Deposite(DATA){

            $mdDialog.show({
                templateUrl: 'views/dialog_form_or_deposite.html',
                locals:{
                    DATA: DATA
                },
                clickOutsideToClose: true,
                escapeToClose: true,
                fullscreen: true,
                controller: function($scope, $mdDialog, $http, DATA, ReceiptServices, Global ){
                    
                    $scope.isLoading = true;
                    $scope.FORM = {};
                    $scope.tempCheque = null;
                    $scope.totalChequeAmount = 0;
                    $scope.totalChequeDepAmount = 0;

                    
                    $scope.Submit_Form = function(e){

                        $scope.FORM.isSubmit = true;
                       
                        $http.post( Global.BaseUrl('receipt/submit-deposited'), $scope.FORM , Global.httpConfig ).then(function(response){
                
                            $scope.FORM.isSubmit = false;
                
                            if( response.data.ERROR != '' ){
                                Global.Alert(response.data.ERROR,'System');
                            }
                            else{
                                Global.Toast('SAVE');                           

                                DATA.TOTALDEPOSITEDAMOUNT = response.data.SUCCESS.TOTALDEPOSITEDAMOUNT > 0 ? parseFloat(response.data.SUCCESS.TOTALDEPOSITEDAMOUNT) : 0;
                                DATA.ISRECEIVED = response.data.SUCCESS.ISRECEIVED == 1 ? true : false;
                
                                $scope.Close();
                            }         
                
                        }, function(err){
                            Global.Alert(err.statusText,'System');
                            $scope.FORM.isSubmit = false;  
                        })
                    }

                    $scope.Toggle_Main_Deposite = function(){
                        if( !$scope.FORM.ISRECEIVED ){
                            $scope.FORM.DEPOSITEDDATE = null;
                        }
                    }

                    $scope.Toggle_Other_Deposite = function(cheque){

                        if( !cheque.ISDEPOSITED ){
                            cheque.DEPOSITEDDATE = null;
                        }

                        $scope.Calc_Amount();
                    }

                    $scope.Toggle_Cheque_Cancel = function(key, cheque){
                        if(cheque.ID > 0){
                            cheque.CANCELLED = !cheque.CANCELLED;

                            if( cheque.ISDEPOSITED ){
                                cheque.ISDEPOSITED = false;
                                cheque.DEPOSITEDDATE = null;
                            }
                        }
                        else{
                            $scope.FORM.CHEQUES.splice(key, 1);
                        }

                        $scope.Calc_Amount();
                    }

                    $scope.New_Cheque = function(){
                        $scope.tempCheque = {
                            ID: 0,
                            RECEIPTID: DATA.ID,
                            BANKNAME: '',
                            CHEQUENO: null,
                            CHEQUEDATE: null,
                            CHEQUEAMOUNT: 0,
                            CANCELLED: false
                        }
                    }

                    $scope.Add_Cheque = function(){

                        $scope.FORM.CHEQUES.push($scope.tempCheque);
                        $scope.Clear_Temp_Cheque();
                        $scope.Calc_Amount();

                        // if( $scope.totalChequeAmount <= $scope.FORM.TOTALNETAMOUNT ){
                        // }
                        // else{
                        //     Global.Alert('Sorry, the total cheque amount should be equal or less than net amount');
                        // }

                    }

                    $scope.Clear_Temp_Cheque = function(){
                        $scope.tempCheque = null;
                        $scope.Calc_Amount();
                    }

                    $scope.Calc_Amount = function(){
                        $scope.totalChequeAmount = $scope.FORM.CHEQUEAMOUNT;
                        $scope.totalChequeDepAmount = 0;
                        
                        if( $scope.FORM.ISRECEIVED ){
                            $scope.totalChequeDepAmount = $scope.FORM.CHEQUEAMOUNT;
                        }

                        $scope.FORM.CHEQUES.forEach((v)=>{
                            if( !v.CANCELLED ){
                                $scope.totalChequeAmount += v.CHEQUEAMOUNT;
                                
                                if( v.ISDEPOSITED ){
                                    $scope.totalChequeDepAmount += v.CHEQUEAMOUNT;
                                }
                            }
                        })

                        if( $scope.tempCheque ){
                            $scope.totalChequeAmount += $scope.tempCheque.CHEQUEAMOUNT;
                        }
                    }

                    $scope.Init = function(){

                        ReceiptServices.Load_Form(DATA.ID).then(function(response){
                            if( response ){
                                $scope.FORM = response;
                                $scope.FORM.isSubmit = false;
                                $scope.FORM.isMainAlreadyDeposited = false;

                                if( $scope.FORM.ISRECEIVED && $scope.FORM.CHEQUEAMOUNT > 0 ){
                                    $scope.FORM.isMainAlreadyDeposited = true;
                                }

                                $scope.FORM.CHEQUES.forEach((v)=>{
                                    if( v.DEPOSITEDDATE != null){ v.isOtherAlreadyDeposited = true; }
                                    else{ v.isOtherAlreadyDeposited = false; }
                                })

                                $scope.Calc_Amount();
                            }
                            else{
                                Global.Alert('Invalid Request');
                                $scope.Close();
                            }
                
                            $scope.isLoading = false;
                        })
                    }
    
                    $scope.Close = function () {
                        $mdDialog.cancel();
                    };
                }
            })
            .then(function(answer) {
            
            }, function() {
                
            });
        }
    }
})