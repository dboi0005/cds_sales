
app.factory('StockOutServices',function ($http, $mdDialog, Global ) {
    
    var searchData = null;
    var data = [];


    function Format(detail){

        detail.ID = parseInt(detail.ID);
        detail.STOCKBY = parseInt(detail.STOCKBY);
        if(typeof detail.STOCKDATE != 'object'){ detail.STOCKDATE = new Date(detail.STOCKDATE); }
        
        detail.SALESREPID = parseInt(detail.SALESREPID);
        
        if ( typeof detail.POSTED != 'boolean' ){ 
            detail.POSTED = detail.POSTED == 1 ? true : false; 
            detail.POSTEDBY = parseInt(detail.POSTEDBY);
        }

        if( detail.POSTED && typeof detail.POSTEDDATETIME != 'object'){ detail.POSTEDDATETIME = new Date(detail.POSTEDDATETIME); }
        if( typeof detail.CREATEDDATETIME != 'object'){ detail.CREATEDDATETIME = new Date(detail.CREATEDDATETIME); }
        
        
        if( detail.DETAILS ){
            detail.DETAILS.forEach((v)=>{
                v.ID = parseInt(v.ID);
                v.HEADERID = parseInt(v.HEADERID);
                v.SOID = parseInt(v.SOID);
                v.SODID = parseInt(v.SODID); 
                v.ITEMID = parseInt(v.ITEMID); 
                v.QUANTITY = parseInt(v.QUANTITY);

                v.REQ_QUANTITY = parseInt(v.REQ_QUANTITY);
                v.OUT_QUANTITY = v.OUT_QUANTITY == null ? 0 : parseInt(v.OUT_QUANTITY);
                
                if( v.EXPIRYDATE && typeof v.EXPIRYDATE != 'object'){ v.EXPIRYDATE = new Date(v.EXPIRYDATE); }

                if ( typeof v.CANCELLED != 'boolean' ){ v.CANCELLED = v.CANCELLED == 1 ? true : false; }
            })
        }

        detail.AVATAR = Global.Avatar_Check(detail.AVATAR);
        detail.AVATAR1 = Global.Avatar_Check(detail.AVATAR1);
        
        if( detail.SOLIST ){
            detail.SOLIST.forEach((v)=>{
                if( typeof v.PODATE != 'object'){ v.PODATE = new Date(v.PODATE); }
            })
        }

        detail.isCancelling = false;

        return detail;
    }


    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;

            return $http.post(Global.BaseUrl('inventory/stockout/search'), Global.Form_Date_String_Format(OPTIONS), Global.AjaxConfig()).then(function(response){      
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
            return $http.post(Global.BaseUrl('inventory/stockout/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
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
            return $http.post(Global.BaseUrl('inventory/stockout/submit-delete'), {ID: ID} , Global.AjaxConfig()).then(function(response){      
                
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
        Unpost: function(ID){
            return $http.get(Global.BaseUrl('inventory/stockout/is-available-unpost/'+ ID), Global.AjaxConfig()).then(function(response){      
                
                if( response.data.MSG != '' ){
                    Global.Alert(response.data.MSG);
                    return false;
                }
                else{
                    return true;
                }
            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        Preview_Pending_Order: function(dateFrom, dateTo){

            $mdDialog.show({
                templateUrl: 'views/dialog_preview_stockout_pending_order.html',
                locals:{ dateFrom: dateFrom, dateTo: dateTo },
                clickOutsideToClose: true,
                fullscreen: true,
    
                controller: function($scope, $mdDialog, $filter, dateFrom, dateTo, Global){
    
                    $scope.isLoading = true;
                    $scope.dateFrom = dateFrom;
                    $scope.dateTo = dateTo;

                    $scope.total = 0;
                    $scope.totalOut = 0;
                   
                    $scope.isSummary = false;

                    $scope.data = [];
                    $scope.summaryData = [];

                    $scope.totalSumQty = 0;
                    $scope.totalSumStockQty = 0;

                    $scope.Init_Summary = function(){
                        if( $scope.isSummary ){

                            var tempSummary = [];

                            $scope.totalSumQty = 0;
                            $scope.totalSumOutQty = 0;

                            $scope.data.forEach((v)=>{

                                let temp = tempSummary.filter((v1) => v1.ITEM_NAME == v.ITEM_NAME && v1.CODE == v.CODE)[0];

                                if( temp == undefined ){
                                    tempSummary.push({
                                        ITEM_NAME: v.ITEM_NAME,
                                        CODE: v.CODE,
                                        QUANTITY: v.QUANTITY,
                                        STOCK_QUANTITY: v.STOCK_QUANTITY
                                    })
                                }
                                else{
                                    temp.QUANTITY += v.QUANTITY;
                                    temp.STOCK_QUANTITY += v.STOCK_QUANTITY;
                                }

                                $scope.totalSumQty += v.QUANTITY;
                                $scope.totalSumOutQty += v.STOCK_QUANTITY;
                            })

                            $scope.summaryData = tempSummary.sort((a,b)=> a.ITEM_NAME.localeCompare(b.ITEM_NAME));
                        }
                    }
     
                    $scope.Init = function(){
    
                        $scope.isLoading = true;

                        $http.post(Global.BaseUrl('inventory/stockout/pending-order-items'), Global.Form_Date_String_Format({dateFrom: $scope.dateFrom, dateTo: $scope.dateTo}), Global.AjaxConfig()).then(function(response){      
                            $scope.isLoading = false;
                
                            $scope.data = response.data;

                            $scope.total = 0;
                            $scope.totalOut = 0;
                        
                            $scope.data.forEach((v)=>{
                                if(typeof v.PODATE != 'object'){ v.PODATE = new Date(v.PODATE); }

                                v.QUANTITY = v.QUANTITY == null ? 0 : parseInt(v.QUANTITY);
                                v.STOCK_QUANTITY = v.STOCK_QUANTITY == null ? 0 : parseInt(v.STOCK_QUANTITY);

                                $scope.total += v.QUANTITY ;
                                $scope.totalOut += v.STOCK_QUANTITY;
                            })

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