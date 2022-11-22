app.controller('FormUsersController',function ($scope, $mdDialog, $http, $routeParams, $location, Global, UserCategoriesList){

    Global.pagetitle = 'Users | Users Details';
    $scope.FORM.H_USERS = true; 

    $scope.isLoading = false; 
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me(); 
    }

    $scope.FORM = {
        ID: 0,
        MOBILENO: '',
        NAME: '',
        USERNAME: '',
        USERCATEGORIESID: '',
        REMARKS: '',
        isSubmit: false    
    }

    $scope.Set_SMS_Priviledge = function(){

        // on stock out
        if($scope.FORM.USERCATEGORIESID == 1){
            $scope.FORM.MSGSTOCKOUT = true;
        }
        else{
            $scope.FORM.MSGSTOCKOUT = false;
        }

        // accounting/logistic
        if($scope.FORM.USERCATEGORIESID == 2){
            $scope.FORM.MSGSALESORDER = true;
        }
        else{
            $scope.FORM.MSGSALESORDER = false;
        }  

    } 

    $scope.Usercategories_List = function(){  
        return UserCategoriesList.Usercategories_List(); 
    }

    $scope.Get_Form_Data_Users = function(ID){
        
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'users/get-form-users-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;
            $scope.FORM.MOBILENO = $scope.FORM.MOBILENO;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.MSGSALESORDER = $scope.FORM.MSGSALESORDER == 1? true : false;
            $scope.FORM.MSGSTOCKOUT   = $scope.FORM.MSGSTOCKOUT   == 1? true : false;
            $scope.FORM.MSGINVOICING  = $scope.FORM.MSGINVOICING  == 1? true : false;
            $scope.FORM.MSGRECEIPT    = $scope.FORM.MSGRECEIPT    == 1? true : false;
            $scope.FORM.MSGPAYMENT    = $scope.FORM.MSGPAYMENT    == 1? true : false;
            $scope.FORM.MSGDEPOSIT    = $scope.FORM.MSGDEPOSIT    == 1? true : false;
            $scope.FORM.MSGACTIVITY   = $scope.FORM.MSGACTIVITY   == 1? true : false;

            $scope.FORM.isSubmit = false;
            $scope.isLoading = false;

            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    $scope.Submit_Form_Users = function(){
        
        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'users/submit-users',$scope.FORM, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/users');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System'); 
            $scope.FORM.isSubmit = false;
        })
    }
    
    $scope.Submit_Form_Reset_Pass_Users = function(){
        
        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'users/submit-reset-pass-users',$scope.FORM, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('RESET PASSWORD');
                $location.url('/users');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }

    $scope.Get_Username = function(){  

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'users/username-list', Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;
            angular.forEach($scope.dataSource, function(v,k){
                if(v.USERNAME == $scope.FORM.USERNAME){
                    $scope.Notification();
                    $scope.FORM.USERNAME = '';
                }
            })

            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false; 
        })
    }

    $scope.Notification = function(ev){
        $mdDialog.show(
            $mdDialog.alert()
            .parent(angular.element(document.querySelector('#popupContainer')))
            .clickOutsideToClose(true)
            .title('Notification')
            .textContent('Username already in exist.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    }

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Users($routeParams.PID);
        }
        else{
             Global.Edit_Set_Me(0);
        }
        UserCategoriesList.Load_Userscategories();
    }
    
})