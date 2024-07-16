'use strict';

app.controller('MarkAssessment', function ($scope, $http,
   global, MeServices) {

   global.baseUrl = startUpbaseUrl;


   $scope.data = {};
   
   function Format(detail){

		detail.ID = parseInt(detail.ID);

      return detail;
	}

   
   $scope.Init = function (ID) {
      console.log(ID)
      
      $http.get( global.baseUrl + 'readonly/verify-request/' + ID , global.ajaxConfig) .then( function(response) {
         
         if(response.data == 'null'){

               location.replace(global.baseUrl + 'invalid-request');
         }
         else{

            $scope.isLoaded = true;
            
            $http.get( global.baseUrl + 'readonly/patient-record/' + response.data.HOSPITALRECORDID , global.ajaxConfig) .then( function(response1) {
               
               MeServices.Dummy_User(response1.data.hci.H_ACRONYM);
               
               $scope.data = Format(response1.data);
               
               $scope.isLoaded = false;
            }, 
            function(err){ 
               
            });
         }
         }, 
         function(err){ 
            
         });
   }
   
   
});