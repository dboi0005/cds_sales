app.controller('PageActivityController',function ($scope, $filter, $location, $mdDialog, Global, FileServices, ActivityServices){

    Global.Set_Page('Daily Activity');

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
        LIMIT: 50,
        ROW: 0,
        isMore: true,
        isView: false
    }

    $scope.summary = {
        count: 0
    }

    $scope.Search_Form = function(){
        Global.Page().isLoading = true;

        ActivityServices.Search($scope.search).then((function(v){
            Global.Page().isLoading = false;
            $scope.search.isView = false;
            $scope.Summary();
        }))
    }

    $scope.Summary = function(){
        $scope.summary.count = 0;
        
        ActivityServices.Data().forEach((v)=>{
            $scope.summary.count += 1;            
        })
    }

    $scope.Data = function(){
        return ActivityServices.Data();
    }

    $scope.New = function(){
        $location.url('/daily-activity/new');
    }

    $scope.Edit = function(INVOICE){
        $location.url('/daily-activity/'+ INVOICE.ID);
    }

    $scope.Delete = function(key, ACTIVITY){

        if( Global.Me().isSales ){

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .textContent('Are you sure to delete ID ' + ACTIVITY.ID +'?')
            .ariaLabel('Delete')
            .ok('Yes')
            .cancel('No');
    
            $mdDialog.show(confirm).then(function () {
                ACTIVITY.isCancelling = true;
            
                ActivityServices.Delete(ACTIVITY.ID).then(function(result){
                    ACTIVITY.isCancelling = false;
                    
                    if(result){
                        ActivityServices.Data().splice(key, 1);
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

	$scope.View_Report = function(){

        FileServices.View_Report(Global.BaseUrl('activity/dar-weekly-report/'+ $filter('date')($scope.search.dateFrom, 'yyyy-M-d') +'/'+ $filter('date')($scope.search.dateTo, 'yyyy-M-d')), 'Weekly Activity Report');

    }


    $scope.Init = function(){
       
        if( ActivityServices.Search_Data() ){ $scope.search = ActivityServices.Search_Data();  }
        
        if( ActivityServices.Data().length == 0){ $scope.Search_Form(); }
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
