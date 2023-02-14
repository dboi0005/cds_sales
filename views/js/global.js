
app.factory('Global',function ($mdToast, $mdDialog, $log, $http, $rootScope ) {

    var baseUrl = GLOBAL_BASEURL;
    var me = {};
    var httpConfig = {headers:{'X-Requested-With' :'XMLHttpRequest'}};
    var page = {title:'', backUrl : null, isLoading: false}

    
    //DEPRECATED
    var USER = {
        isAdmin: false
    };

    
    var NID = 0;

    function Date_String_Format(date){

        var temp = new Date();
        temp = date;

        date = temp.getFullYear() +'-'+ (temp.getMonth()+1) +'-'+ temp.getDate() +' '+ temp.getHours() +':'+ temp.getMinutes() +':'+ temp.getSeconds();
        return date;
    }

    return{
        Set_Me: function(){
            me = {
                ID: parseInt(GLOBAL_USER_ID),
                NAME: GLOBAL_NAME,
                DESIGNATION: GLOBAL_DESIGNATION,
                USERNAME: GLOBAL_USER_NAME,
                USERLEVEL: GLOBAL_USER_LEVEL,
                AVATAR: GLOBAL_AVATAR ? (GLOBAL_BASEURL + GLOBAL_AVATAR) : (GLOBAL_BASEURL + '/uploads/avatar/default.jpg'),
                UNFILTER_AVATAR: GLOBAL_AVATAR,

                isAdmin: GLOBAL_Is_Admin == 1 ? true : false,
                isAccounting: GLOBAL_Is_Accounting == 1 ? true : false,
                isPurchasing: GLOBAL_Is_Purchasing == 1 ? true : false,
                isSales: GLOBAL_Is_Sales == 1 ? true : false,
                isEngineer: GLOBAL_Is_Engineer == 1 ? true : false,
                isLogistics: GLOBAL_Is_Logistics == 1 ? true : false,
            } 

            me.AVATAR = me.AVATAR + '?v='+ (new Date()).toISOString() ;

            if( ! me.DESIGNATION ){
                me.DESIGNATION = me.USERLEVEL;
            }
        },
        Me: function(){
            return me;
        }, 

        Set_Page: function(title, backUrl){
            page.title = title;
            page.backUrl = backUrl ? backUrl : null
        },
        Page : function(){
            return page;
        },
        BaseUrl: function(url){
            if( url == undefined ) url = '';
            return baseUrl + url;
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
            if( title == undefined ) title = 'System';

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
        Avatar_Check: function(imageUrl){

            if( imageUrl != null){
                return {isValid: true, url: GLOBAL_BASEURL + imageUrl}
            }
            else{
                return {isValid: false, url: GLOBAL_BASEURL + '/uploads/avatar/default.jpg'}
            }
        },
        SignaturePad: function (ev, SIGN) { 

            return $mdDialog.show({

                templateUrl: 'views/dialog_signature_pad.html',
                locals:{
                    dataToPass : SIGN
                },
                clickOutsideToClose: true,
                fullscreen: true,
                multiple: true,
                controller: function($scope, dataToPass, $mdDialog, $http, Global){

                    $scope.signaturePad = null;

                    $scope.cancel = function(){
                        $mdDialog.cancel();
                    };

                    $scope.Set_Signature = function(){

                        var canvas = document.getElementById("dialog-signature-pad");

                        $scope.signaturePad = new SignaturePad(canvas,{
                            penColor: 'rgb(0, 0, 0)',
                            width: 300,
                            height: 180
                        });
                    }

                    $scope.Capture_Signature = function(){  

                        if( $scope.signaturePad.isEmpty() ){
                            $mdDialog.hide(null);
                        }
                        else{
                            $mdDialog.hide($scope.signaturePad.toDataURL());
                        }
                    }

                    $scope.Clear = function(){  
                        $scope.signaturePad.clear();   
                        $scope.signaturePad.penColor = $scope.colorSel ? $scope.colorSel : 'rgb(1,1,1)';    
                    }

                    $scope.Init = function(){
                        setTimeout( function(){
                            $scope.Set_Signature();
                        }, 200 ) 
                    };
                },

            })
            .then(function(answer) {
                return answer;
            },function(test){
                return false;
            });
        },
        
        Date_String_Format: function(date){            
            return Date_String_Format(date);
        },

        Form_Date_String_Format: function(FORM){
            var tForm = angular.copy(FORM);

            angular.forEach(tForm, function(v,k){
                if (Object.prototype.toString.call(v) === "[object Date]") {
                    tForm[k] = Date_String_Format(v);
                }
            })
            
            return tForm;
        },


        // ==== == deprecated
        Session_Get_Me:function(){
            return USER; 
        },
        Session_Set_Me:function(){
            if(USER.CATEGORIES == 3){ USER.isAdmin = true;  }
        },
        Edit_Get_Me:function(){
            return NID;
        },
        Edit_Set_Me:function(ID){
            NID = ID;
        },
       
        


    }
}) 