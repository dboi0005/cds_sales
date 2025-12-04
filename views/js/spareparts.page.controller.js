
app.controller('SparepartsController',function ($scope, $mdDialog, $location, Global, FileServices, SparepartsServices, FileServices){

    Global.Set_Page('Spare Parts');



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

        SparepartsServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;

      
        }))
    }


    $scope.Data = function(){
        return SparepartsServices.Data();
    }

    $scope.New = function(){
        $location.url('/spareparts/new');
    }

    $scope.Edit = function(SPAREPART){
        
        $location.url('/spareparts/'+ SPAREPART.ID);
    }

    $scope.Delete = function(key, SPAREPART){

        if( Global.Me().isAdmin || Global.Me().isSales || Global.Me().isSalesManager){

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to delete Sparepart ID ' + SPAREPART.ID +'?')
            .ariaLabel('Delete')
            .ok('Yes')
            .cancel('No');
    
            $mdDialog.show(confirm).then(function () {
                SPAREPART.isCancelling = true;
            
                SparepartsServices.Delete(SPAREPART.ID).then(function(result){
                    SPAREPART.isCancelling = false;
                    
                    if(result){
                        SparepartsServices.Data().splice(key, 1);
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





    $scope.Init = function(){

       
        if( SparepartsServices.Search_Data() ){ 
      
            $scope.search = SparepartsServices.Search_Data();  }
        
        if( SparepartsServices.Data().length == 0){ 
        
             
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