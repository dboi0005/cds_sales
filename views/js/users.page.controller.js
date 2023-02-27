app.controller('PageUsersController',function ($scope, $http, $mdDialog, $location, Global, UsersServices){

    Global.Set_Page('Users');

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.search_Class = '';

    $scope.search = { 
        name: '',
        LIMIT: 50,
        ROW: 0,
        isMore: true,
        isView: false
    }


    $scope.Search_Reset_Form = function(){
        $scope.search.ROW = 0;
        $scope.Search_Form();
    }


    $scope.Search_Form = function(){
        Global.Page().isLoading = true;

        UsersServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        }))
    }


    $scope.Search_More = function(){
        $scope.search.ROW += $scope.search.LIMIT;
        $scope.Search_Form();
    }


    $scope.Data = function(){
        return UsersServices.Data();
    }


    $scope.New = function(){
        $location.url('/users/new');
    }


    $scope.Edit = function(ITEM){
        $location.url('/users/'+ ITEM.ID);
    }




    $scope.Delete = function(key, ITEM){

        
    }

    $scope.Reset_Password = function(USER){
        var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to reset the account password of ' + USER.NAME +'?')
            .ariaLabel('Reset Password')
            .ok('Yes')
            .cancel('No');
    
        $mdDialog.show(confirm).then(function () {
            USER.isResetting = true;

            UsersServices.Reset_Password(USER.ID).then(function(result){
                USER.isResetting = false;
            })
            
        }, function () {

        });  
    }


    $scope.Init = function(){
        
        if( UsersServices.Search_Data() ){ $scope.search = UsersServices.Search_Data();  }        
        if( UsersServices.Data().length == 0){ $scope.Search_Form(); }

        $scope.Privilege();
    }  
    

    $scope.Privilege = function(){

        if( Global.Me().isAccounting || Global.Me().isPurchasing || Global.Me().isSales || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    }  
    
})