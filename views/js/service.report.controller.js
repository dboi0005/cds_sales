app.controller('ServiceReportController',function ($scope, $mdDialog, $location, Global, FileServices, ServiceReportServices, FileServices){

    Global.Set_Page('Service Report');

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
        // name: '',
        // invoiceFilter: 'ALL',
        isView: false
    }

    $scope.summary = {
        count: 0,
        totalVat: 0,
        totalAmount: 0
    }

    $scope.Search_Form = function(){
        Global.Page().isLoading = true;

        ServiceReportServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;

            $scope.Summary();
        }))
    }

    $scope.Summary = function(){
        $scope.summary.count = 0;
        $scope.summary.totalVat = 0;
        $scope.summary.totalAmount = 0;
        
        ServiceReportServices.Data().forEach((v)=>{
            $scope.summary.count += 1;
            $scope.summary.totalVat += v.TOTALVATAMOUNT;
            $scope.summary.totalAmount += v.TOTALAMOUNT;
        })
    }

    $scope.Data = function(){
        return ServiceReportServices.Data();
    }

    $scope.New = function(){
        $location.url('/service-report/new');
    }

    $scope.Edit = function(INVOICE){
        $location.url('/service-report/'+ INVOICE.ID);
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
            
                ServiceReportServices.Delete(ORDER.ID).then(function(result){
                    ORDER.isCancelling = false;
                    
                    if(result){
                        ServiceReportServices.Data().splice(key, 1);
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


//        $scope.Preview_Report = function(PROGRESS){
//         console.log(PROGRESS.ID)
//       FileServices.View(Global.baseUrl +'servicereport/preview_report/' + PROGRESS.ID, 'SERVICE REPORT', true);
//    }



   
	$scope.Preview_Report = function(PROGRESS){

        FileServices.View_Report(Global.BaseUrl('servicereport/preview_report/' + PROGRESS.ID, 'SERVICE REPORT', true));

    }



    $scope.Init = function(){

       
        if( ServiceReportServices.Search_Data() ){ 
      
            $scope.search = ServiceReportServices.Search_Data();  }
        
        if( ServiceReportServices.Data().length == 0){ 
        
             
            $scope.Search_Form(); }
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