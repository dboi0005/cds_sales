app.controller('PageUsercategoriesController',function ($scope, $http, $mdDialog, Global){

    Global.pagetitle = 'User Level';
    $scope.FORM.H_USERCATEGORIES = true;  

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
    $scope.View_User_Categories = function (ev, VIEW) { 

        $mdDialog.show({

            templateUrl: 'views/dialog_view_user_categories.html',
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

    $scope.Get_Usercategories = function(){

        $scope.isLoading = true;

        $http.post( Global.BaseUrl() + 'usercategories/usercategories-list', $scope.search, Global.AjaxConfig()).then(function(response){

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

    $scope.Delete_Usercategories = function(key, USERCATEGORIES){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to delete <strong>'+ USERCATEGORIES.CATEGORYNAME +'</strong> user category?')
        .ariaLabel('Delete User Category')
        .ok('Yes')  
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            USERCATEGORIES.isDeleting = true;
            $http.post( Global.BaseUrl() + 'usercategories/submit-usercategories-cancel',{ID: USERCATEGORIES.ID}, Global.AjaxConfig()).then(function(response){
                
                USERCATEGORIES.isDeleting = false;
                $scope.dataSource.splice(key,1);
                Global.Toast('DELETED');
    
            }, function(err){
                Global.Alert(err.statusText,'System');
                USERCATEGORIES.isDeleting = false;
            })
        }, 
        function(){ 
            
        });
    }

    $scope.Init = function(){
        $scope.Get_Usercategories();
        $scope.Table_Display_Default();
    }    

})