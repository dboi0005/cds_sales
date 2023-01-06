app.controller('FormPriceController',function ($scope, $http, $element, $q, $routeParams, $mdDialog, $location, Global, PricesServices, CustomerServices, ItemsServices, UnitServices){

    Global.Set_Page('Prices | Form', '#!/prices');

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.search_CUSTOMER = '';
    $scope.search_ITEMNAME = '';
    $scope.search_UNIT = '';

    $scope.FORM = { 
        ID: 0,
        CUSTOMERID: null,
        ITEMID: null,
        UNITID: null,
        COST: 0,
        PRICE: 0,
        VAT: false,
        VATVALUE: 0,
        PRICETYPEID: null,
        REMARKS: '',
        isSubmit: false,
        readOnly: false      
    } 

    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }

    $scope.ItemsServices_List = function(){
        return ItemsServices.List();
    }

    $scope.UnitServices_List = function(){
        return UnitServices.List();
    }


    $scope.Calc_Markup = function(){

        // for getting percent mark up
        // (price - cost) / price x 100;
        var for_cost  = $scope.FORM.PRICE.decimal - $scope.FORM.COST.decimal;
        var for_price = ((for_cost.decimal / $scope.FORM.PRICE.decimal) * 100).decimal;

        $scope.FORM.PERCENTMARKUP = for_price;

        if( !$scope.FORM.VAT ){ $scope.FORM.VATVALUE = 0; }

    }


    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('price/submit-form'), $scope.FORM , Global.httpConfig ).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{
                Global.Toast('SAVE');

                
                if( $scope.FORM.ID == 0){
                    $scope.FORM.ID = parseInt(response.data.SUCCESS.ID);
                }

                UnitServices.List().forEach(v => {
                    if( v.ID == $scope.FORM.UNITID){
                        $scope.FORM.CODE = v.CODE;
                        $scope.FORM.UNIT = v.UNIT;
                    }
                });
                              
                PricesServices.Update_Data($scope.FORM);
            }         

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;  
        })
    }


    $scope.Is_Read_Only = function(){
        if( $scope.FORM.POSTED || $scope.FORM.readOnly || Global.Page().isLoading){
            return true;
        }
        else{
            return false;
        }
    }


    $scope.Init = function(){        
     
        Global.Page().isLoading = true;

        $q.all([
            CustomerServices.Load_List(),
            ItemsServices.Load_List(),
            UnitServices.Load_List(),
        ]).then(function(result){

            if( $routeParams.PID > 0 ){
                  
                PricesServices.Load_Form($routeParams.PID).then(function(response){
                    Global.Page().isLoading = false;

                    if( response ){
                        $scope.FORM = response;
                        $scope.FORM.isSubmit = false;
                        $scope.FORM.readOnly = false;

                        $scope.Privilege();
                    }
                    else{
                        Global.Alert('Invalid Data');
                        $location.url('/customers');
                    }

                })
            }   
            else{
                Global.Page().isLoading = false;
                $scope.Privilege();
            }
        });
    }

    $scope.Privilege = function(){

        if( Global.Me().isPurchasing || Global.Me().isAccounting || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/items');
        }
        else if( Global.Me().isSales ){
            if( $scope.FORM.ID > 0 && Global.Me().ID != $scope.FORM.SALESREPID ){
                $scope.FORM.readOnly = true;
            }
        }
        
    }

})