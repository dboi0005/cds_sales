app.controller('PageCustomersController',function ($scope, $mdDialog, $location, Global, CustomerServices){

    Global.Set_Page('Clients'); 

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.search = { 
        name: '',
        isView: false
    }


    $scope.Search_Form = function(){
        Global.Page().isLoading = true;

        CustomerServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        }))
    }

    $scope.Data = function(){
        return CustomerServices.Data();
    }

    $scope.New = function(){
        $location.url('/clients/new');
    }

    $scope.Edit = function(INVOICE){
        $location.url('/clients/'+ INVOICE.ID);
    }

    $scope.Init = function(){

        if( CustomerServices.Search_Data() ){ $scope.search = CustomerServices.Search_Data();  }
        
        if( CustomerServices.Data().length == 0){ $scope.Search_Form(); }
        else{
            
        }

        $scope.Privilege();
    }

    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    }
        
})