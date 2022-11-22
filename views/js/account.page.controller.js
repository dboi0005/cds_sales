app.controller('PageAccountController',function ($scope, $http, $routeParams, $location, Global, UserCategoriesList){

    Global.pagetitle = 'My Account';

    $scope.isLoading = false;
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me(); 
    }

    $scope.FORM = {
        ID: 0,
        NAME: '',
        USERNAME: '',
        USERCATEGORIESID: '',
        REMARKS: '',
        isSubmit: false    
    }

    $scope.Get_Form_Data_Account = function(ID){
        
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'account/get-form-account-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            $scope.FORM.PASSWORD = null;

            $scope.FORM.isSubmit = false;
            $scope.isLoading     = false;

            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    } 

    $scope.Submit_Form_Account = function(){
        
        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'account/submit-account',$scope.FORM, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY UPDATED');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }
   
    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Account($routeParams.PID);
        }
        else{
             Global.Edit_Set_Me(0);
        }
    }
    
})