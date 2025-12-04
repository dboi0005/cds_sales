app.controller('FormSupplierController',function ($scope, $filter, $http, $q, $routeParams, $mdDialog, $location, 
    Global, FileServices, SupplierServices,EquipmentClassificationServices, CustomerServices,UsersServices, PricesServices , LogServices){
    
    Global.Set_Page('Supplier | Form', '#!/supplier');

    $scope.Me = function(){
        return Global.Me();
    }


    $scope.search_CUSTOMER = '';
    $scope.search_SALESREP = '';

    $scope.FORM = {
    ID : 0,
    CUSTOMERID: null,
    NAME: '',
    SN: '',
    SOFTWAREVERSION: '',
    DESCRIPTION: '',
    CM: '',
    CLASSIFICATIONID:  null,
    DATEINSTALLED: null,
    CREATEDBY:  Global.Me().ID ,
    CREATEDDATETIME: new Date(),
    }


    //     $scope.FORM.TIMEIN.setSeconds(0);
    // $scope.FORM.TIMEIN.setMilliseconds(0);
    // $scope.FORM.TIMEOUT.setSeconds(0);
    // $scope.FORM.TIMEOUT.setMilliseconds(0);
    // $scope.FORM.TRAVELTIME.setSeconds(0);
    // $scope.FORM.TRAVELTIME.setMilliseconds(0);




    $scope.CustomerServices_List = function(){
 
        return CustomerServices.List();
    }

    $scope.UsersServices_List = function(){
        return UsersServices.List();
    }

    $scope.SupplierServicesClassification_List = function(){

        return EquipmentClassificationServices.List();
    }


    $scope.Load_Max_ID = function(){
        SupplierServices.getMax_ID();
    }





    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('supplier/submit-form'), Global.Form_Date_String_Format($scope.FORM) , Global.httpConfig ).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{
                Global.Toast('SAVE');

                
                if( $scope.FORM.ID == 0){
                    $scope.FORM.ID = parseInt(response.data.SUCCESS.ID);

                }

               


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

    $scope.Init_Form = function(ID){
        
        Global.Page().isLoading = true;

        SupplierServices.Load_Form(ID).then(function(response){
            if( response ){

                $scope.FORM = response;
                $scope.FORM.isSubmit = false;

                $scope.Privilege();
            }
            else{
                Global.Alert('Invalid Data');
                $location.url('/sales-order');
            }

            Global.Page().isLoading = false;
        })
    }


    $scope.Init = function(){

        Global.Page().isLoading = true;
       
        $q.all([
            EquipmentClassificationServices.Load_List(),
            CustomerServices.Load_List(),
            PricesServices.Load_List(),
        ]).then(function(result){        
                $scope.Load_Max_ID();
     
            
            if( $routeParams.PID > 0 ){
                  
            
                $scope.Init_Form($routeParams.PID);
            }
            else{
                Global.Page().isLoading = false;
                $scope.Privilege();
            }            
        })        
    }

    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/supplier');
        }
        else if( Global.Me().isPurchasing || Global.Me().isAccounting  ){
            $scope.FORM.readOnly = true;
        }
        else if( Global.Me().isSales || Global.Me().isSalesManager){
            if( Global.Me().ID != $scope.FORM.ORDEREDBY ){
                Global.Alert('Sorry, you dont have privilege to view the record.');
                $location.url('/supplier');
            }
            else{
                if( $scope.FORM.POSTED ){
                    $scope.FORM.readOnly = true;
                }
                else{
                    $scope.FORM.readOnly = false;
                }
            }
        }
        else{
            if( $scope.FORM.ID > 0 && $scope.FORM.POSTED ){
                $scope.FORM.readOnly = true;
            }
            else{
                $scope.FORM.readOnly = false;
            }
        }        
    }
})