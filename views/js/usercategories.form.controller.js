app.controller('FormUsercategoriesController',function ($scope, $http, $routeParams, $location, Global){

    Global.pagetitle = 'User Level | Level Details';
    $scope.FORM.H_USERCATEGORIES = true; 

    $scope.isLoading = false;
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me(); 
    }

    $scope.FORM = {
        ID: 0,
        CATEGORYNAME: '',
        REMARKS: '',
        isSubmit: false     
    }

    $scope.Get_Form_Data_Usercategories = function(ID){
        
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'usercategories/get-form-usercategories-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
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

    $scope.Submit_Form_Usercategories = function(){
        
        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'usercategories/submit-usercategories',$scope.FORM, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/usercategories'); 
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Usercategories($routeParams.PID);
        }
        else{
             Global.Edit_Set_Me(0);
        }

    }

})