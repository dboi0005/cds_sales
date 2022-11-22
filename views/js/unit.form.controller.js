app.controller('FormUnitController',function ($scope, $http, $mdDialog, $routeParams, $location, Global){

    Global.pagetitle = 'Unit | Unit Details';
    $scope.FORM.H_UNIT = true;

    $scope.isLoading = false;
    $scope.Edit_Me = function(){ 
        return Global.Edit_Get_Me();  
    }

    $scope.FORM = {
        ID: 0,
        UNIT: '', 
        CODE: '',
        DESCRIPTION: '',
        TOKEN: '',
        isSubmit: false     
    }

    $scope.Get_Form_Data_Unit = function(ID){
         
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'unit/get-form-unit-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0 
            $scope.FORM.ACTIVE = $scope.FORM.ACTIVE == 1? true : false;

            $scope.FORM.isSubmit = false;  
            $scope.isLoading = false;

            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    } 

    $scope.Submit_Form_Unit = function(){

        $scope.FORM.TOKEN = GLOBAL_FIREBASE_TOKEN;
        
        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'unit/submit-unit',$scope.FORM, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/unit');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Unit($routeParams.PID);
        }
        else{
             Global.Edit_Set_Me(0);
        }

    }

})