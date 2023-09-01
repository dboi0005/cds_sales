app.controller('PageBillingController',function ($scope, $q, $location, $filter, Global, CustomerServices, BillingServices, ReceiptServices, FileServices){


    Global.Set_Page('Billing');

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
        customerID: null,
        isSelectAll: false,
        customerName: '',
        isView: false
    }

    $scope.summary = {
        count: 0,
        totalAmount: 0,
        totalPaid: 0
    }


    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }

    
    $scope.Search_Form = function(){
        
        Global.Page().isLoading = true;
        $scope.search.isSelectAll = false;

        BillingServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
            $scope.Summary();
        }))
    }

    $scope.Summary = function(){
        $scope.summary.count = 0;
        $scope.summary.totalAmount = 0;
        $scope.summary.totalPaid = 0;
        
        BillingServices.Data().forEach((v)=>{
            $scope.summary.count += 1;
            $scope.summary.totalAmount += v.TOTALAMOUNT;
            $scope.summary.totalPaid += v.PAIDAMOUNT;
        })
    }

    $scope.Data = function(){
        return BillingServices.Data();
    }


    $scope.Change_SelectAll = function(){
        if( $scope.search.isSelectAll ){
            BillingServices.Data().forEach((v)=>{ 
                if( !v.ISPAID){
                    v.isSelect = true; 
                }
            })
        }
        else{
            BillingServices.Data().forEach((v)=>{ v.isSelect = false; })
        }
    }

    $scope.View_Report = function(){

        var listSI = '';
        
        BillingServices.Data().forEach((v)=>{
            if(v.isSelect ){
                listSI = listSI + v.ID  + '-';
            }
        })

        if( listSI.length > 0 ){
            FileServices.View_Report(Global.BaseUrl('billing/billing-report/'+ $scope.search.customerID +'/'+ listSI + '/'+ $filter('date')($scope.search.dateTo, 'yyyy-M-d')), 'Billing Statement');
        }
        else{
            Global.Alert('Please select Invoice No.');
        }

    }


    $scope.View_OR_Logs = function(ID){
        ReceiptServices.View_Invoice_OR_Logs(ID);
    }
    
    $scope.Init = function(){

        $q.all([
            CustomerServices.Load_List()
        ]).then(function(result){

            if( BillingServices.Search_Data() ){ $scope.search = BillingServices.Search_Data();  }
        
            if( BillingServices.Data().length == 0){ $scope.Search_Form(); }
            else{
                $scope.Summary();
            }

            $scope.Privilege();

        })
    }  


    $scope.Privilege = function(){

        if( Global.Me().isSales ||  Global.Me().isEngineer || Global.Me().isPurchasing || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    }

})