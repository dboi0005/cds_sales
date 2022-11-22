app.controller('PageSummaryController',function ($scope, $filter, $http, $mdDialog, Global){

    Global.pagetitle = 'Summary'; 
    $scope.FORM.H_SUMMARY = true;

    $scope.isLoading = false;
    $scope.dataSource = [];  

    $scope.FORM = {
        COUNT: 0,
        TOTALVAT: 0,
        AMOUNT: 0
    }

    let setdate = new Date();
    let prevdate = $filter('date')( setdate.setDate(setdate.getDate() - 7), 'MM/dd/yyyy');
 
    $scope.search = {
        name: '', 
        datefrom: new Date(prevdate), 
        dateto: new Date(), 
        limit: 10,
        current: 1
    } 

    $scope.Get_Summary = function(){

        $scope.search.DATE_FROM = $filter('date')($scope.search.datefrom, 'yyyy-MM-dd');
        $scope.search.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd');

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'summary/summary-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            $scope.FORM.COUNT       = 0;
            $scope.FORM.TOTALVAT    = 0;
            $scope.FORM.TOTALAMOUNT = 0; 

            angular.forEach($scope.dataSource, function(v,k){ 
                v.VAT             = v.VAT == 1? true: false;
                v.DELIVERYDATE    = $filter('date')(v.DELIVERYDATE, 'MM/dd/yyyy');
                v.INVOICEQUANTITY = parseInt(v.INVOICEQUANTITY);
                v.PRICE           = parseFloat(v.PRICE);
                v.VATAMOUNT       = parseFloat(v.VATAMOUNT);
                v.AMOUNT          = parseFloat(v.AMOUNT);               

                // totals
                $scope.FORM.COUNT        = $scope.dataSource.length; 
                $scope.FORM.TOTALVAT    += parseFloat(v.VATAMOUNT);
                $scope.FORM.TOTALAMOUNT += parseFloat(v.AMOUNT); 

            })

            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }
    
    $scope.Init = function(){
        $scope.Get_Summary();
    }  

})