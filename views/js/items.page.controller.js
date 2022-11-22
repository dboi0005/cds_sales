app.controller('PageItemsController',function ($scope, $http, $mdDialog, Global){

    Global.pagetitle = 'Items';
    $scope.FORM.H_ITEMS = true;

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

    // dialog pop up
    $scope.View_Item = function (ev, VIEW) { 
 
        $mdDialog.show({

            templateUrl: 'views/dialog_view_item.html',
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

    $scope.Get_Items = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'items/items-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            $scope.FORM.COUNT = 0;
            angular.forEach($scope.dataSource, function(v,k){
                v.IMAGE = Global.BaseUrl() + v.IMAGE; 
                v.ACTIVE = v.ACTIVE == 1? true: false;
                v.isDeleting = false;

                $scope.FORM.COUNT = $scope.dataSource.length;
            })

            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }
 
    $scope.Active_Items = function(key, ACTIVEITEMS){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to set active <strong>'+ ACTIVEITEMS.ITEM_NAME +'</strong> item?')
        .ariaLabel('Active Item')
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            ACTIVEITEMS.isLoading = true;
            $http.post( Global.BaseUrl() + 'items/submit-items-active',{ID: ACTIVEITEMS.ID}, Global.AjaxConfig()).then(function(response){
                
                ACTIVEITEMS.isLoading = false;
                // $scope.dataSource.splice(key,1);
                Global.Toast('ACTIVE');
                this.location.reload();
    
            }, function(err){
                Global.Alert(err.statusText,'System');
                ACTIVEITEMS.isLoading = false;
            })
        }, 
        function(){ 
            
        });
    }

    $scope.Not_Active_Items = function(key, NOTACTIVEITEMS){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to set not active <strong>'+ NOTACTIVEITEMS.ITEM_NAME +'</strong> item?')
        .ariaLabel('Not Active Item')
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            NOTACTIVEITEMS.isLoading = true;
            $http.post( Global.BaseUrl() + 'items/submit-items-not-active',{ID: NOTACTIVEITEMS.ID}, Global.AjaxConfig()).then(function(response){
                
                NOTACTIVEITEMS.isLoading = false;
                // $scope.dataSource.splice(key,1);
                Global.Toast('NOT ACTIVE');
                this.location.reload();
            }, function(err){
                Global.Alert(err.statusText,'System');
                NOTACTIVEITEMS.isLoading = false;
            })
        }, 
        function(){ 
            
        });
    }

    $scope.Delete_Items = function(key, ITEMS){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to delete <strong>'+ ITEMS.ITEM_NAME +'</strong> item?')
        .ariaLabel('Delete Item') 
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            ITEMS.isDeleting = true;
            $http.post( Global.BaseUrl() + 'items/submit-items-cancel',{ID: ITEMS.ID}, Global.AjaxConfig()).then(function(response){
                
                ITEMS.isDeleting = false;
                $scope.dataSource.splice(key,1);
                Global.Toast('DELETED');
    
            }, function(err){
                Global.Alert(err.statusText,'System');
                ITEMS.isDeleting = false;
            })
        }, 
        function(){ 
            
        });
    }  

    $scope.Init = function(){
        $scope.Get_Items();
        $scope.Table_Display_Default();
    }    
    
})