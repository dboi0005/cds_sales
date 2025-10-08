app.controller('FormMachineController',function ($scope, $http, $routeParams, $location, Global, MachinesServices){

    Global.Set_Page('Classification | Form', '#!/classification');

    $scope.FORM = {
        ID: 0,
        MACHINE_NAME: '',
        DESCRIPTION: '',
        ACTIVE: false,
        isSubmit: false,
        readOnly: false  
    }


    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('machine/submit-form'), $scope.FORM , Global.httpConfig ).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{

                Global.Toast('SAVE');

                
                if( $scope.FORM.ID == 0){
                    $scope.FORM.ID = parseInt(response.data.SUCCESS.ID);
                }

                MachinesServices.Update_Data($scope.FORM);
            }         

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;  
        })
    }


    $scope.Init = function(){

        Global.Page().isLoading = true;

        if( $routeParams.PID > 0 ){
              
            MachinesServices.Load_Form($routeParams.PID).then(function(response){
                Global.Page().isLoading = false;

                if( response ){
                    $scope.FORM = response;
                    $scope.FORM.isSubmit = false;  
                                         
                    $scope.Privilege();
                }
                else{
                    Global.Alert('Invalid Data');
                    $location.url('/classification');
                }

            })
        }   
        else{
            Global.Page().isLoading = false;
            $scope.Privilege();
        }
    }


    $scope.Privilege = function(){

        if( Global.Me().isSales || Global.Me().isSalesManager || Global.Me().isAccounting || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/classification');
        }
    }

})