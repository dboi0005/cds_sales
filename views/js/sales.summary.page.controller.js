app.controller('PageSalesSummaryController',function ($scope, $element, $filter, $http, $mdDialog, Global, CustomersList, MasterList){

    Global.pagetitle  = 'Sales Summary';
    $scope.FORM.H_SALESSUMMARY = true; 

    $scope.isLoading = false;
    $scope.dataSource = [];  

    $scope.FORM = {
        INVOICEQUANTITY: 0,
        PRICE: 0,
        VAT: 0,
        AMOUNT: 0,
        COUNT: 0,
        TOTAL:0
    }

    let setdate = new Date();
    let prevdate = $filter('date')( setdate.setDate(setdate.getDate() - 7), 'MM/dd/yyyy');
 
    $scope.search = {
        CUSTOMERID: 0,
        MACHINEID: 0,
        name: '', 
        datefrom: new Date(prevdate), 
        dateto: new Date(), 
        limit: 10,
        current: 1
    }

    $scope.Customers_List = function(){  
        return CustomersList.Customers_List();
    }

    $scope.Machine_List = function(){ 
        return MasterList.Machine_List();
    }

    $scope.SearchCustomer = '';
    $scope.SearchClassification = '';

    $scope.ClearSearchCustomer = function () {
        $scope.SearchCustomer = '';
    }

    $scope.ClearSearchClassification = function(){
        $scope.SearchClassification = '';
    }

    $element.find('input.dpsearch').on('keydown', function (ev) {
        ev.stopPropagation();
    })  

    $scope.Get_Sales_Summary = function(){ 

        $scope.search.DATE_FROM = $filter('date')($scope.search.datefrom, 'yyyy-MM-dd');
        $scope.search.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd');

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'salessummary/sales-summary-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            $scope.FORM.COUNT = 0;
            $scope.FORM.TOTAL = 0;
            angular.forEach($scope.dataSource, function(v,k){ 
                v.VAT    = v.VAT == 1? true: false;
                v.AMOUNT = parseFloat( v.AMOUNT );      

                $scope.FORM.COUNT  = $scope.dataSource.length;
                $scope.FORM.TOTAL += parseFloat( v.AMOUNT );
            })

            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }
    
    $scope.Init = function(){
        CustomersList.Load_Customers();
        MasterList.Load_Machines();
        $scope.Get_Sales_Summary();
    }  

})