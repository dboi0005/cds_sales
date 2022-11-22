app.controller('PageUsersController',function ($scope, $http, $mdDialog, Global){

    Global.pagetitle = 'Users';
    $scope.FORM.H_USERS = true;
 
    $scope.isLoading = false;
    $scope.dataSource = [];

    $scope.search = {
        name: '',
        limit: 20,
        current: 1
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
    $scope.View_User = function (ev, VIEW) { 

        $mdDialog.show({ 

            templateUrl: 'views/dialog_view_user.html',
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

    $scope.Get_Users= function(){ 

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'users/users-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            $scope.FORM.COUNT = 0;
            angular.forEach($scope.dataSource, function(v,k){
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

    $scope.Reset_Password_Users = function(key, RESETPASS){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure you want to reset <strong>'+ RESETPASS.USERNAME +'</strong> password?')
        .ariaLabel('Reset Password Users')
        .ok('Yes')  
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            $scope.isLoading = true;
            $http.post( Global.BaseUrl() + 'users/submit-reset-pass-users',{ID: RESETPASS.ID}, Global.AjaxConfig()).then(function(response){
                
                $scope.isLoading = false;
                Global.Toast('RESET PASSWORD');
    
            }, function(err){
                Global.Alert(err.statusText,'System');
                $scope.isLoading = false;
            })
        }, 
        function(){ 
            
        });
    }

    $scope.Delete_Users = function(key, USERS){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to delete <strong>'+ USERS.USERNAME +'</strong> user?')
        .ariaLabel('Delete Users')
        .ok('Yes')  
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            USERS.isDeleting = true;
            $http.post( Global.BaseUrl() + 'users/submit-users-cancel',{ID: USERS.ID}, Global.AjaxConfig()).then(function(response){
                
                USERS.isDeleting = false;
                $scope.dataSource.splice(key,1);
                Global.Toast('DELETED');
    
            }, function(err){
                Global.Alert(err.statusText,'System');
                USERS.isDeleting = false;
            })
        }, 
        function(){ 
            
        });
    }

    $scope.Init = function(){
        $scope.Get_Users();
        $scope.Table_Display_Default();
    }    
    
})