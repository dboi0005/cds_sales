app.controller('FormPriceController',function ($scope, $http, $element, $routeParams, $mdDialog, $location, Global, UnitMasterList, UnitItemsList, UnitOnItemsList, CustomersList, ItemsList, PriceTypeList){

    Global.pagetitle = 'Prices | Price Details'; 
    $scope.FORM.H_PRICE = true;
    
    $scope.isLoading = false; 
    $scope.dataSource = [];

    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();  
    } 
 
    $scope.FORM = { 
        ID: 0,
        UNITID:'',
        ITEMID:'', 
        PRICE: '',
        PRICETYPEID: '',
        COST: '',
        PERCENTMARKUP: '',
        VATINC: true, 
        VATVALUE: 12,
        VAT:0,
        AMOUNT: 0,
        REMARKS:'',
        CHECKCATEGORY:'',
        isSubmit: false      
    } 

    $scope.SearchCustomer = ''; 
    $scope.SearchItem = '';
    $scope.SearchUnit = '';
    $scope.SearchPriceType = '';

    $scope.ClearSearchCustomer = function () {
        $scope.SearchCustomer = '';
    }

    $scope.ClearSearchItem = function () {
        $scope.SearchItem = '';
    }

    $scope.ClearSearchUnit = function () {
        $scope.SearchUnit = '';
    }

    $scope.ClearSearcPriceType = function () {
        $scope.SearcPriceType = '';
    }

    $element.find('input').on('keydown', function (ev) {
        ev.stopPropagation();
    })   

    $scope.Identify_User_Category = function(){  
        $scope.USERCATEGORIES = GLOBAL_USER_CATEGORIES;
        if($scope.USERCATEGORIES == 2 || $scope.USERCATEGORIES == 3 ){
            $scope.CATEGORYVALUE = 1;
        }
        else{
            $scope.CATEGORYVALUE = 0;
        }
    }    
 
    $scope.View_Specific_Price = function (ev, VIEW) {  
        $mdDialog.show({
            templateUrl: 'views/dialog_view_specific_price.html',
            locals:{dataToPass : VIEW},
            clickOutsideToClose: true,
            fullscreen: true,
            controller: function($scope,dataToPass){

                $scope.PASS = dataToPass;
                $scope.cancel = function () {
                    $mdDialog.cancel();
                };
            }, 
        });
    }; 

    $scope.Customers_List = function(){         
        return CustomersList.Customers_List();
    }

    $scope.Items_List = function(){         
        return ItemsList.Items_List();
    }

    $scope.Price_Type_List = function(){      
        return PriceTypeList.Price_Type_List();
    }

    $scope.LinkToPrevious = function(){          
        history.back();
    }

    $scope.Calculate_Percent_Markup = function () { 

        if( $scope.FORM != null ){

            if($scope.FORM.PRICE == undefined){
            }

            // for getting percent mark up
            // (price - cost) / price x 100;
            var for_cost  = parseFloat($scope.FORM.PRICE) - parseFloat($scope.FORM.COST);
            var for_price = (for_cost / parseFloat($scope.FORM.PRICE) ) * 100 ;
            $scope.FORM.PERCENTMARKUP = parseFloat(parseFloat(for_price).toFixed(2));
        }
        else{
            console.log('Not calculated');
        }
    } 

    $scope.Get_Form_Data_Price = function(ID){  
        
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'price/get-form-price-info',{ID:ID}, Global.AjaxConfig()).then(function(response){ 
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.VAT = $scope.FORM.VAT == 1? true : false;

            $scope.FORM.PRICE         = parseFloat($scope.FORM.PRICE);
            $scope.FORM.COST          = parseFloat($scope.FORM.COST);
            $scope.FORM.PERCENTMARKUP = parseFloat($scope.FORM.PERCENTMARKUP);
            $scope.FORM.VATVALUE      = parseInt($scope.FORM.VATVALUE);

            $scope.isLoading = false;
            $scope.Get_ID_Customer_Price();

            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    // retrieve from specific customer
    // grid rows when search active
    $scope.Get_ID_Customer_Price = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'price/id-customer-price-list', {CUSTOMERID:$scope.FORM.CUSTOMERID}, Global.AjaxConfig()).then(function(response){
            $scope.FORM.DETAILS = response.data.LIST;

            angular.forEach($scope.FORM.DETAILS, function(v,k){
                v.ITEMID = parseInt(v.ITEMID);
                v.ACTIVE = v.ACTIVE == 1? true: false;
                v.VAT    = v.VAT == 1? true: false;
                v.isDeleting = false;
            })

            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }
    
    $scope.Submit_Form_Price = function(){
        
        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'price/submit-price',$scope.FORM, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                 $location.url('/price');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }

    $scope.Identify_Customer_And_Item = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'price/identify-customer-and-item', Global.AjaxConfig()).then(function(response){

            $scope.FORM.DETAILS = response.data.LIST;

            angular.forEach($scope.FORM.DETAILS, function(v,k){
                v.CUSTOMERID = parseInt(v.CUSTOMERID);
                v.ITEMID     = parseInt(v.ITEMID);

                if( $scope.FORM.ITEMID == v.ITEMID && $scope.FORM.CUSTOMERID == v.CUSTOMERID ){
                    $scope.Notification();
                    $scope.FORM.ITEMID ='';
                }
            })

            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    $scope.Notification = function(ev){
        $mdDialog.show(
            $mdDialog.alert()
            .parent(angular.element(document.querySelector('#popupContainer')))
            .clickOutsideToClose(true)
            .title('Notification')
            .textContent('You entered an existing item on a customer.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    }

    $scope.Unit_Items = function(){ 
        return UnitItemsList.List();
    }

    $scope.Init = function(){        
        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Price($routeParams.PID);
        }
        else{
             Global.Edit_Set_Me(0);
        }
        UnitMasterList.Load_Unit();
        CustomersList.Load_Customers();
        ItemsList.Load_Items();
        UnitItemsList.Load_Unit_Items();
        PriceTypeList.Load_Price_Type();

        $scope.Identify_User_Category();
    }

})