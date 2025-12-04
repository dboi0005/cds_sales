
app.controller('SupplierController',function ($scope, $mdDialog, $location, Global, FileServices, SupplierServices, FileServices){

    Global.Set_Page('Supplier');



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



    $scope.Search_Form = function(){
        Global.Page().isLoading = true;

        SupplierServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;

      
        }))
    }


    $scope.Data = function(){
        return SupplierServices.Data();
    }

    $scope.New = function(){
        $location.url('/supplier/new');
    }

    $scope.Edit = function(SUPPLIER){
        $location.url('/supplier/'+ SUPPLIER.ID);
    }

    $scope.Delete = function(key, EQUIPMENT){

        if( Global.Me().isAdmin || Global.Me().isSales || Global.Me().isSalesManager){

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to delete Equipment ID ' + EQUIPMENT.ID +'?')
            .ariaLabel('Delete')
            .ok('Yes')
            .cancel('No');
    
            $mdDialog.show(confirm).then(function () {
                EQUIPMENT.isCancelling = true;
            
                SupplierServices.Delete(EQUIPMENT.ID).then(function(result){
                    EQUIPMENT.isCancelling = false;
                    
                    if(result){
                        SupplierServices.Data().splice(key, 1);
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

       
        if( SupplierServices.Search_Data() ){ 
      
            $scope.search = SupplierServices.Search_Data();  }
        
        if( SupplierServices.Data().length == 0){ 
        
             
            $scope.Search_Form(); }


        $scope.Privilege();
    }  

    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    } 
    
})