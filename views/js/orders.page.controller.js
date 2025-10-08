app.controller('PageOrdersController',function ($scope, $mdDialog, $location, Global, FileServices, OrdersServices){

    Global.Set_Page('Sales Order');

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
        invoiceFilter: 'ALL',
        isView: false
    }

    $scope.summary = {
        count: 0,
        totalVat: 0,
        totalAmount: 0
    }

    $scope.Search_Form = function(){
        Global.Page().isLoading = true;

        OrdersServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;

            $scope.Summary();
        }))
    }

    $scope.Summary = function(){
        $scope.summary.count = 0;
        $scope.summary.totalVat = 0;
        $scope.summary.totalAmount = 0;
        
        OrdersServices.Data().forEach((v)=>{
            $scope.summary.count += 1;
            $scope.summary.totalVat += v.TOTALVATAMOUNT;
            $scope.summary.totalAmount += v.TOTALAMOUNT;
        })
    }

    $scope.Data = function(){
        return OrdersServices.Data();
    }

    $scope.New = function(){
        $location.url('/sales-order/new');
    }

    $scope.Edit = function(INVOICE){
        $location.url('/sales-order/'+ INVOICE.ID);
    }

    $scope.Delete = function(key, ORDER){

        if( Global.Me().isAdmin || Global.Me().isSales || Global.Me().isSalesManager){

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to delete Sales Order ID ' + ORDER.ID +'?')
            .ariaLabel('Delete')
            .ok('Yes')
            .cancel('No');
    
            $mdDialog.show(confirm).then(function () {
                ORDER.isCancelling = true;
            
                OrdersServices.Delete(ORDER.ID).then(function(result){
                    ORDER.isCancelling = false;
                    
                    if(result){
                        OrdersServices.Data().splice(key, 1);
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

       
        if( OrdersServices.Search_Data() ){ $scope.search = OrdersServices.Search_Data();  }
        
        if( OrdersServices.Data().length == 0){ $scope.Search_Form(); }
        else{
            $scope.Summary();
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