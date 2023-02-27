app.controller('PageUnitController',function ($scope, $http, $location, Global, UnitServices){

    Global.Set_Page('Units');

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

        UnitServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        }))
    }


    $scope.Search_More = function(){
        $scope.search.ROW += $scope.search.LIMIT;
        $scope.Search_Form();
    }


    $scope.Data = function(){
        return UnitServices.Data();
    }


    $scope.New = function(){
        $location.url('/units/new');
    }


    $scope.Edit = function(ITEM){
        $location.url('/units/'+ ITEM.ID);
    }


    $scope.Delete = function(key, ITEM){

        
    }


    $scope.Init = function(){
        
        if( UnitServices.Search_Data() ){ $scope.search = UnitServices.Search_Data();  }        
        if( UnitServices.Data().length == 0){ $scope.Search_Form(); }

        $scope.Privilege();
    }  
    

    $scope.Privilege = function(){

        if( Global.Me().isSales || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    } 

})