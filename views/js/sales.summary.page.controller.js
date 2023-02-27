app.controller('PageSalesSummaryController',function ($scope, $filter, $q, $http, Global, CustomerServices, MachinesServices){

    Global.Set_Page('Sales Summary');


    // set weekly date by default
    var curr  = new Date();
    var first = curr.getDate() - curr.getDay();
    var last = first + 6;

    $scope.search = {
        dateFrom: new Date(curr.setDate(first)),
        dateTo: new Date(curr.setDate(last)),
        customerID: null,
        machineID: null,
        name: '',
        customerName: '',
        className: '',
        isView: false
    }


    $scope.data = [];

    $scope.summary = {
        total_Amt: 0
    }

    $scope.Search_Form = function(){
   
        Global.Page().isLoading = true;
        
        $http.post( Global.BaseUrl() + 'sales/sales-summary-report', Global.Form_Date_String_Format($scope.search), Global.AjaxConfig()).then(function(response){
            
            $scope.data = [];

            response.data.forEach((v)=>{
                v.AMOUNT = v.AMOUNT != null ? parseFloat(v.AMOUNT).decimal : 0;
                v.AVATAR = Global.Avatar_Check(v.AVATAR);
                
                $scope.data.push(v);
            })

            $scope.Init_Summary();
            
            Global.Page().isLoading = false;
            $scope.search.isView = false;
            
        }, function(err){ 
            Global.Alert(err.statusText);
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        })
    }
    
    $scope.Init_Summary = function(){

        $scope.summary.total_Amt = 0;  
        
        $scope.data.forEach((v)=>{
            $scope.summary.total_Amt += v.AMOUNT;
        })
    }
    
    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }
    
    $scope.MachinesServices_List = function(){
        return MachinesServices.List();
    }

    $scope.Init = function(){
        
        Global.Page().isLoading = true;
        
        $q.all([
            CustomerServices.Load_List(),
            MachinesServices.Load_List()
        ]).then((function(result){
            
            Global.Page().isLoading = false;

            $scope.Search_Form();
            $scope.Privilege();
        }))
    }  

    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isPurchasing || Global.Me().isSales || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/error');
        }
    }

})