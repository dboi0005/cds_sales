app.controller('PagePriceController',function ($scope, $q, $mdDialog, $filter, $location, Global, PricesServices, CustomerServices){

    Global.Set_Page('Prices');
 
    $scope.Me = function(){
        return Global.Me();
    }


    $scope.search_CUSTOMER = '';

    $scope.search = { 
        customerID: null,
        name: '',
        LIMIT: 100,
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

        PricesServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        }))
    }

    $scope.Search_More = function(){
        $scope.search.ROW += $scope.search.LIMIT;
        $scope.Search_Form();
    }

    $scope.Data = function(){
        return PricesServices.Data();
    }

    $scope.New = function(){
        $location.url('/prices/new');
    }

    $scope.Edit = function(PRICE){
        $location.url('/prices/'+ PRICE.ID);
    }


    $scope.CustomerServices_List = function(){

        if( Global.Me().isSales ){
            return $filter('filter')(CustomerServices.List(), {SALESREPID: Global.Me().ID}, true);
        }
        else{
            return CustomerServices.List();
        }
    }

    $scope.Delete = function(key, PRICE){

        if( Global.Me().isAdmin || Global.Me().isAccounting ){

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to delete PRICE ID ' + PRICE.ID +'?')
            .ariaLabel('Delete')
            .ok('Yes')
            .cancel('No');
    
            $mdDialog.show(confirm).then(function () {
                PRICE.isCancelling = true;
            
                PricesServices.Delete(PRICE.ID).then(function(result){
                    PRICE.isCancelling = false;
                    
                    if(result){
                        PricesServices.Data().splice(key, 1);
                    }            
                })

    
            }, function () {
    
            });        
        }
        else{
            Global.Alert('Sorry, you dont have privilege to delete.');
        }
    }


    $scope.Init = function(){
        
        $q.all([
            CustomerServices.Load_List()
        ]).then(function(result){

            if( PricesServices.Search_Data() ){ $scope.search = PricesServices.Search_Data();  }
        
            if( PricesServices.Data().length == 0){ $scope.Search_Form(); }

            $scope.Privilege();
        })
    } 
    
    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isPurchasing || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    }
})