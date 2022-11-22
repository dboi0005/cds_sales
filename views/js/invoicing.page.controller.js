app.controller('PageInvoicingController',function ($scope, $filter, $http, $mdDialog, PaidStatusList, Global){

    Global.pagetitle = 'Invoicing';
    $scope.FORM.H_INVOICING = true;  

    $scope.isLoading = false; 
    $scope.dataSource = [];

    $scope.FORM = { 
        TOTALAMOUNT:0
    }

    let setdate = new Date();
    let prevdate = $filter('date')( setdate.setDate(setdate.getDate() - 7), 'MM/dd/yyyy');

    $scope.search = { 
        name: '',
        datefrom: new Date(prevdate),
        dateto: new Date(),
        limit: 20,
        current: 1
    }

    $scope.Identify_User_Category = function(){  
        $scope.USERCATEGORIES = GLOBAL_USER_CATEGORIES;
        $scope.SPECIFICUSER   = GLOBAL_USER_ID;
    }

    $scope.Paid_Status_List = function(){        
        return PaidStatusList.List();
    } 

    // dialog pop up
    $scope.View_Invoicing = function (ev, VIEW) { 
 
        $mdDialog.show({

            templateUrl: 'views/dialog_view_invocing.html',
            locals:{dataToPass : VIEW},
            clickOutsideToClose: true,
            fullscreen: true, // Only for -xs, -sm breakpoints.

            controller: function($scope,dataToPass){
                $scope.PASS = dataToPass;

                $scope.cancel = function () {
                  $mdDialog.cancel();
                };
            },

        });

    } 

    // display table icon
    $scope.Table_Display_Default = function(){
        $scope.DISPLAYGRID = 'on-hide';
    
        $scope.XSHIDE      = 'xs-show';
        $scope.XSSHOW      = 'xs-hide';
    }

    $scope.Table_Display_List = function(){
        $scope.DISPLAYLIST = 'on-hide';
        $scope.DISPLAYGRID = 'on-show';

        $scope.XSHIDE      = 'xs-hide';
        $scope.XSSHOW      = 'xs-show';
    }

    $scope.Table_Display_Grid = function(){
        $scope.DISPLAYLIST = 'on-show';
        $scope.DISPLAYGRID = 'on-hide';

        $scope.XSHIDE      = 'xs-show';
        $scope.XSSHOW      = 'xs-hide';
    }

    $scope.Get_Invoicing = function(){

        $scope.search.DATE_FROM = $filter('date')($scope.search.datefrom, 'yyyy-MM-dd');
        $scope.search.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd');

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'invoicing/invoicing-list', $scope.search, Global.AjaxConfig()).then(function(response){

            // set paid on search
            if($scope.search.PAIDSTATUS == 3){
      
                // unpaid
                let items = response.data.LIST;
                $scope.dataSource = items.filter((el) =>{
                    return parseFloat(el.AMOUNT) != parseFloat(el.SUBTOTAL);
                });
            }
            else if($scope.search.PAIDSTATUS == 2){

                // paid
                let items = response.data.LIST;
                $scope.dataSource = items.filter((el) =>{
                    return parseFloat(el.AMOUNT) == parseFloat(el.SUBTOTAL);
                });
            }
            else{

                // all
                $scope.dataSource = response.data.LIST;
            } 
 
            $scope.FORM.COUNT        = 0;
            $scope.FORM.TOTALAMOUNT  = 0;
            $scope.FORM.TOTALPAYMENT = 0;
            $scope.FORM.TOTALBALANCE = 0;
            angular.forEach($scope.dataSource, function(v,k){
                v.POSTED       = v.POSTED == 1? true: false;
                v.DELIVERYDATE = $filter('date')(v.DELIVERYDATE, 'MM/dd/yyyy');  
                v.STOCKOUTID   = JSON.parse(v.STOCKOUTID);
                v.ORDERID   = JSON.parse(v.ORDERID);
                v.BALANCE      = parseFloat(v.AMOUNT) - parseFloat(v.SUBTOTAL);
                v.TOTALAMOUNT  = parseFloat(v.TOTALAMOUNT);

                // check paid status if no balance
                if(v.BALANCE == 0.00){
                    v.PAID = true;
                } 
                else{
                    v.PAID = false;
                }

                // footer totals
                $scope.FORM.COUNT        = $scope.dataSource.length;
                $scope.FORM.TOTALAMOUNT += parseFloat(v.TOTALAMOUNT);

                if(v.SUBTOTAL == null){

                    $scope.GET_AMOUNT   = 0;
                    $scope.GET_SUBTOTAL = 0;
                } 
                else{
                    $scope.GET_AMOUNT   = v.AMOUNT;
                    $scope.GET_SUBTOTAL = v.SUBTOTAL;
                }

                $scope.GET_BALANCE        = parseFloat($scope.GET_AMOUNT) - parseFloat($scope.GET_SUBTOTAL);
                $scope.FORM.TOTALPAYMENT += parseFloat($scope.GET_SUBTOTAL);
                $scope.FORM.TOTALBALANCE += parseFloat($scope.GET_BALANCE);

                angular.forEach(v,function(value,key,obj){

                    if(key == 'STOCKOUTID'){
                        var i = 0;
                        angular.forEach(value,function(item){
                            if(i == 0){
                                obj['STOCKOUTID'] = item.toString();
                            }else{
                                obj['STOCKOUTID'] = obj['STOCKOUTID'] + ', ' + item.toString();
                            }
                            i++; 
                        });
                    } 
                    if(key == 'ORDERID'){
                        var i = 0;
                        angular.forEach(value,function(item){
                            if(i == 0){
                                obj['ORDERID'] = item.toString();
                            }else{
                                obj['ORDERID'] = obj['ORDERID'] + ', ' + item.toString();
                            }
                            i++; 
                        });
                    } 
                    
                })

            });

            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    $scope.Init = function(){
        PaidStatusList.Load_Paid_Status_List();
        $scope.Get_Invoicing();       
        $scope.Table_Display_Default();
        $scope.Identify_User_Category();
    }  

})