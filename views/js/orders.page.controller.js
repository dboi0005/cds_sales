app.controller('PageOrdersController',function ($scope, $filter, $http, $mdDialog, Global, OrderStatusList){

    Global.pagetitle = 'Sales Order';
    $scope.FORM.H_ORDERS = true;

    $scope.isLoading = false;
    $scope.dataSource = []; 
 
    $scope.FORM = { 
        TOTALAMOUNT:0
    } 

    let setdate = new Date();
    let prevdate = $filter('date')( setdate.setDate(setdate.getDate() - 7), 'MM/dd/yyyy');
 
    $scope.search = { 
        name:'',
        ORDERSTATUS:0,
        datefrom: new Date(prevdate), 
        dateto: new Date(),
        limit: 20,
        current: 1  
    } 

    $scope.Order_Status_List = function(){        
        return OrderStatusList.List();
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

    $scope.Get_Orders = function(){ 
      
        $scope.search.DATE_FROM = $filter('date')($scope.search.datefrom, 'yyyy-MM-dd');
        $scope.search.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd');

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'orders/orders-list', $scope.search, Global.AjaxConfig()).then(function(response){

            // set paid on search
            if($scope.search.ORDERSTATUS == 6){
      
                // draft
                let items = response.data.LIST;
                $scope.dataSource = items.filter((el) =>{
                    return parseFloat(el.POSTED) == 0;
                });
            }
            else if($scope.search.ORDERSTATUS == 5){
      
                // delivery
                let items = response.data.LIST;
                $scope.dataSource = items.filter((el) =>{
                    return parseFloat(el.STATUSID) == 5;
                });
            }
            else if($scope.search.ORDERSTATUS == 4){
  
                // pick up
                let items = response.data.LIST;
                $scope.dataSource = items.filter((el) =>{
                    return parseFloat(el.STATUSID) == 4;
                });
            }
            else if($scope.search.ORDERSTATUS == 3){
  
                // on process
                let items = response.data.LIST;
                $scope.dataSource = items.filter((el) =>{
                    return parseFloat(el.STATUSID) == 3;
                });
            }
            else if($scope.search.ORDERSTATUS == 2){
  
                // so acknowledge
                let items = response.data.LIST;
                $scope.dataSource = items.filter((el) =>{
                    return parseFloat(el.STATUSID) == 2;
                });
            }
            else if($scope.search.ORDERSTATUS == 1){
  
                // ordered
                let items = response.data.LIST;
                $scope.dataSource = items.filter((el) =>{
                    return parseFloat(el.STATUSID) == 1;
                });
            }
            else{

                // all
                $scope.dataSource = response.data.LIST;
            }

            // $scope.dataSource = response.data.LIST;
            $scope.FORM.COUNT = 0;
            $scope.FORM.TOTALAMOUNT = 0;
            angular.forEach($scope.dataSource, function(v,k){
                v.POSTED       = v.POSTED == 1? true: false;
                v.PROCESSORDER = parseInt(v.PROCESSORDER); 
                v.CLEARED      = v.TOTALSOQUANTITY == v.TOTALINVOICEQUANTITY ? true: false;
                v.TOTALAMOUNT  = parseInt(v.TOTALAMOUNT); 
                v.PODATE       = $filter('date')(v.PODATE, 'MM/dd/yyyy');
                v.isDeleting   = false;

                $scope.FORM.COUNT        = $scope.dataSource.length;
                $scope.FORM.TOTALAMOUNT += parseFloat(v.TOTALAMOUNT);

                if(v.STATUSID == 5){
                    v.STATUS = 'Delivery';
                }
                else if(v.STATUSID == 4){
                    v.STATUS = 'Pick Up';
                }
                else if(v.STATUSID == 3){
                    v.STATUS = 'On Process';
                }
                else if(v.STATUSID == 2){
                    v.STATUS = 'SO Acknowledge';
                }
                else if(v.STATUSID == 1){
                    v.STATUS = 'Ordered';
                }
                else{
                    v.STATUS = 'Draft';
                }  
            })  
 
            $scope.isFocusDemo1 = true;
            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false; 
        })
    }

    $scope.Unposted_Order = function(key, UNPOSTED){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to unpost Order ID #<strong>'+ UNPOSTED.ID +'</strong>?')
        .ariaLabel('Delete Item') 
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            UNPOSTED.isDeleting = true;
            $http.post( Global.BaseUrl() + 'orders/unposted-order',{ID: UNPOSTED.ID}, Global.AjaxConfig()).then(function(response){
                
                UNPOSTED.isDeleting = false;
                Global.Toast('UNPOSTED SUCCESSFULLY');

                location.reload();

            }, function(err){
                Global.Alert(err.statusText,'System');
                UNPOSTED.isDeleting = false;
            })

        }, 
        function(){ 
            
        });
    } 

    $scope.Delete_Orders = function(key, ORDERS){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to delete <strong>'+ ORDERS.NAME +'</strong> order?')
        .ariaLabel('Delete Orders')
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            ORDERS.isDeleting = true;
            $http.post( Global.BaseUrl() + 'orders/submit-orders-cancel',{ID: ORDERS.ID}, Global.AjaxConfig()).then(function(response){
                
                ORDERS.isDeleting = false;
                $scope.dataSource.splice(key,1);
                Global.Toast('DELETED');
    
            }, function(err){
                Global.Alert(err.statusText,'System');
                ORDERS.isDeleting = false;
            })
        }, 
        function(){ 
            
        });
    }

    $scope.Init = function(){
        $scope.Get_Orders();
        $scope.Table_Display_Default();
        OrderStatusList.Load_Order_Status_List();
    }    
    
})