app.controller('PageInventoryController',function ($scope, $filter, $http, $mdDialog, Global){

    Global.pagetitle = 'Inventory';
    $scope.FORM.H_INVENTORY = true; 

    $scope.isLoading = false;
    $scope.dataSource = [];  

    $scope.FORM = {
        QUANTITY: 0,
        STOCKOUTQUANTITY: 0,
        INVOICEQUANTITY: 0,
        VARIANCEQUANTITY: 0 
    }

    let setdate = new Date();
    let prevdate = $filter('date')( setdate.setDate(setdate.getDate() - 7), 'MM/dd/yyyy');
 
    $scope.search = {
        name: '', 
        datefrom: new Date(prevdate), 
        dateto: new Date(), 
        limit: 10, 
        current: 1
    }

    $scope.Get_Inventory = function(){

        $scope.search.DATE_FROM = $filter('date')($scope.search.datefrom, 'yyyy-MM-dd'); 
        $scope.search.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd');

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'inventory/inventory-list', $scope.search, Global.AjaxConfig()).then(function(response){
            
            let items = response.data.LIST;
            $scope.dataSource = items.filter((el) =>{
                return el.QUANTITY > 0 || el.STOCKOUTQUANTITY > 0 || el.INVOICEQUANTITY > 0;
            }); 

            $scope.FORM.QUANTITY = 0;
            $scope.FORM.STOCKOUTQUANTITY = 0;
            $scope.FORM.INVOICEQUANTITY = 0;
            $scope.FORM.VARIANCEQUANTITY = 0;

            angular.forEach($scope.dataSource, function(v,k){  

                if( v.QUANTITY == null ){
                    v.QUANTITY = 0;
                }
                if( v.STOCKOUTQUANTITY == null ){
                    v.STOCKOUTQUANTITY = 0;
                }
                if( v.INVOICEQUANTITY == null ){
                    v.INVOICEQUANTITY = 0;
                }

                v.POSTED           = v.POSTED == 1? true: false;
                v.QUANTITY         = parseInt( v.QUANTITY );
                v.STOCKOUTQUANTITY = parseInt( v.STOCKOUTQUANTITY );
                v.INVOICEQUANTITY  = parseInt( v.INVOICEQUANTITY );
                v.VARIANCEQUANTITY = parseInt( v.QUANTITY ) - parseInt( v.INVOICEQUANTITY );

                // total
                $scope.FORM.QUANTITY         += parseInt( v.QUANTITY );
                $scope.FORM.STOCKOUTQUANTITY += parseInt( v.STOCKOUTQUANTITY );
                $scope.FORM.INVOICEQUANTITY  += parseInt( v.INVOICEQUANTITY );
                $scope.FORM.VARIANCEQUANTITY += parseInt( v.VARIANCEQUANTITY );

            })

            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }
    
    $scope.Init = function(){
        $scope.Get_Inventory();
    }  

})