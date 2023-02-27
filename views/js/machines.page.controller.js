app.controller('PageMachineController',function ($scope, $q, $location, Global, MachinesServices){

    Global.Set_Page('Classification'); 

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

        MachinesServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        }))
    }


    $scope.Search_More = function(){
        $scope.search.ROW += $scope.search.LIMIT;
        $scope.Search_Form();
    }


    $scope.Data = function(){
        return MachinesServices.Data();
    }


    $scope.New = function(){
        $location.url('/classification/new');
    }


    $scope.Edit = function(ITEM){
        $location.url('/classification/'+ ITEM.ID);
    }



    $scope.Delete = function(key, ITEM){

        
    }


    $scope.Init = function(){
        
        if( MachinesServices.Search_Data() ){ $scope.search = MachinesServices.Search_Data();  }        
        if( MachinesServices.Data().length == 0){ $scope.Search_Form(); }

        $scope.Privilege();
    }  
    

    $scope.Privilege = function(){

        if( Global.Me().isSales || Global.Me().isEngineer  || Global.Me().isLogistics){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    }

})