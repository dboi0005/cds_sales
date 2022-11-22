app.controller('PagePriceController',function ($scope, $element, $http, $mdDialog, Global, CustomersList){

    Global.pagetitle = 'Prices'; 
    $scope.FORM.H_PRICE = true;
    
    $scope.isLoading = false;
    $scope.dataSource = [];

    $scope.search = {
        name: '',
        customerid:'',
        limit: 10,
        current: 1  
    }

    $scope.FORM = {
        CUSTOMERID:''
    }

    $scope.SearchCustomer = '';

    $scope.ClearSearchCustomer = function () {
        $scope.SearchCustomer = '';
    }

    $element.find('input.dpsearch').on('keydown', function (ev) {
        ev.stopPropagation();
    }) 

    $scope.Identify_User_Category = function(){  
        
        $scope.USERCATEGORIES = GLOBAL_USER_CATEGORIES;
        if($scope.USERCATEGORIES == 2 || $scope.USERCATEGORIES == 3 ){
            $scope.CATEGORYVALUE = 1;
        }
        else{
            $scope.CATEGORYVALUE = 0;
        }
      
    } 

    // dialog pop up
    $scope.View_Main_Price = function (ev, VIEW) { 

        $mdDialog.show({

            templateUrl: 'views/dialog_view_main_price.html',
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

    };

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

    // dialog pop up
    $scope.customFullscreen = false;
    $scope.View_Add_Price = function (ev, VIEW) { 

        $mdDialog.show({

            templateUrl: 'views/dialog_view_add_price.html',
            locals:{dataToPass : VIEW},
            parent: angular.element(document.body),
            targetEvent: ev,
            clickOutsideToClose: true,
            fullscreen: $scope.customFullscreen, // Only for -xs, -sm breakpoints.

            controller: function($scope,dataToPass){
                $scope.PASS = dataToPass;

                $scope.cancel = function () {
                  $mdDialog.cancel();
                };
            },

        });

    };

    $scope.Get_Price = function(){

        $scope.search.CUSTOMERID = $scope.FORM.CUSTOMERID;
        $scope.isLoading = true;
        
        $http.post( Global.BaseUrl() + 'price/price-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            $scope.FORM.COUNT = 0;
            angular.forEach($scope.dataSource, function(v,k){
                v.ACTIVE     = v.ACTIVE == 1? true: false;
                v.VAT        = v.VAT    == 1? true: false;
                v.isDeleting = false;
                
                $scope.FORM.COUNT = $scope.dataSource.length = $scope.search.limit;

            })
            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    $scope.Get_Price_More = function(){

        $scope.hideButton = $scope.search.limit == 20;
        $scope.isLoading = true;

        $http.post( Global.BaseUrl() + 'price/price-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;
                
                $scope.FORM.COUNT = $scope.dataSource.length = $scope.search.limit += 5;

            })
            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
    }

    $scope.Delete_Price = function(key, PRICE){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to delete <strong>'+ PRICE.ITEM_NAME + '</strong> item and has a price of <strong>' + PRICE.PRICE +'</strong> from <strong>'+ PRICE.CUSTOMERNAME +'</strong>?')
        .ariaLabel('Delete Machine')
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            PRICE.isDeleting = true;
            $http.post( Global.BaseUrl() + 'price/submit-price-cancel',{ID: PRICE.ID}, Global.AjaxConfig()).then(function(response){
                
                PRICE.isDeleting = false;
                $scope.dataSource.splice(key,1);
                Global.Toast('DELETED');
    
            }, function(err){
                Global.Alert(err.statusText,'System');
                PRICE.isDeleting = false;
            })
        }, 
        function(){ 
            
        });
    }

    $scope.Customers_List = function(){         
        return CustomersList.Customers_List();
    }

    $scope.Init = function(){
        CustomersList.Load_Customers();
        $scope.Identify_User_Category();
        $scope.Get_Price();
        $scope.Table_Display_Default();
    }    
    
})