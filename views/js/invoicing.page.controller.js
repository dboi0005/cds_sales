app.controller('PageInvoicingController',function ($scope, $location, $mdDialog, Global, FileServices, InvoicingServices){

    Global.pagetitle = 'Invoicing';
    $scope.isLoading = false; 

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
        paidStatus: 'ALL',
        name: '',
    }

    $scope.summary = {
        count: 0,
        totalVat: 0,
        totalAmount: 0
    }

    $scope.Search_Form = function(){
        $scope.isLoading = true;

        InvoicingServices.Search($scope.search).then((function(v){
            $scope.isLoading = false;

            $scope.summary.count = 0;
            $scope.summary.totalVat = 0;
            $scope.summary.totalAmount = 0;
            
            InvoicingServices.Data().forEach((v)=>{
                $scope.summary.count += 1;
                $scope.summary.totalVat += v.TOTALVATAMOUNT;
                $scope.summary.totalAmount += v.TOTALAMOUNT;
            })
        }))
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

        if( Global.Me().isAdmin ){

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to delete Invoice No. ' + INVOICE.ID +'?')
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
                })
    
            }, function () {
    
            });        
        }
        else{
            Global.Alert('Sorry, you dont have privilege to delete.');
        }

    }


    $scope.View_File = function(ID, URL){
        FileServices.View_File(URL, 'INVOICE NO.'+ ID +' FILE');
    }


    $scope.Init = function(){
        
        if( InvoicingServices.Search_Data() ){ $scope.search = InvoicingServices.Search_Data();  }

        if( InvoicingServices.Data().length == 0){ $scope.Search_Form(); }
    }  

})