app.controller('PageInvoicingController',function ($scope, $location, $mdDialog, Global, FileServices, InvoicingServices, ReceiptServices){

    Global.Set_Page('Invoicing');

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
        status: 'ALL',
        name: '',
        isView: false
    }

    $scope.summary = {
        count: 0,
        totalVat: 0,
        totalAmount: 0,
        totalPaid: 0
    }

    $scope.Search_Form = function(){
        Global.Page().isLoading = true;

        InvoicingServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
            $scope.Summary();
        }))
    }

    $scope.Summary = function(){
        $scope.summary.count = 0;
        $scope.summary.totalVat = 0;
        $scope.summary.totalAmount = 0;
        $scope.summary.totalPaid = 0;
        
        InvoicingServices.Data().forEach((v)=>{
            $scope.summary.count += 1;
            $scope.summary.totalVat += v.TOTALVATAMOUNT;
            $scope.summary.totalAmount += v.TOTALAMOUNT;
            $scope.summary.totalPaid += v.PAIDAMOUNT;
        })
    }

    $scope.Data = function(){
        return InvoicingServices.Data();
    }

    $scope.New = function(){
        $location.url('/invoicing/new');
    }

    $scope.Edit = function(INVOICE){
        $location.url('/invoicing/'+ INVOICE.ID);
    }

    $scope.Delete = function(key, INVOICE){

        if( Global.Me().isAdmin || Global.Me().isAccounting ){

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to delete Invoice ID ' + INVOICE.ID +'?')
            .ariaLabel('Delete')
            .ok('Yes')
            .cancel('No');
    
            $mdDialog.show(confirm).then(function () {
                INVOICE.isCancelling = true;
            
                InvoicingServices.Delete(INVOICE.ID).then(function(result){
                    INVOICE.isCancelling = false;
                    
                    if(result){
                        InvoicingServices.Data().splice(key, 1);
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
        FileServices.View_File(URL, '#'+ ID);
    }

    $scope.View_OR_Logs = function(ID){
        ReceiptServices.View_Invoice_OR_Logs(ID);
    }

    $scope.View_Pending = function(){
        InvoicingServices.Preview_Pending_Order($scope.search.dateFrom, $scope.search.dateTo);
    }

    $scope.Init = function(){

       
        if( InvoicingServices.Search_Data() ){ $scope.search = InvoicingServices.Search_Data();  }
        
        if( InvoicingServices.Data().length == 0){ $scope.Search_Form(); }
        else{
            $scope.Summary();
        }

        $scope.Privilege();
    }  

    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isPurchasing || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    }

})