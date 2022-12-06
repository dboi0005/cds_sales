app.factory('FileServices',function ($q, $http, $filter, $mdDialog, Global) {



    return {
        Add_File: function(SUBMIT_URL, REF_FIELD){

            $mdDialog.show({
                templateUrl: 'views/dialog_upload_documents.html',
                locals:{
                    SUBMIT_URL: SUBMIT_URL,
                    REF_FIELD: REF_FIELD
                },
                clickOutsideToClose: true,
                escapeToClose: true,
                fullscreen: false,
                controller: function($scope,$mdDialog, SUBMIT_URL, REF_FIELD, Global){
                        
                    $scope.dzMethods = {};    
    
                    $scope.dzOptions = {
                        url : SUBMIT_URL,
                        paramName : 'file',
                        maxFilesize : 6,
                        parallelUploads : 1,
                        acceptedFiles : 'application/pdf,.doc,.docx,.xls,.xlsx,.csv,image/*',
                        addRemoveLinks: true,
                    }
            
                    $scope.dzCallbacks = {
                        'addedfile' : function(file){
                            if( file.status == 'error' ){
                                Global.Toast('ERROR');							
                            }    
                        },
                        'success' : function(file, xhr){
                            
                            if( REF_FIELD.UPLOAD !== undefined ){ REF_FIELD.UPLOAD = Global.BaseUrl(xhr); }

                            Global.Toast('Uploaded');

                            $mdDialog.cancel();                       
                        },
                        'error' : function(file, xhr){    
                            Global.Alert(xhr);    
                        }
                    }        
                    
                    $scope.Init = function(){

                    }
    
                    $scope.Close = function () {
                        $mdDialog.cancel();
                    };
                }
            })
            .then(function(answer) {
              
            }, function() {
              
            });
        },
        View_File: function(URL, TITLE){
            $mdDialog.show({
                templateUrl: 'views/dialog_view_document.html',
                locals:{
                    URL: URL,
                    TITLE: TITLE
                },
                clickOutsideToClose: true,
                escapeToClose: true,
                fullscreen: true,
                controller: function($scope,$mdDialog, URL, TITLE){
                        
                    $scope.URL = URL;
                    $scope.TITLE = TITLE ? TITLE: 'PREVIEW DOCUMENT';
    
                    $scope.Close = function () {
                        $mdDialog.cancel();
                    };
                }
            })
            .then(function(answer) {
            
            }, function() {
                
            });
        }

    }
})