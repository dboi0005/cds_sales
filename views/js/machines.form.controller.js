app.controller('FormMachineController',function ($scope, $http, $mdDialog, $routeParams, $location, Global){

    Global.pagetitle = 'Classification | Classification Details';
    $scope.FORM.H_MACHINE = true;
 
    $scope.isLoading = false;
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();  
    }

    $scope.FORM = {
        ID: 0,
        MACHINE_NAME: '', 
        DESCRIPTION: '',  
        isSubmit: false    
    }

    $scope.Get_Form_Data_Machine = function(ID){
         
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'machine/get-form-machine-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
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

    $scope.Submit_Form_Machine = function(){
        
        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'machine/submit-machine',$scope.FORM, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/machine');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Machine($routeParams.PID);
        }
        else{
             Global.Edit_Set_Me(0);
        }

    }

})