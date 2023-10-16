app.controller('PageReceiptController',function ($scope, $filter, $location, $mdDialog, Global, FileServices , ReceiptServices){

    Global.Set_Page('Official Receipt');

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
        totalEwt: 0,
        totalAmount: 0,
        totalDeposited: 0
    }

    $scope.Search_Form = function(){
        Global.Page().isLoading = true;

        ReceiptServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
            $scope.Summary();
        }))
    }

    $scope.Summary = function(){
        $scope.summary.count = 0;
        $scope.summary.totalEwt = 0;
        $scope.summary.totalAmount = 0;
        $scope.summary.totalDeposited = 0;
        
        ReceiptServices.Data().forEach((v)=>{
            $scope.summary.count += 1;
            $scope.summary.totalEwt += v.TOTALEWTAMOUNT;
            $scope.summary.totalAmount += v.TOTALAMOUNT;
            $scope.summary.totalDeposited += v.TOTALDEPOSITEDAMOUNT;
        })
    }

    $scope.Data = function(){
        return ReceiptServices.Data();
    }

    $scope.New = function(){
        $location.url('/receipt/new');
    }

    $scope.Edit = function(RECEIPT){
        $location.url('/receipt/'+ RECEIPT.ID);
    }

    $scope.Deposite = function(data){
        if( Global.Me().isAdmin || Global.Me().isAccounting){
            ReceiptServices.Form_Deposite(data);
        }
        else{
            Global.Alert('Sorry, you dont have privilege to set the deposited date');
        }
    }

    $scope.Delete = function(key, RECEIPT){

        if( Global.Me().isAdmin || Global.Me().isAdmin || (Global.Me().isSales && Global.Me().ID == RECEIPT.SALESREPID) ){

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to delete OR ID. ' + RECEIPT.ID +'?')
            .ariaLabel('Delete')
            .ok('Yes')
            .cancel('No');
    
            $mdDialog.show(confirm).then(function () {
                RECEIPT.isCancelling = true;
            
                ReceiptServices.Delete(RECEIPT.ID).then(function(result){
                    RECEIPT.isCancelling = false;
                    
                    if(result){
                        ReceiptServices.Data().splice(key, 1);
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
        FileServices.View_File(URL, 'OR ID.'+ ID +' FILE');
    }


    $scope.Init = function(){
        
        if( ReceiptServices.Search_Data() ){ $scope.search = ReceiptServices.Search_Data();  }
        
        if( ReceiptServices.Data().length == 0){ $scope.Search_Form(); }
        else{
            $scope.Summary();
        }

        $scope.Privilege();
    }  


    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isPurchasing  || Global.Me().isLogistics){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    }

})