app.controller('PageStockOutController',function ($scope, $filter, $http, $location, $mdDialog, Global, StockOutServices){
    
    Global.Set_Page('Stock Out');

    $scope.Me = function(){
        return Global.Me();
    }

    // set weekly date by default
    var curr  = new Date();
    var first = curr.getDate() - curr.getDay();
    var last = first + 6;

    $scope.search = { 
        dateFrom: new Date(curr.setDate(first)),
        dateTo: new Date(curr.setDate(last)),
        name: '',
    }

    $scope.summary = {
        count: 0,
        totalVat: 0,
        totalAmount: 0
    }

    $scope.Search_Form = function(){
        Global.Page().isLoading = true;

        StockOutServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;

            $scope.Summary();
        }))
    }

    $scope.Summary = function(){
        $scope.summary.count = 0;
        $scope.summary.totalVat = 0;
        $scope.summary.totalAmount = 0;
        
        StockOutServices.Data().forEach((v)=>{
            $scope.summary.count += 1;
            $scope.summary.totalVat += v.TOTALVATAMOUNT;
            $scope.summary.totalAmount += v.TOTALAMOUNT;
        })
    }

    $scope.Data = function(){
        return StockOutServices.Data();
    }

    $scope.View_Unstock_Orders = function(){
        StockOutServices.View_Unstock_Orders();
    }

    $scope.New = function(){
        $location.url('/sales-order/new');
    }

    $scope.Edit = function(INVOICE){
        $location.url('/sales-order/'+ INVOICE.ID);
    }

    $scope.Delete = function(key, ORDER){

        if( Global.Me().isAdmin || Global.Me().isSales ){

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to delete Sales Order ID ' + ORDER.ID +'?')
            .ariaLabel('Delete')
            .ok('Yes')
            .cancel('No');
    
            $mdDialog.show(confirm).then(function () {
                ORDER.isCancelling = true;
            
                StockOutServices.Delete(ORDER.ID).then(function(result){
                    ORDER.isCancelling = false;
                    
                    if(result){
                        StockOutServices.Data().splice(key, 1);
                    }            
                    
                    $scope.Summary();
                })

    
            }, function () {
    
            });        
        }
        else{
            Global.Alert('Sorry, you dont have privilege to delete.');
        }
    }


    $scope.View_File = function(ID, URL){
        FileServices.View_File(URL, '#'+ ID );
    }



    $scope.Init = function(){
       
        if( StockOutServices.Search_Data() ){ $scope.search = StockOutServices.Search_Data();  }
        
        if( StockOutServices.Data().length == 0){ $scope.Search_Form(); }
        else{
            $scope.Summary();
        }

        $scope.Privilege();
    }  

    $scope.Privilege = function(){

        if( Global.Me().isSales || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    } 
})