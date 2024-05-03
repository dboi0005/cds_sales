app.controller('PageSupportTaskController',function ($scope, $filter, $q, $http, Global, CustomerServices){

    Global.Set_Page('Support Task');


    // set weekly date by default
    var curr  = new Date();
    var first = curr.getDate() - curr.getDay();
    var last = first + 6;

	$scope.data = [];

    $scope.search = {
        dateFrom: new Date(curr.setDate(first)),
        dateTo: new Date(curr.setDate(last)),
        customerID: null,
        name: '',
        customerName: '',
        className: '',
        isView: false
    }


    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }

	$scope.Search_Form = function(){
   
        Global.Page().isLoading = true;
        
        $http.post( Global.BaseUrl() + 'support/search-task', Global.Form_Date_String_Format($scope.search), Global.AjaxConfig()).then(function(response){
            
            $scope.data = response.data;

			$scope.data.forEach(v => {
				if(typeof v.CREATEDDATETIME != 'object'){ v.CREATEDDATETIME = new Date(v.CREATEDDATETIME); }
				if(typeof v.TSTARTDATE != 'object'){ v.TSTARTDATE = new Date(v.TSTARTDATE); }
				if(typeof v.TDUEDATE != 'object'){ v.TDUEDATE = new Date(v.TDUEDATE); }
			});

            
            Global.Page().isLoading = false;
            $scope.search.isView = false;
            
        }, function(err){ 
            Global.Alert(err.statusText);
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        })
    }
    

    $scope.Init = function(){
        
        Global.Page().isLoading = true;
        
        $q.all([
            CustomerServices.Load_List()
        ]).then((function(result){
            
            Global.Page().isLoading = false;

            $scope.Search_Form();
            $scope.Privilege();
        }))
    }  

    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isPurchasing || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/error');
        }
    }


})
