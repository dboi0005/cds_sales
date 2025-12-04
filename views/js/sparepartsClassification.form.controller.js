app.controller('FormSparepartsClassificationController',function ($scope, $filter, $http, $q, $routeParams, $mdDialog, $location, 
    Global, FileServices, SparepartsClassificationServices, CustomerServices,UsersServices, PricesServices , LogServices){
    
    Global.Set_Page('Spare parts Classification | Form', '#!/spareparts-classification');

    $scope.Me = function(){
        return Global.Me();
    }


    $scope.search_CUSTOMER = '';
    $scope.search_SALESREP = '';

    $scope.FORM = {
    ID : 0,
    DESCRIPTION: null,
    CLASSIFICATION: '',
    ISACTIVE: true,
    CREATEDBY:  Global.Me().ID ,
    CREATEDDATETIME: new Date(),
    }


    //     $scope.FORM.TIMEIN.setSeconds(0);
    // $scope.FORM.TIMEIN.setMilliseconds(0);
    // $scope.FORM.TIMEOUT.setSeconds(0);
    // $scope.FORM.TIMEOUT.setMilliseconds(0);
    // $scope.FORM.TRAVELTIME.setSeconds(0);
    // $scope.FORM.TRAVELTIME.setMilliseconds(0);






    $scope.Cancel_Item = function(key, ITEM){
        if( ITEM.ID > 0 ){
            ITEM.CANCELLED = !ITEM.CANCELLED
        }
        else{
            $scope.FORM.DETAILS.splice(key, 1);
        }

        $scope.Calc_Detail();
    }




    $scope.Posted_Date = function(){
        if ($scope.FORM.POSTED) {

            $scope.FORM.POSTEDBY = Global.Me().ID;
            
            if( $scope.FORM.POSTEDDATETIME == null){
                $scope.FORM.POSTEDDATETIME = new Date();
            }
        }
        else{
            $scope.FORM.POSTEDBY = null;
            $scope.FORM.POSTEDDATETIME = null;
        }
    } 



    $scope.View_File = function(){
        FileServices.View_File($scope.FORM.UPLOAD);
    }


    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('spareparts-classification/submit-form'), $scope.FORM, Global.httpConfig ).then(function(response){

           $scope.FORM.isSubmit = false;

           console.log(response.data)

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{

                Global.Toast('SAVE');

                
                if( $scope.FORM.ID == 0){
                    $scope.FORM.ID = parseInt(response.data.SUCCESS.ID);
                }

                // MachinesServices.Update_Data($scope.FORM);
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

    $scope.Init_Form = function(ID){
        
        Global.Page().isLoading = true;

        SparepartsClassificationServices.Load_Form(ID).then(function(response){
            if( response ){

                $scope.FORM = response;
                $scope.FORM.isSubmit = false;

                $scope.Privilege();
            }
            else{
                Global.Alert('Invalid Data');
                $location.url('/spareparts-classification');
            }

            Global.Page().isLoading = false;
        })
    }


    $scope.Init = function(){

        Global.Page().isLoading = true;
       
        $q.all([
            CustomerServices.Load_List(),
            UsersServices.Load_List(),

        ]).then(function(result){           
            
            if( $routeParams.PID > 0 ){
                  
                $scope.Init_Form($routeParams.PID);
            }
            else{
                Global.Page().isLoading = false;
                $scope.Privilege();
            }            
        })        
    }

    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/spareparts-classification');
        }
        else if( Global.Me().isPurchasing || Global.Me().isAccounting  ){
            $scope.FORM.readOnly = true;
        }
        else if( Global.Me().isSales || Global.Me().isSalesManager){
            if( Global.Me().ID != $scope.FORM.ORDEREDBY ){
                Global.Alert('Sorry, you dont have privilege to view the record.');
                $location.url('/spareparts-classification');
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
        else{
            if( $scope.FORM.ID > 0 && $scope.FORM.POSTED ){
                $scope.FORM.readOnly = true;
            }
            else{
                $scope.FORM.readOnly = false;
            }
        }        
    }
})