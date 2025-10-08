app.controller('FormUsersController',function ($scope, $mdDialog, $http, $routeParams, $location, Global, UsersServices){

    Global.Set_Page('Users | Form', '#!/users');

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.FORM = {
        ID: 0,
        NAME: '',
        FIRSTNAME: '',
        LASTNAME: '',
        DESIGNATION: '',
        USERNAME: '',
        USERLEVEL: '',
        MOBILENO: '',
        ISACTIVE: true,
        isSubmit: false,
        readOnly: false  
    }


    $scope.Userlevel_List = function(){
        return UsersServices.List_Userlevel();
    }

    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $scope.FORM.NAME = $scope.FORM.FIRSTNAME +' '+ $scope.FORM.LASTNAME;

        $http.post( Global.BaseUrl('users/submit-form'), $scope.FORM , Global.httpConfig ).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{
                Global.Toast('SAVE');
                
                if( $scope.FORM.ID == 0){
                    $scope.FORM.ID = parseInt(response.data.SUCCESS.ID);
                }

                $scope.FORM.FLCHAR = $scope.FORM.FIRSTNAME[0] + $scope.FORM.LASTNAME[0];

                UsersServices.Update_Data($scope.FORM);
            }         

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;  
        })
    }


    $scope.Init = function(){

        Global.Page().isLoading = true;

        if( $routeParams.PID > 0 ){
                
            UsersServices.Load_Form($routeParams.PID).then(function(response){
                Global.Page().isLoading = false;

                if( response ){
                    $scope.FORM = response;
                    $scope.FORM.isSubmit = false;  
                                            
                    $scope.Privilege();
                }
                else{
                    Global.Alert('Invalid Data');
                    $location.url('/users');
                }

            })
        }   
        else{
            Global.Page().isLoading = false;
            $scope.Privilege();
        }
    }


    $scope.Privilege = function(){

        if( Global.Me().isAccounting || Global.Me().isPurchasing || Global.Me().isSales || Global.Me().isSalesManager || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/users');
        }
    }
    
})