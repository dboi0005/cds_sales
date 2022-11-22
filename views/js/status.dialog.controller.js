app.controller('DialogStatusController',function ($scope, $mdDialog, $http, $routeParams, $location, Global, StatusList){

    $scope.isLoading = false; 
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me(); 
    }

    $scope.FORM = {
        ID: 0,
        HEADERID: 0,
        DATE: new Date(),
        REMARKS: '',
        isSubmit: false    
    }

    $scope.Status_List = function(){  
        return StatusList.List();
    } 

    $scope.Submit_Status = function(){
        
        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'orders/submit-status',$scope.FORM, Global.AjaxConfig()).then(function(response){
     
            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY ADD');
                location.reload();
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
        }
        else{
             Global.Edit_Set_Me(0);
        }
        StatusList.Load_Status();

        $scope.FORM.HEADERID = $scope.PASS.ID;
    }
    
})