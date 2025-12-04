app.factory('FileServices',function ($q, $http, $filter, $mdDialog, Global) {



    return {
        Add_File: function(SUBMIT_URL, isMultiple){

            return $mdDialog.show({
                templateUrl: 'views/dialog_upload_documents.html',
                locals:{
                    SUBMIT_URL: SUBMIT_URL,
                    isMultiple: isMultiple
                },
                clickOutsideToClose: false,
                escapeToClose: false,
                fullscreen: true,
                controller: function($scope,$mdDialog, SUBMIT_URL, isMultiple, Global){
                        
                    var files = [];

                    $scope.dzMethods = {};    
    
                    $scope.dzOptions = {
                        url : SUBMIT_URL,
                        paramName : 'file',
                        maxFilesize : 6,
                        parallelUploads : isMultiple ? 5 : 1,
                        acceptedFiles : 'image/*',
                        addRemoveLinks: true,
                    }
            
                    $scope.dzCallbacks = {
                        'addedfile' : function(file){
                            if( file.status == 'error' ){
                                Global.Toast('ERROR');							
                            }    
                        },
                        'success' : function(file, xhr){  
                            
                            try {
                                var newFile = JSON.parse(xhr);  
                                
                                if( isMultiple){
                                    files.push(newFile);
                                }
                                else{
                                    $mdDialog.hide(newFile);           
                                }

                                Global.Toast('Uploaded');   
                            }
                            catch(e){ 
                                Global.Alert('invalid json');
                            }           
                        },
                        'error' : function(file, xhr){    
                            Global.Alert(xhr);    
                        }
                    }        
                    
                    $scope.Init = function(){ }

                    $scope.Close = function () {

                        if( isMultiple && files.length > 0 ){
                            $mdDialog.hide(files);   
                        }
                        else{
                            $mdDialog.cancel();
                        }
                    };
                }
            })
            .then(function(answer) {
                return answer;
            }, function() {
                return null;
            });
        },
        
        View_File: function(URL, TITLE, DELETEURL){

            return $mdDialog.show({
                templateUrl: 'views/dialog_view_document.html',
                locals:{
                    URL: URL,
                    TITLE: TITLE,
                    DELETEURL: DELETEURL
                },
                clickOutsideToClose: true,
                escapeToClose: true,
                fullscreen: true,
                controller: function($scope,$mdDialog, $http, URL, TITLE, DELETEURL){

                    $scope.isDeleteAvailable = DELETEURL ? true : false;
                    
                    $scope.scale = 100;
                    $scope.scaleStyle =  $scope.scale + '%';

                    $scope.Change_Scale = function(){
                        $scope.scaleStyle = $scope.scale + '%';
                    }

                    $scope.URL = URL;
                    $scope.TITLE = TITLE ? TITLE: 'PREVIEW';

                    $scope.Delete = function(){

                        if( confirm("Are you sure to delete?") ){

                            $http.get( DELETEURL , Global.httpConfig ).then(function(response){
                    
                                if( response.data.IS_DELETED  == 1){
                                    Global.Toast('DELETED');
                                    $mdDialog.hide(true);                                                                      
                                }
                                else{
                                    Global.Alert('Something wrong. Please try again later.','System');
                                }         
                    
                            }, function(err){
                                Global.Alert(err.statusText,'System');
                            })
                        }
                    }
    
                    $scope.Close = function () {
                        $mdDialog.cancel();
                    };
                }
            })
            .then(function(answer) {
                return answer;
            }, function() {
                return null;
            });
        },

        View_Report: function(URL, TITLE){

            $mdDialog.show({
                templateUrl: 'views/dialog_view_report.html',
                locals:{
                    URL: URL,
                    TITLE: TITLE
                },
                clickOutsideToClose: true,
                escapeToClose: true,
                fullscreen: true,
                controller: function($scope,$mdDialog, $http, URL, TITLE){
                 
                    $scope.URL = URL;
                    $scope.TITLE = TITLE ? TITLE: 'PREVIEW';
    
                    $scope.Close = function () {
                        $mdDialog.cancel();
                    };
                }
            })
            .then(function(answer) { }, 
            function() { });
        }

    }
})