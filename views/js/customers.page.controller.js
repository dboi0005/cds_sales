app.controller('PageCustomersController',function ($scope, $http, $mdDialog, Global){

    Global.pagetitle = 'Customers';
    $scope.FORM.H_CUSTOMERS = true;

    $scope.isLoading = false;
    $scope.dataSource = [];

    $scope.search = {
        name: '',
        limit: 20, 
        current: 1,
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

    $scope.View_Customer = function (ev, VIEW) { 

        $mdDialog.show({ 
            templateUrl: 'views/dialog_view_customer.html',
            locals:{dataToPass : VIEW},
            clickOutsideToClose: true,
            fullscreen: true,
            controller: function($scope,dataToPass){

                $scope.PASS = dataToPass;
                $scope.cancel = function () {
                  $mdDialog.cancel(); 
                };
            },
        });
    };

    $scope.Get_Customers = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'customers/customers-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;
            $scope.FORM.HOSPITALS = 0;
            $scope.FORM.IDENTIFIED = 0;
            $scope.FORM.EXISTING = 0;
            $scope.FORM.NEWACCOUNT = 0;
            angular.forEach($scope.dataSource, function(v,k){
                v.ACTIVE     = v.ACTIVE == 1? true: false;
                v.CLIENTID   = v.CLIENTID;
                v.isDeleting = false;

                if(v.CLIENTID == 1){
                    $scope.FORM.IDENTIFIED += 1;
                }
                else if(v.CLIENTID == 2){
                    $scope.FORM.EXISTING += 1;
                }
                else if(v.CLIENTID == 3){
                    $scope.FORM.NEWACCOUNT += 1;
                }
               
                $scope.FORM.HOSPITALS = $scope.dataSource.length;
            })

            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System'); 
            $scope.isLoading = false;
        })
    }

    $scope.Delete_Customers = function(key, CUSTOMERS){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to delete <strong>'+ CUSTOMERS.CUSTOMERNAME +'</strong> customer?')
        .ariaLabel('Delete Customer')
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            CUSTOMERS.isDeleting = true;
            $http.post( Global.BaseUrl() + 'customers/submit-customers-cancel',{ID: CUSTOMERS.ID}, Global.AjaxConfig()).then(function(response){
                
                CUSTOMERS.isDeleting = false;
                $scope.dataSource.splice(key,1);
                Global.Toast('DELETED');
    
            }, function(err){
                Global.Alert(err.statusText,'System');
                CUSTOMERS.isDeleting = false;
            })
        }, 
        function(){ 
            
        });
    }

    $scope.Init = function(){
        $scope.Get_Customers();
        $scope.Table_Display_Default();
    }
        
})