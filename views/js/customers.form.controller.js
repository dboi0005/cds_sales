app.controller('FormCustomersController',function ($scope, $mdDialog, $q, $filter, $http, $routeParams, $location, Global,
    CustomerServices, UsersServices){

    Global.Set_Page('Client | Form', '#!/clients');

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.FORM = {
        ID: 0,
        SALESREPID: Global.Me().isAdmin ? null : Global.Me().ID,
        CUSTOMERNAME: '',
        ACRONYM: '',
        TIN: '',
        ADDRESS: '',
        REPRESENTATIVE: '',
        DESIGNATION: '',
        REPMOBILENO: '',        
        DATEPROPOSAL: null,
        DATEPRESENTATION: null,
        CONTACTPERSON: '',
        MOBILENO: '',
        POSITION: '',
        EMAIL: null,
        OTHERCONTACTPERSON: '',
        OTHERMOBILENO: '',
        OTHERPOSITION: '',
        OTHEREMAIL: '',
		_refid: '',
        isSubmit: false,
        readOnly: false  
    }


    $scope.UsersServices_List = function(){
        return UsersServices.List();
    }

    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('customers/submit-form'), $scope.FORM , Global.httpConfig ).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{
                Global.Toast('SAVE');

                
                if( $scope.FORM.ID == 0){
                    $scope.FORM.ID = parseInt(response.data.SUCCESS.ID);
                }

                UsersServices.List().forEach(v => {
                    if( v.ID == $scope.FORM.SALESREPID){  
                        $scope.FORM.SALESREPNAME = v.NAME; 
                        $scope.FORM.AVATAR = v.AVATAR;
                    }
                });
                

                CustomerServices.Update_Data($scope.FORM);
            }         

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;  
        })
    }


    $scope.Init = function(){

        Global.Page().isLoading = true;

        $q.all([
            UsersServices.Load_List()
        ]).then(function(result){

            if( $routeParams.PID > 0 ){
                  
                CustomerServices.Load_Form($routeParams.PID).then(function(response){
                    Global.Page().isLoading = false;

                    if( response ){
                        $scope.FORM = response;
                        $scope.FORM.isSubmit = false;
                        $scope.FORM.readOnly = false;
                        
                        $scope.Privilege();
                    }
                    else{
                        Global.Alert('Invalid Data');
                        $location.url('/clients');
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

        if( Global.Me().isPurchasing || Global.Me().isLogistics || Global.Me().isEngineer ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/clients');
        }
        else if( Global.Me().isSales || Global.Me().isSalesManager){
            if( Global.Me().ID != $scope.FORM.SALESREPID && $scope.FORM.SALESREPID  ){
                $scope.FORM.readOnly = true;
            }
        }
    }
    
})
