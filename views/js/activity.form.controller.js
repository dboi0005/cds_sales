app.controller('FormActivityController', function ($scope, $routeParams, $location, $http, $q, Global, FileServices, ActivityServices, CustomerServices, OtherServices ){

    Global.Set_Page('Daily Activity | Form', '#!/daily-activity');

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.search_CLIENT = '';

    $scope.FORM = {
        ID: 0,
        ACTIVITYVISITID: null,
        DATECOVERED: new Date(),
        SALESREPID: Global.Me().ID,
        CLASSIFICATIONID: null,
        TERRITORY: '',
        HOSPITALID: null,
        CLIENTNAME: '',
        CLIENTPOSITION: '',
        TELEPHONE: '',
        ACTIVITY: '',
        REMARKS: '',
        SIGNATURE: null,
        SIGNATUREDATETIME: null,
        UPLOAD: null,
        UPLOADDATETIME: null,
        POSTED: false,
        POSTEDBY: null,
        POSTEDDATETIME: null,        
        FILES: [],
        isSubmit: false,
        readOnly: false,
        isRecapture: false
    } 
 

    $scope.OtherServices_List_Visit_Type = function(){
        return OtherServices.List_Visit_Type();
    }

    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }

	
	$scope.Clear_Client = function(){
		if( $scope.FORM.ACTIVITYVISITID == 6 ){
			$scope.FORM.HOSPITALID = null;
		}
	}

    $scope.Signature_Pad = function (ev, DATA) { 
        Global.SignaturePad(ev, DATA).then((response)=>{
            $scope.FORM.SIGNATURE = response.SIGNATURE;
        });
    }

    $scope.View_File = function(key, ID, url){

        if( ID ){
            FileServices.View_File(url, null, Global.BaseUrl('activity/delete-file/' + ID) ).then(function(result){
                if( result){
                    $scope.FORM.FILES.splice(key, 1);

                    // update data list
                    ActivityServices.Data().forEach((v)=>{
                        if(v.ID == $scope.FORM.ID){
                            v.FILES = $scope.FORM.FILES;
                        }
                    })
                }
            })
        }
        else{
            FileServices.View_File(url);
        }
    }


    $scope.Upload_File = function(){
        if( $scope.FORM.ID > 0){

            FileServices.Add_File(Global.BaseUrl('activity/upload-file/'+ $scope.FORM.ID), true).then(function(result){                
                if( result ){ 
                    result.forEach((v)=>{
                        $scope.FORM.FILES.push({
                            ID: parseInt(v.ID),
                            UPLOAD : Global.BaseUrl(v.UPLOAD),
                            CANCELLED: false
                        })
                    })

                    // update data list
                    ActivityServices.Data().forEach((v)=>{
                        if(v.ID == $scope.FORM.ID){
                            v.FILES = $scope.FORM.FILES;
                        }
                    })
                }                
            })

        }
        else{
            Global.Alert('Please save first the form before uploading files');
        }
    }



    $scope.Recapture_Signature = function(){
        Global.SignaturePad(null, $scope.FORM.SIGNATURE).then(function(result){
            if( result != false ){
                $scope.FORM.SIGNATURE = result;
            }
        })
    }


    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('activity/submit-form'), $scope.FORM , Global.httpConfig ).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{
                Global.Toast('SAVE');

                
                if( $scope.FORM.ID == 0){
                    $scope.FORM.ID = parseInt(response.data.SUCCESS.ID);
                }

                CustomerServices.List().forEach((v)=>{
                    if(v.ID == $scope.FORM.HOSPITALID){ $scope.FORM.CUSTOMERNAME = v.CUSTOMERNAME; }
                })

                OtherServices.List_Visit_Type().forEach((v)=>{
                    if(v.ID == $scope.FORM.ACTIVITYVISITID){ 
                        $scope.FORM.TYPEOFVISIT = v.TYPEOFVISIT; 
                    }
                })


                $scope.FORM.SALESREPNAME = Global.Me().NAME; 
                $scope.FORM.DESIGNATION = Global.Me().DESIGNATION; 
                $scope.FORM.AVATAR = Global.Avatar_Check(Global.Me().UNFILTER_AVATAR);


                ActivityServices.Update_Data($scope.FORM);
                $scope.Privilege();
            }         

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;  
        })
    }


    $scope.Is_Read_Only = function(){
        if( $scope.FORM.POSTED || $scope.FORM.readOnly || Global.Page().isLoading){
            return true;
        }
        else{
            return false;
        }
    }


    $scope.Init = function(){

        Global.Page().isLoading = true;

        $q.all([
            CustomerServices.Load_List(),
            OtherServices.Load_List_Visit_Type()
        ]).then(function(result){

            if( $routeParams.PID > 0 ){
                  
                ActivityServices.Load_Form($routeParams.PID).then(function(response){
                    Global.Page().isLoading = false;

                    if( response ){
                        $scope.FORM = response;
                        $scope.FORM.isSubmit = false;
                        $scope.FORM.readOnly = false;
                        $scope.FORM.isRecapture = false;
                        
                       
                        $scope.Privilege();
                    }
                    else{
                        Global.Alert('Invalid Data');
                        $location.url('/daily-activity');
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

        if( Global.Me().isAdmin || Global.Me().isAccounting || Global.Me().isPurchasing || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/daily-activity');
        }
        else if( Global.Me().isSales || Global.Me().isSalesManager){

            if( Global.Me().ID != $scope.FORM.SALESREPID && $scope.FORM.SALESREPID  ){
                Global.Alert('Sorry, you dont have privilege');
                $location.url('/daily-activity');
            }
            else{
                if( $scope.FORM.POSTED ){
                    $scope.FORM.readOnly = true;
                }
                else{
                    $scope.FORM.readOnly = false;
                }
            }

        }
    }
    
})
