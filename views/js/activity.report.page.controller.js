app.controller('PageActivityReportController',function ($scope, $element, $filter, $http, $mdDialog, Global, CustomersList, SalesRepresentativeList, MasterList){

    Global.pagetitle  = 'Activity Report';
    $scope.FORM.H_ACTIVITYREPORT = true; 

    $scope.isLoading = false;
    $scope.dataSource = [];  

    let setdate = new Date();
    let prevdate = $filter('date')( setdate.setDate(setdate.getDate() - 7), 'MM/dd/yyyy');
 
    $scope.search = {
        REPID: 0,
        name: '', 
        datefrom: new Date(prevdate), 
        dateto: new Date(), 
        limit: 10,
        current: 1
    }

    $scope.FORM = {
        COUNT: 0
    }  

    $scope.Customers_List = function(){  
        return CustomersList.Customers_List();
    }

    $scope.SalesRepresentativeList = function(){        
        return SalesRepresentativeList.List();
    }

    $scope.Machine_List = function(){ 
        return MasterList.Machine_List();
    }

    $scope.SearchRep = '';
    $scope.SearchClassification = '';
 
    $scope.ClearSearchRep = function () {
        $scope.SearchRep = '';
    }

    $scope.ClearSearchClassification = function(){
        $scope.SearchClassification = '';
    }

    $element.find('input.dpsearch').on('keydown', function (ev) {
        ev.stopPropagation();
    })  

    $scope.Get_Activity_Report = function(){ 

        $scope.search.DATE_FROM = $filter('date')($scope.search.datefrom,'yyyy-MM-dd');
        $scope.search.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd');

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'activityreport/activity-report-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            $scope.FORM.DAR = 0;
            $scope.FORM.SALESCOLLECTION = 0;
            $scope.FORM.CLIENTVISIT = 0;
            $scope.FORM.ASSESSMENT = 0;
            $scope.FORM.PROPOSAL = 0;
            $scope.FORM.MAINTENANCE = 0;
            angular.forEach($scope.dataSource, function(v,k){ 
                v.CREATEDDATETIME = new Date(v.CREATEDDATETIME);
                v.REVIEW          = v.REVIEW == 1? true: false;  

                if(v.HOSPITAL != null){
                    v.HOSPITALNAME = v.HOSPITAL;
                }
                else{
                    v.HOSPITALNAME = v.MARKETINGHOSPITAL;
                }

                if(v.ACTIVITYVISITID != null){
                    v.VISIT = v.TYPEOFVISIT;
                }
                else{
                    v.VISIT = v.CLASSIFICATION;
                }

                // count on footer
                $scope.FORM.DAR = $scope.dataSource.length;

                if(v.ACTIVITYVISITID == 1 || v.CLASSIFICATIONID == 3){ 
                    $scope.FORM.SALESCOLLECTION += 1;
                }
                else if(v.ACTIVITYVISITID == 2){
                    $scope.FORM.CLIENTVISIT += 1;
                }
                else if(v.ACTIVITYVISITID == 3){
                    $scope.FORM.ASSESSMENT += 1;
                }
                else if(v.ACTIVITYVISITID == 4){
                    $scope.FORM.PROPOSAL += 1;
                }
                else if(v.ACTIVITYVISITID == 5){
                    $scope.FORM.MAINTENANCE += 1;
                }
            })

            $scope.Report_Info();
            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    $scope.Report_Info = function(){  
        $scope.CHECKEDBY   = GLOBAL_NAME;
        $scope.DATERELEASE = $filter('date')(new Date(),'MMMM dd, yyyy');

        let report_date_from = $filter('date')($scope.search.datefrom,'yyyy-MM-dd');
        let report_date_to = $filter('date')($scope.search.dateto,'yyyy-MM-dd');

        if(report_date_from == report_date_to){
            $scope.DATERESULT = $filter('date')($scope.search.datefrom,'MMMM dd, yyyy');
        }
        else{
            $scope.DATERESULT = $filter('date')($scope.search.datefrom,'MMMM dd, yyyy') +' - '+ $filter('date')($scope.search.dateto,'MMMM dd, yyyy');
        }
    }
    
    $scope.Init = function(){
        SalesRepresentativeList.Load_Sales();
        CustomersList.Load_Customers();
        MasterList.Load_Machines();
        $scope.Get_Activity_Report();
        $scope.Report_Info();
    }  
 
})