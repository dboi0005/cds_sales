app.controller('PageAccountController',function ($scope, $http, $mdDialog, Global, FileServices){

    Global.Set_Page('Account');
    $scope.data = [];

    $scope.Me = function(){
        return Global.Me();
    }


    
    $scope.Load_Form = function(){

        Global.Page().isLoading = true;
        
        $http.post( Global.BaseUrl('account/form'), Global.httpConfig) .then( function(response) {
            
            Global.Page().isLoading = false;
            $scope.data = response.data;

            $scope.data.CREATEDDATETIME = new Date($scope.data.CREATEDDATETIME);
        }, 
        function(err){ 
            Global.Alert(err);
            Global.Page().isLoading = false;
        });   
    }



    $scope.Upload_File = function(){
        FileServices.Add_File(Global.BaseUrl('account/upload-avatar'), false).then(function(result){
            if( result ){
                Global.Me().AVATAR = Global.BaseUrl(result.UPLOAD);
            }
        });
    }

    $scope.Crop_Avatar = function(){

        $mdDialog.show({
            templateUrl: 'views/dialog_crop_avatar.html',
            clickOutsideToClose: false,
            escapeToClose: false,
            fullscreen: false,
            controller: function($scope, $mdDialog, Global){

                $scope.isLoading = false;

                var profileCrop;

                $scope.Init_Croppie = function(){
                    profileCrop = $('#crop-profile').croppie({

                        viewport: {
                            width: 150,
                            height: 150,
                            type: 'circle'
                        },
                        boundary: {
                            width: 300,
                            height: 350
                        },
                        url: Global.Me().AVATAR,
                        enableResize: false,
                        enableOrientation: true,
                        showZoomer: true,
                        enableExif: true         
                    });
                }

                $scope.Crop_Result = function(){
                
                        profileCrop.croppie('result', {
                        type: 'base64',
                        size: 'original',
                        format: 'png',
                        quality: 1,
                    }).then(function (resp) {
                        
                        $scope.isLoading = true;
                                                    
                        $http.post( Global.BaseUrl('account/submit-crop'),{ 
                            base64: resp
                        }, Global.httpConfig) .then( function(response) {
                            
                            Global.Me().AVATAR = resp;

                            Global.Toast('Cropped');
                            $scope.isLoading = false;
                        }, 
                        function(err){ 
                            $scope.isLoading = false;
                        });                             
                                
                        $scope.Close();
                    });
                }
                
                $scope.Init = function(){

                    setTimeout(function(){ $scope.Init_Croppie() }, 250)
                }

                $scope.Close = function () {
                    $mdDialog.cancel();
                };
            }
        })
        .then(function(answer) {
            
        }, function() {
            
        });
        
    }

	$scope.tempData = null; // Initialize a scope variable to store temporary data

	$scope.FlipCard = function () {
		if (!$scope.isBack) {
			$scope.tempData = angular.copy($scope.data); // Store data in tempData when flipping to the back
		}

		$scope.isBack = !$scope.isBack; // Toggle the card state

		if ($scope.isBack) {
			$scope.card = $scope.tempData; // Display tempData when isBack is true
		} else {
			$scope.card = {}; // Clear card data when flipping to the front
			$scope.tempData = null; // Clear tempData when isBack is false
		}
	};

    $scope.Change_Password = function(){

        $mdDialog.show({
            templateUrl: 'views/dialog_change_password.html',
            clickOutsideToClose: false,
            escapeToClose: false,
            fullscreen: true,
            controller: function($scope, $mdDialog, Global){

                $scope.FORM = {
                    NPASSWORD: '',
                    RPASSWORD: '',
                    isMatch: false,
                    isSubmit: false
                }


                $scope.Change_Pass = function(){                    

                    if( $scope.FORM.NPASSWORD && $scope.FORM.RPASSWORD){
                        if( $scope.FORM.NPASSWORD === $scope.FORM.RPASSWORD){
                            $scope.FORM.isMatch = true;
                        }
                        else{
                            $scope.FORM.isMatch = false;
                        }
                    }
                    else{
                        $scope.FORM.isMatch = false;
                    }
                }

                $scope.Submit_Form = function(){
                    $scope.FORM.isSubmit = true;

                    $http.post( Global.BaseUrl('account/submit-password'), $scope.FORM , Global.httpConfig ).then(function(response){

                        $scope.FORM.isSubmit = false;
            
                        if( response.data.ERROR != '' ){
                            Global.Alert(response.data.ERROR,'System');
                        }
                        else{
                            Global.Toast('CHANGED PASSWORD');
            
                            $scope.Close();
                        }         
            
                    }, function(err){
                        Global.Alert(err.statusText,'System');
                        $scope.FORM.isSubmit = false;  
                    })
                }

                $scope.Close = function () {
                    $mdDialog.cancel();
                };
            }
        })
        .then(function(answer) {
            
        }, function() {
            
        });
        
    }

    $scope.Edit_Account = function(){

        $mdDialog.show({
            templateUrl: 'views/dialog_change_account_info.html',
            locals:{
                FORM: $scope.data
            },
            clickOutsideToClose: false,
            escapeToClose: false,
            fullscreen: true,
            controller: function($scope, $mdDialog, FORM, Global){

                $scope.FORM = {
                    FIRSTNAME: FORM.FIRSTNAME,
                    LASTNAME: FORM.LASTNAME,
                    NAME: FORM.NAME,
                    USERNAME: FORM.USERNAME,
                    DESIGNATION: FORM.DESIGNATION,
                    isSubmit: false
                }
                

                $scope.Submit_Form = function(){
                    $scope.FORM.isSubmit = true;

                    $scope.FORM.NAME = $scope.FORM.FIRSTNAME +' '+ $scope.FORM.LASTNAME;

                    $http.post( Global.BaseUrl('account/submit-form'), $scope.FORM , Global.httpConfig ).then(function(response){

                        $scope.FORM.isSubmit = false;
            
                        if( response.data.ERROR != '' ){
                            Global.Alert(response.data.ERROR,'System');
                        }
                        else{
                            Global.Toast('SAVED');    
                            
                            Global.Me().FIRSTNAME = $scope.FORM.FIRSTNAME;
                            Global.Me().LASTNAME = $scope.FORM.LASTNAME;
                            Global.Me().NAME = $scope.FORM.NAME;
                            Global.Me().USERNAME = $scope.FORM.USERNAME;
                            Global.Me().DESIGNATION = $scope.FORM.DESIGNATION;

                            FORM.NAME = $scope.FORM.NAME;
                            FORM.USERNAME = $scope.FORM.USERNAME;
                            FORM.DESIGNATION = $scope.FORM.DESIGNATION;

                            $scope.Close();
                        }         
            
                    }, function(err){
                        Global.Alert(err.statusText,'System');
                        $scope.FORM.isSubmit = false;  
                    })
                }

                $scope.Close = function () {
                    $mdDialog.cancel();
                };
            }
        })
        .then(function(answer) {
            
        }, function() {
            
        });
        
    }
   
    $scope.Init = function(){

        $scope.Load_Form();
    }
    
})
