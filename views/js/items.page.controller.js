app.controller('PageItemsController',function ($scope, $http, $q, $mdDialog, $location, Global, ItemsServices,SupplierServices, MachinesServices){

    Global.Set_Page('Items');

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.search_Class = '';
    $scope.search_Suppplier = '';

    $scope.search = { 
        machineID: null,
        supplierID : null,
        name: '',
        supplierName: '',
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

        ItemsServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        }))
    }


    $scope.Search_More = function(){
        $scope.search.ROW += $scope.search.LIMIT;
        $scope.Search_Form();
    }


    $scope.Data = function(){
        return ItemsServices.Data();
    }


    $scope.New = function(){
        $location.url('/items/new');
    }


    $scope.Edit = function(ITEM){
        $location.url('/items/'+ ITEM.ID);
    }


    $scope.MachineServices_List = function(){
        return MachinesServices.List();
    }


    
    $scope.SupplierServices_List = function(){
        return SupplierServices.List();
    }



    $scope.Delete = function(key, ITEM){

        
    }


    $scope.Init = function(){
        
        $q.all([
            MachinesServices.Load_List(),
            SupplierServices.Load_List()
          
        ]).then(function(result){
            if( ItemsServices.Search_Data() ){ $scope.search = ItemsServices.Search_Data();  }        
            if( ItemsServices.Data().length == 0){ $scope.Search_Form(); }

            $scope.Privilege();
        })
    }  
    
    $scope.Privilege = function(){

        if( Global.Me().isSales || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    }
    
})