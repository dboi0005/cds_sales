app.controller('FormActivityController', function ($scope, $document, $element, $mdDialog, $http, $routeParams, $location, Global, CustomersList, ActivityVisitList, ClassificationList, HospitalList, SalesRepresentativeList , UserCategoriesList){

    Global.pagetitle = 'DAR | DAR Details';
    $scope.FORM.H_ACTIVITY = true; 

    $scope.isLoading = false; 
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me(); 
    }

    $scope.FORM = {
        ID: 0,
        NAME: '',
        ACTIVITYVISITID:'',
        TERRITORY: '',
        HOSPITALID:'',
        CLIENTNAME: '',
        CLIENTPOSITION: '',
        TELEPHONE: '',
        ACTIVITY: '',
        USERNAME: '', 
        USERCATEGORIESID: '',
        REMARKS: '',
        SIGNATURE:'',
        REVIEW: false,
        POSTED: false,
        hasUPLOAD: null,
        uploadfiles:'',
        REMOVEUPLOAD:[],
        file:[],
        DAR: true,
        isSubmit: false    
    } 
 
    $scope.SearchRep = '';
    $scope.SearchHospital = '';
    $scope.SearchActivityVisit = ''; 

    $scope.ClearSearchRep = function () {
        $scope.SearchRep = '';
    } 
 
    $scope.ClearSearchHospital = function () {
        $scope.SearchHospital = '';
    }

    $scope.ClearSearchActivityVisit = function () {
        $scope.SearchActivityVisit = '';
    }

    $element.find('input').on('keydown', function (ev) {
        ev.stopPropagation();
    })  

    $scope.Usercategories_List = function(){  
        return UserCategoriesList.Usercategories_List(); 
    }

    $scope.SalesRepresentativeList = function(){        
        return SalesRepresentativeList.List();
    }

    $scope.Hospital_List = function(){         
        return HospitalList.List();
    }

    $scope.Activity_Visit_List = function(){         
        return ActivityVisitList.List();
    }

    $scope.Classification_List = function(){         
        return ClassificationList.List();
    }

    $scope.Posted_Date = function () {
        if ($scope.FORM.POSTED) {
            $scope.FORM.POSTEDDATETIME = new Date();
        }
        else{
            $scope.FORM.POSTEDDATETIME = '';
        }
    }

    $scope.SelectFile = function (e){

        var reader = new FileReader();
        reader.onload = function (e){
            $scope.PreviewImage = e.target.result;
            $scope.$apply();
        };
        reader.readAsDataURL(e.target.files[0]);
    };   

    $scope.Zoom_Activity_Image = function (ev, VIEW) { 

        $mdDialog.show({
            templateUrl: 'views/dialog_image_attachment.html',
            locals:{dataToPass : VIEW},
            clickOutsideToClose: true,
            fullscreen: true,
            controller: function($scope,dataToPass){

                $scope.PASS = dataToPass;
                $scope.cancel = function () {
                  $mdDialog.cancel();
                };
            },
        });

    };

    $scope.Get_Assessment = function (ev, FORM) { 

        $mdDialog.show({
            templateUrl: 'views/dialog_assessment.html',
            locals:{dataToPass : FORM},
            clickOutsideToClose: true,
            fullscreen: true, 
            controller: function($scope,dataToPass){

                $scope.PASS = dataToPass;
                $scope.cancel = function () {
                  $mdDialog.cancel();
                };
            },
        })
    };

    $scope.Signature_Pad = function (ev, DATA) { 
        Global.SignaturePad(ev, DATA).then((response)=>{
            $scope.FORM.SIGNATURE = response.SIGNATURE;
        });
    }

    $scope.Get_Current_User = function(){
        $scope.FORM.REPID = GLOBAL_USER_ID; 
        $scope.NAME = GLOBAL_NAME;
    }

    $scope.Get_Form_Data_Activity = function(ID){
        
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'activity/get-form-activity-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.POSTED   = $scope.FORM.POSTED == 1? true : false;
            $scope.FORM.REVIEW   = $scope.FORM.REVIEW == 1? true : false;
            $scope.FORM.POSTED = $scope.FORM.POSTED ? true : false;

            if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

                $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
            }

            if($scope.FORM.POSTEDDATETIME == null){
                $scope.FORM.POSTEDDATETIME = '';
            }
            else{
                $scope.FORM.POSTEDDATETIME = new Date($scope.FORM.POSTEDDATETIME);
            }

            $scope.FORM.DAR = true;
            $scope.FORM.hasUPLOAD = $scope.FORM.UPLOAD;
            $scope.FORM.SHOWSIGNATURE = $scope.FORM.SIGNATURE;

            $scope.FORM.isSubmit = false;
            $scope.isLoading = false;

            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    $scope.Submit_Form_Activity = function(e){

        e.preventDefault();
        $scope.FORM.isSubmit = true;
        var fd = new FormData();
        if($routeParams.PID > 0 ){
            fd.append('ID',$routeParams.PID);
        }
        fd.append('REPID',$scope.FORM.REPID);
        fd.append('ACTIVITYVISITID',$scope.FORM.ACTIVITYVISITID);
        fd.append('TERRITORY',$scope.FORM.TERRITORY);
        fd.append('HOSPITALID',$scope.FORM.HOSPITALID);
        fd.append('CLIENTNAME',$scope.FORM.CLIENTNAME);
        fd.append('CLIENTPOSITION',$scope.FORM.CLIENTPOSITION);
        fd.append('TELEPHONE',$scope.FORM.TELEPHONE);
        fd.append('ACTIVITY',$scope.FORM.ACTIVITY);
        fd.append('SIGNATURE',$scope.FORM.SIGNATURE);
        fd.append('REMARKS',$scope.FORM.REMARKS);
        fd.append('POSTED',$scope.FORM.POSTED);
        fd.append('REVIEW',$scope.FORM.REVIEW);
        fd.append('REMOVEUPLOAD',JSON.stringify($scope.FORM.REMOVEUPLOAD));
        fd.append('CANCELLED',$scope.FORM.CANCELLED);

        angular.forEach($scope.uploadfiles,function(file){
            fd.append('file[]',file);
        });

        $http.post( Global.BaseUrl() +'activity/submit-activity',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/activity');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false; 
        })
    }

    $scope.Remove_File_Upload = function(k){

        if ($scope.FORM.FILEUPLOADS[k].ID > 0) { 

            $scope.FORM.FILEUPLOADS[k].CANCELLED = !$scope.FORM.FILEUPLOADS[k].CANCELLED;

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .htmlContent('Would you like to continue remove?')
            .ariaLabel('Remove Upload')
            .ok('Yes')
            .cancel('No');

            $mdDialog.show(confirm).then(function() {

                if($scope.FORM.REMOVEUPLOAD == undefined){
                    $scope.FORM.REMOVEUPLOAD = [];
                }
                $scope.FORM.REMOVEUPLOAD.push({
                    ID: $scope.FORM.FILEUPLOADS[k].ID
                });

                $scope.FORM.FILEUPLOADS.splice(k,1);
                Global.Toast('REMOVE');
            }, 
            function(){ 
                
            });

        }
        else{ 
            $scope.FORM.FILEUPLOADS.splice(k,1); 
        }

    }

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Activity($routeParams.PID);
        }
        else{
             Global.Edit_Set_Me(0);
        }
        SalesRepresentativeList.Load_Sales();
        HospitalList.Load_Hospital();
        ActivityVisitList.Load_Activity_Visit();
        ClassificationList.Load_Classification();
        UserCategoriesList.Load_Userscategories();
        $scope.Get_Current_User();
    }
    
})