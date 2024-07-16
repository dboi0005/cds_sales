app.controller('PageMafController',function ($scope, $filter, $http, $location, $mdDialog, Global, MafServices){
    
    Global.Set_Page('Marketing Assessment');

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
        isView: false
    }

    $scope.Search_Form = function(){
        Global.Page().isLoading = true;

        MafServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        }))
    }

    $scope.Data = function(){
        return MafServices.Data();
    }


    $scope.New = function(){
        $location.url('/maform/new');
    }

    $scope.Edit = function(INVOICE){
        $location.url('/maform/'+ INVOICE.ID);
    }

    $scope.Delete = function(key, MAF){

        if( Global.Me().isAdmin || Global.Me().isPurchasing ){

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to delete: ' + MAF.ID +'?')
            .ariaLabel('Delete')
            .ok('Yes')
            .cancel('No');
    
            $mdDialog.show(confirm).then(function () {
                MAF.isCancelling = true;
            
                MafServices.Delete(MAF.ID).then(function(result){
                    MAF.isCancelling = false;
                    
                    if(result){
                        MafServices.Data().splice(key, 1);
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
        FileServices.View_File(URL, '#'+ ID );
    }
    
    $scope.Init = function(){
       
        if( MafServices.Search_Data() ){ $scope.search = MafServices.Search_Data();  }
        
        if( MafServices.Data().length == 0){ $scope.Search_Form(); }
        else{
            $scope.Summary();
        }

        $scope.Privilege();
    }  

    $scope.Privilege = function(){

        if( Global.isAccounting || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/dashboard');
        }
    } 
})