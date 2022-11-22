app.controller('PageDepositController',function ($scope, $filter, $http, $mdDialog, Global){

    Global.pagetitle = 'Deposit';
    $scope.FORM.H_DEPOSIT = true;

    $scope.isLoading = false;
    $scope.dataSource = [];   

    $scope.FORM = { 
        TOTALAMOUNT:0
    }

    let setdate = new Date();
    let prevdate = $filter('date')( setdate.setDate(setdate.getDate() - 7), 'MM/dd/yyyy');
    
    $scope.search = {
        name: '',  
        datefrom: new Date(prevdate), 
        dateto: new Date(),
        limit: 20,
        current: 1 
    }

    // display table icon
    $scope.Table_Display_Default = function(){
        $scope.DISPLAYGRID = 'on-hide';
    
        $scope.XSHIDE      = 'xs-show';
        $scope.XSSHOW      = 'xs-hide';
    }

    $scope.Table_Display_List = function(){
        $scope.DISPLAYLIST = 'on-hide';
        $scope.DISPLAYGRID = 'on-show';

        $scope.XSHIDE      = 'xs-hide';
        $scope.XSSHOW      = 'xs-show';
    }

    $scope.Table_Display_Grid = function(){
        $scope.DISPLAYLIST = 'on-show';
        $scope.DISPLAYGRID = 'on-hide';

        $scope.XSHIDE      = 'xs-show';
        $scope.XSSHOW      = 'xs-hide';
    } 

    $scope.Get_Deposit = function(){

        $scope.search.DATE_FROM = $filter('date')($scope.search.datefrom, 'yyyy-MM-dd');
        $scope.search.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd');

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'deposit/deposit-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;
            
            $scope.FORM.COUNT = 0;
            $scope.FORM.TOTALAMOUNT = 0;
            angular.forEach($scope.dataSource, function(v,k){
                v.DEPOSITDATE = $filter('date')(v.DEPOSITDATE, 'MM/dd/yyyy'); 
                v.CHEQUE      = v.CHEQUE == 1? true: false;
                v.POSTED      = v.POSTED == 1? true: false;
                v.AMOUNT      = parseFloat(v.AMOUNT);
                v.isDeleting  = false;

                $scope.FORM.COUNT = $scope.dataSource.length; 
                $scope.FORM.TOTALAMOUNT += parseFloat(v.AMOUNT);
            })

            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }
    
    $scope.Init = function(){
        $scope.Get_Deposit();
        $scope.Table_Display_Default();
    }  

})