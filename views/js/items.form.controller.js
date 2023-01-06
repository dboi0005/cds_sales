app.controller('FormItemsController',function ($scope, $http, $q, $routeParams, $location, Global, ItemsServices, MachinesServices){

    Global.Set_Page('Items | Form', '#!/items');

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.FORM = {
        ID: 0,
        ITEM_NAME: '',
        MACHINEID: null,
        DESCRIPTION: '',
        ACTIVE: false,
        isSubmit: false,
        readOnly: false  
    }


    $scope.MachinesServices_List = function(){
        return MachinesServices.List();
    }

    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('items/submit-form'), $scope.FORM , Global.httpConfig ).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{
                Global.Toast('SAVE');

                
                if( $scope.FORM.ID == 0){
                    $scope.FORM.ID = parseInt(response.data.SUCCESS.ID);
                }

                MachinesServices.List().forEach(v => {
                    if( v.ID == $scope.FORM.MACHINEID){  $scope.FORM.MACHINE_NAME = v.MACHINE_NAME;}
                });
                

                ItemsServices.Update_Data($scope.FORM);
            }         

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;  
        })
    }


    $scope.Init = function(){

        Global.Page().isLoading = true;

        $q.all([
            MachinesServices.Load_List()
        ]).then(function(result){

            if( $routeParams.PID > 0 ){
                  
                ItemsServices.Load_Form($routeParams.PID).then(function(response){
                    Global.Page().isLoading = false;

                    if( response ){
                        $scope.FORM = response;
                        $scope.FORM.isSubmit = false;  
                                             
                        $scope.Privilege();
                    }
                    else{
                        Global.Alert('Invalid Data');
                        $location.url('/items');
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

        if( Global.Me().isSales || Global.Me().isAccounting || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/items');
        }
    }

})