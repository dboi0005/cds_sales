app.controller('PageBillingController',function ($scope, $element, $filter, $http, $mdDialog, Global, CustomersList){

    Global.pagetitle = 'Billing';
    $scope.FORM.H_BILLING = true; 

    $scope.isLoading = false; 
    $scope.dataSource = []; 
    $scope.dataPrint = [];
    
    $scope.FORM = {
        CHECKPRINT: false,
        TOTALTHIRTY:0,
        TOTALSIXTY:0,
        TOTALNINETY:0,
        TOTALAMOUNT:0 
    }

    let setdate = new Date();
    let prevdate = $filter('date')( setdate.setDate(setdate.getDate() - 7), 'MM/dd/yyyy');

    $scope.search = { 
        CUSTOMERID: '', 
        datefrom: new Date(prevdate),
        dateto: new Date(),
        limit: 20,
        current: 1
    } 

    $scope.DATETODAY = $filter('date')( new Date() , 'MMMM dd, yyyy')

    $scope.USER = GLOBAL_NAME;

    $scope.Customers_List = function(){  
        return CustomersList.Customers_List();
    } 

    $scope.Check_Print = function(){
        if( $scope.FORM.CHECKPRINT == false){
            $scope.Get_Billing();
        }
    }

    $scope.SearchCustomer = '';

    $scope.ClearSearchCustomer = function () {
        $scope.SearchCustomer = '';
    }

    $element.find('input.dpsearch').on('keydown', function (ev) {
        ev.stopPropagation();
    })  
 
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

    $scope.Calculate_Items = function(k){
 
        $scope.FORM.TOTAL = 0;
        angular.forEach($scope.dataSource, function(v,k){

            if(v.PRINT == true ){
                $scope.FORM.TOTAL += parseFloat(v.TOTALAMOUNT);
            }

        });
    } 

    // if direct invoice
    $scope.Get_Billing = function(){

        $scope.search.DATE_FROM = $filter('date')($scope.search.datefrom, 'yyyy-MM-dd');
        $scope.search.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd'); 

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'billing/billing-list', $scope.search , Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;
            $scope.dataPrint  = response.data.LIST;     
            
            $scope.FORM.COUNT   = 0;
            $scope.FORM.TOTAL   = 0;
            $scope.FORM.TOTALTHIRTY = 0;
            $scope.FORM.TOTALSIXTY = 0;
            $scope.FORM.TOTALNINETY = 0;
            angular.forEach($scope.dataSource, function(v,k){
                v.POSTED       = v.POSTED == 1? true: false;
                v.DELIVERYDATE = $filter('date')(v.DELIVERYDATE, 'MM/dd/yyyy');
                v.TERMS        = parseInt(v.TERMS); 

                // add date from invoice date to terms
                var dt    = new Date( v.DELIVERYDATE );
                v.DUEDATE = $filter('date')( dt.setDate(dt.getDate() + v.TERMS), 'MM/dd/yyyy');

                if(v.AGEDAY < 0){
                    v.AGEDAY = 0; 
                }
                else{
                    v.AGEDAY  = v.AGEDAY;
                }

                // dues amount
                if(v.AGEDAY > 30 && v.AGEDAY < 61){
                    $scope.FORM.TOTALTHIRTY += parseFloat(v.TOTALAMOUNT);
                }
                else if(v.AGEDAY > 60 && v.AGEDAY < 91){
                    $scope.FORM.TOTALSIXTY += parseFloat(v.TOTALAMOUNT);
                }
                else if(v.AGEDAY > 90){
                    $scope.FORM.TOTALNINETY += parseFloat(v.TOTALAMOUNT);
                }
                else{}

                v.PRINT = true;
                $scope.FORM.COUNT  = $scope.dataSource.length;
                $scope.FORM.TOTAL += parseFloat(v.TOTALAMOUNT);

            });

            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    $scope.Get_User_Level = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'billing/user-level', {USERCATEGORIESID: GLOBAL_USER_CATEGORIES} , Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            $scope.USER        = GLOBAL_NAME;
            $scope.DESIGNATION = $scope.dataSource.CATEGORYNAME;

            $scope.isLoading = false;
        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }
    
    $scope.Init = function(){
        CustomersList.Load_Customers();
        $scope.Get_Billing(); 
        $scope.Table_Display_Default();
        $scope.Get_User_Level();
    }  

})