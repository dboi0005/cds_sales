app.factory('Global',function ($mdToast, $mdDialog, $log, $http, $rootScope ) {

    var baseUrl = GLOBAL_BASEURL;
    var httpConfig = {headers:{'X-Requested-With' :'XMLHttpRequest'}};
    var pagetitle = '';

    var page = {title:'', activebutton : ''}

    var USER = {
        CATEGORIES: GLOBAL_USER_CATEGORIES = null?[]:JSON.parse(GLOBAL_USER_CATEGORIES),
        isAdmin: false
    };

    var NID = 0;

    return{
        Page : function(){

            return page;
        },
        
        Session_Get_Me:function(){
            return USER; 
        },
        Session_Set_Me:function(){
            if(USER.CATEGORIES == 3){ 
               USER.isAdmin = true; 
            }
        },
        Edit_Get_Me:function(){
            return NID;
        },
        Edit_Set_Me:function(ID){
            NID = ID;
        },
        BaseUrl: function(){
            return baseUrl;
        },
        AjaxConfig: function(){  
            return httpConfig;
        },
        Toast:function(msg, redirect){
            $mdToast.show(
                $mdToast.simple()
                .textContent(msg)
                .position('top right')
                .hideDelay(3000))
            .then(function() {
                $log.log('Toast dismissed.');
    
                if( redirect != undefined ){
                    location.replace(redirect);
                }
                
            }).catch(function() {
                $log.log('Toast failed or was forced to close early by another toast.');
            });
        },
        Alert: function(msg, title) {

            $mdDialog.show(
                $mdDialog.alert()
                .clickOutsideToClose(true)
                .title(title)
                .htmlContent(msg)
                .multiple(true)
                .ariaLabel('Alert Dialog')
                .ok('OK')
            )
            .then(function(answer) {

            });
        },
        SignaturePad: function (ev, SIGN) { 

            let result = $mdDialog.show({

                templateUrl: 'views/dialog_signature_pad.html',
                locals:{
                    dataToPass : SIGN
                },
                clickOutsideToClose: true,
                fullscreen: true,
                multiple: true,
                controller: function($scope, dataToPass, $mdDialog, $http, Global){

                    $scope.PASS = dataToPass;
                    $scope.SIGNATURE ='';

                    $scope.cancel = function(){
                        $mdDialog.cancel();
                    };

                    $scope.hide = function(items){
                        $mdDialog.hide(items);
                    };

                    $scope.Set_Signature = function(){
                        var canvas = document.getElementById("dialog-signature-pad");
                        $scope.signaturePad = new SignaturePad(canvas,{
                            penColor: '#000',
                            width: 300,
                            height: 190
                        });
                  
                        $scope.signaturePad.penColor = "#000";
                        $scope.signaturePad.fromDataURL($scope.SIGNATURE);
                    }

                    $scope.Capture_Signature = function(){     

                        dataToPass.SIGNATURE = $scope.signaturePad.toDataURL()               
                        if( $scope.signaturePad.isEmpty() ){

                            $scope.SIGNATURE = '';
                        }
                        else{

                            $scope.SIGNATURE = $scope.signaturePad.toDataURL();
                            $scope.hide(dataToPass);
                        }
                    }

                    $scope.Clear = function(){

                        $scope.SIGNATURE = '';    
                        $scope.signaturePad.clear();   
                        $scope.signaturePad.penColor = $scope.colorSel ? $scope.colorSel : 'rgb(1,1,1)';    
                    }

                    $scope.Init = function(){
                        setTimeout( function(){
                            $scope.Set_Signature();
                        }, 100 ) 
                    };
                },

            })
            .then(function(answer) {
              return answer;
            },function(test){
                
            });

            return result;
        }


    }
}) 