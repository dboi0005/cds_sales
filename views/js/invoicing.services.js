
app.factory('InvoicingServices',function ($http, $mdDialog, Global ) {
    
    var searchData = null;
    var data = [];


    function Format(detail){

        detail.ID = parseInt(detail.ID);
        detail.CUSTOMERID = parseInt(detail.CUSTOMERID);
        detail.CSINO = parseInt(detail.CSINO);
        detail.SALESREPID = parseInt(detail.SALESREPID);
        detail.TERMS = parseInt(detail.TERMS);

        detail.TOTALVATAMOUNT = parseFloat(detail.TOTALVATAMOUNT);
        detail.TOTALNETOFVAT = parseFloat(detail.TOTALNETOFVAT);
        detail.TOTALAMOUNT = parseFloat(detail.TOTALAMOUNT);

        detail.PAIDAMOUNT = detail.PAIDAMOUNT != null ? parseFloat(detail.PAIDAMOUNT) : 0;

        detail.UPLOAD = detail.UPLOAD ? Global.BaseUrl(detail.UPLOAD) : '';
        
        if(typeof detail.DELIVERYDATE != 'object'){ detail.DELIVERYDATE = new Date(detail.DELIVERYDATE); }

        if(typeof detail.CREATEDDATETIME != 'object'){ detail.CREATEDDATETIME = new Date(detail.CREATEDDATETIME); }        
        
        if ( typeof detail.POSTED != 'boolean' ){ 
            detail.POSTED = detail.POSTED == 1 ? true : false; 
            detail.POSTEDBY = parseInt(detail.POSTEDBY);
        }

        if( detail.POSTED  && typeof detail.POSTEDDATETIME != 'object'){ detail.POSTEDDATETIME = new Date(detail.POSTEDDATETIME); }

        if ( typeof detail.ISPAID != 'boolean' ){ detail.ISPAID = detail.ISPAID == 1 ? true : false; }
        if ( typeof detail.ISPARTIAL != 'boolean' ){ detail.ISPARTIAL = detail.ISPARTIAL == 1 ? true : false; }

        if( detail.DETAILS ){
            detail.DETAILS.forEach((v)=>{
                v.ID = parseInt(v.ID);
                v.INVOICEID = parseInt(v.INVOICEID);
                v.SOID = v.SOID != null ? parseInt(v.SOID) : null;
                v.STID = v.STID != null ? parseInt(v.STID) : null;
                v.STDID =  v.STDID != null ? parseInt(v.STDID) : null;
                v.ITEMID = parseInt(v.ITEMID);
    
                v.STOCKOUTQUANTITY = v.STOCKOUTQUANTITY != null ? parseInt(v.STOCKOUTQUANTITY) : 0;
                v.INVOICEQUANTITY = v.INVOICEQUANTITY != null ? parseInt(v.INVOICEQUANTITY) : 0;
                v.QUANTITY = parseInt(v.QUANTITY);
    
                v.MAX_QUANTITY = v.STOCKOUTQUANTITY - v.INVOICEQUANTITY;
    
                v.PRICE = parseFloat(v.PRICE);
                v.AMOUNT = parseFloat(v.AMOUNT);
                v.NETOFVAT = parseFloat(v.NETOFVAT);
                v.VATAMOUNT = parseFloat(v.VATAMOUNT);
                
                if ( typeof v.VAT != 'boolean' ){  v.VAT = v.VAT == 1 ? true : false; }
                if ( typeof v.CANCELLED != 'boolean' ){ v.CANCELLED = v.CANCELLED == 1 ? true : false; }
    
                v.SEARCH_ITEM = '';
            })
        }

        detail.AVATAR = Global.Avatar_Check(detail.AVATAR);
        
        detail.isCancelling = false;

        return detail;
    }


    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;

            return $http.post(Global.BaseUrl('invoicing/search'), Global.Form_Date_String_Format(OPTIONS) , Global.AjaxConfig()).then(function(response){      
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
        Load_Form: function(ID){
            return $http.post(Global.BaseUrl('invoicing/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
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
        Load_List_Customer_SO: function(OPTIONS){
            return $http.post(Global.BaseUrl('invoicing/list-customer-so'), OPTIONS , Global.AjaxConfig()).then(function(response){      
                
                response.data.forEach((v)=>{
                    v.SOID = parseInt(v.SOID);
                    v.STID = parseInt(v.STID);
                    v.STDID = parseInt(v.STDID);
                    
                    v.PONO = parseInt(v.PONO);
                    v.ITEMID = parseInt(v.ITEMID);
                    
                    v.QUANTITY = parseInt(v.QUANTITY);
                    v.INVOICE_QTY = v.INVOICE_QTY != null ? parseInt(v.INVOICE_QTY) : 0;
                    v.PRICE = parseFloat(v.PRICE);
                    
                    if(typeof v.VAT != 'boolean'){  v.VAT = v.VAT == 1 ? true : false; }
                    if(typeof v.STOCKDATE != 'object'){ v.STOCKDATE = new Date(v.STOCKDATE); }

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
        },
        Delete: function(ID){
            return $http.post(Global.BaseUrl('invoicing/submit-delete'), {ID: ID} , Global.AjaxConfig()).then(function(response){      
                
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
        Preview_Pending_Order: function(dateFrom, dateTo){

            $mdDialog.show({
                templateUrl: 'views/dialog_preview_invoice_pending_order.html',
                locals:{ dateFrom: dateFrom, dateTo: dateTo },
                clickOutsideToClose: true,
                fullscreen: true,
    
                controller: function($scope, $mdDialog, $filter, dateFrom, dateTo, Global){
    
                    $scope.isLoading = true;
                    $scope.dateFrom = dateFrom;
                    $scope.dateTo = dateTo;

                    $scope.isSummary = false;

                    $scope.data = [];
                    $scope.summaryData = [];

                    $scope.totalQty = 0;
                    $scope.totalInvoiceQty = 0;

					$scope.totalStockOutQty = 0;

                    $scope.totalAmt = 0;
                    $scope.totalInvoiceAmt = 0;

                    $scope.totalSumQty = 0;
                    $scope.totalSumInvoiceQty = 0;

                    $scope.Init_Summary = function(){
                        if( $scope.isSummary ){

                            var tempSummary = [];

                            $scope.totalSumQty = 0;
                            $scope.totalSumStockOutQty = 0;
                            $scope.totalSumInvoiceQty = 0;

                            $scope.data.forEach((v)=>{

                                let temp = tempSummary.filter((v1) => v1.ITEM_NAME == v.ITEM_NAME && v1.CODE == v.CODE)[0];

                                if( temp == undefined ){
                                    tempSummary.push({
                                        ITEM_NAME: v.ITEM_NAME,
                                        CODE: v.CODE,
                                        QUANTITY: v.QUANTITY,
										STOCK_QTY: v.STOCK_QTY,
                                        INVOICE_QTY: v.INVOICE_QTY
                                    })
                                }
                                else{
                                    temp.QUANTITY += v.QUANTITY;
                                    temp.STOCK_QTY += v.STOCK_QTY;
                                    temp.INVOICE_QTY += v.INVOICE_QTY;
                                }

                                $scope.totalSumQty += v.QUANTITY;
                                $scope.totalSumStockOutQty += v.STOCK_QTY;
                                $scope.totalSumInvoiceQty += v.INVOICE_QTY;
                            })

                            $scope.summaryData = tempSummary.sort((a,b)=> a.ITEM_NAME.localeCompare(b.ITEM_NAME));
                        }
                    }
     
                    $scope.Init = function(){
    
                        $scope.isLoading = true;

                        $http.post(Global.BaseUrl('invoicing/pending-invoice-items'), Global.Form_Date_String_Format({dateFrom: $scope.dateFrom, dateTo: $scope.dateTo}), Global.AjaxConfig()).then(function(response){      
                            $scope.isLoading = false;
                
                            var temp = response.data;

                            $scope.totalQty = 0;
							$scope.totalStockOutQty = 0;
                            $scope.totalInvoiceQty = 0;

                            $scope.totalAmt = 0;
                            $scope.totalInvoiceAmt = 0;

                        
                            temp.forEach((v)=>{
                                if(typeof v.PODATE != 'object'){ v.PODATE = new Date(v.PODATE); }

                                v.QUANTITY = v.QUANTITY == null ? 0 : parseInt(v.QUANTITY);
                                v.AMOUNT = v.AMOUNT == null ? 0 : parseFloat(v.AMOUNT);

                                v.STOCK_QTY = v.STOCK_QTY == null ? 0 : parseInt(v.STOCK_QTY);
								
                                v.INVOICE_QTY = v.INVOICE_QTY == null ? 0 : parseInt(v.INVOICE_QTY);
                                v.INVOICE_AMOUNT = v.INVOICE_AMOUNT == null ? 0 : parseFloat(v.INVOICE_AMOUNT);

                                $scope.totalQty += v.QUANTITY ;
								$scope.totalStockOutQty += v.STOCK_QTY;
                                $scope.totalInvoiceQty += v.INVOICE_QTY;

                                $scope.totalAmt += v.AMOUNT;
                                $scope.totalInvoiceAmt += v.INVOICE_AMOUNT;
                            })

                            $scope.data = temp.sort((a,b) => b.PODATE - a.PODATE );

                            $scope.Init_Summary();
               
                        }, function(err){
                            Global.Alert(err);
                            $scope.cancel();
                        })
                    }
    

                    $scope.cancel = function () {
                      $mdDialog.cancel();
                    }
                },
    
            }).then(function (answer) {           
        
            }, function () {
               
            });
            
        }
    }
})
