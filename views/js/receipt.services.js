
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

        detail.TOTALAMOUNT = parseFloat(detail.TOTALAMOUNT);
        detail.TOTALEWTAMOUNT = parseFloat(detail.TOTALEWTAMOUNT);
        detail.TOTALNETAMOUNT = parseFloat(detail.TOTALNETAMOUNT);

        if ( typeof detail.POSTED != 'boolean' ){ 
            detail.POSTED = detail.POSTED == 1 ? true : false; 
            detail.POSTEDBY = parseInt(detail.POSTEDBY);
        }

        if( detail.POSTED  && typeof detail.POSTEDDATETIME != 'object'){ detail.POSTEDDATETIME = new Date(detail.POSTEDDATETIME); }
        
        if ( typeof detail.ISRECEIVED != 'boolean' ){ detail.ISRECEIVED = detail.ISRECEIVED == 1 ? true : false; }
        
        if(typeof detail.CREATEDDATETIME != 'object'){ detail.CREATEDDATETIME = new Date(detail.CREATEDDATETIME); }
        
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
        }
    }
})