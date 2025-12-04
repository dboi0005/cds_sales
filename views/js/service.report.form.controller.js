app.controller('FormServiceController',function ($scope, $filter, $http, $q, $routeParams, $mdDialog, $location, 
    Global, FileServices, ServiceReportServices, CustomerServices, UsersServices, EquipmentServices , LogServices){
    
    Global.Set_Page('Service Report | Form', '#!/service-report');

    $scope.Me = function(){
        return Global.Me();
    }

    console.log($scope.Me);
    $scope.search_CUSTOMER = '';
    $scope.search_SALESREP = '';

    $scope.FORM = {
    ID : 0,
    CUSTOMERID: null,
    EQUIPMENTID: null,
    EQUIPMENTMODEL: '',
    SN: '',
    SOFTWAREVERSION: '',
    PM: '',
    CM: '',
    SERVEBYID:  Global.Me().ID ,
    TRAVELTIME: null,
    TIMEIN: null,
    TIMEOUT: null,
    MARKETING:'',
    ACTIONS: '',
    REMARKS: '',
    STATUS :'',
    CREATEDBY:  Global.Me().ID ,
    CREATEDDATETIME: new Date(),
    }


    //     $scope.FORM.TIMEIN.setSeconds(0);
    // $scope.FORM.TIMEIN.setMilliseconds(0);
    // $scope.FORM.TIMEOUT.setSeconds(0);
    // $scope.FORM.TIMEOUT.setMilliseconds(0);
    // $scope.FORM.TRAVELTIME.setSeconds(0);
    // $scope.FORM.TRAVELTIME.setMilliseconds(0);




    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }

    $scope.UsersServices_List = function(){
        return UsersServices.List();
    }

    $scope.EquipmentServices_List = function(){

        return EquipmentServices.List();
    }

    $scope.Client_Onchange = function(id){
        EquipmentServices.Load_List(id);
        $scope.FORM.SN = '';
        $scope.FORM.SOFTWAREVERSION = '';
        $scope.FORM.EQUIPMENTMODEL = null;

    }

        $scope.Equipment_OnChange  = function(id){
        //  EquipmentServices.Load_List(id);
        EquipmentServices.List().filter((v)=>{
        if(v.ID == id){
            
            $scope.FORM.SN = v.SN;
            $scope.FORM.SOFTWAREVERSION = v.SOFTWAREVERSION;
            
        }   
        });

    }


   

    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('servicereport/submit-form'), Global.Form_Date_String_Format($scope.FORM) , Global.httpConfig ).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{
                Global.Toast('SAVE');

                
                if( $scope.FORM.ID == 0){
                    $scope.FORM.ID = parseInt(response.data.SUCCESS.ID);

                    $scope.FORM.LOGSTATUS = 'PENDING';
                    LogServices.New('SO', $scope.FORM.ID, Global.Me().ID, 'PENDING', '');
                }

                CustomerServices.List().forEach((v)=>{
                    if(v.ID == $scope.FORM.CUSTOMERID){ $scope.FORM.CUSTOMERNAME = v.CUSTOMERNAME; }
                })

                // UsersServices.List().forEach((v)=>{
                //     if(v.ID == $scope.FORM.ORDEREDBY){ 
                //         $scope.FORM.SALESREPNAME = v.NAME; 
                //         $scope.FORM.DESIGNATION = v.DESIGNATION; 
                //         $scope.FORM.AVATAR = v.AVATAR;
                //         $scope.FORM.FLCHAR = v.FLCHAR;
                //     }
                // })
                
                // if( $scope.FORM.POSTED){
                //     LogServices.New('SO',$scope.FORM.ID, Global.Me().ID, 'POST ORDER').then(function(result){
                //         LogServices.Notify('New Sales Order', 'SO', $scope.FORM.ID, 'POST', Global.Me().ID, 'PURCHASING').then(function(result1){
                //             $scope.FORM.LOGSTATUS = 'POST ORDER';
                //             ServiceReportServices.Update_Data($scope.FORM);
                //             $scope.Init_Form($scope.FORM.ID);
                //         })
                //     })
                // }
                // else{
                //     alert('test')
                //     ServiceReportServices.Update_Data($scope.FORM);
                //     $scope.Init_Form($scope.FORM.ID);
                // }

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

        ServiceReportServices.Load_Form(ID).then(function(response){
            if( response ){

                $scope.FORM = response;
                $scope.FORM.isSubmit = false;

                $scope.Privilege();
            }
            else{
                Global.Alert('Invalid Data');
                $location.url('/service-report');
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
            $location.url('/service-report');
        }
        else if( Global.Me().isPurchasing || Global.Me().isAccounting  ){
            $scope.FORM.readOnly = true;
        }
        else if( Global.Me().isSales || Global.Me().isSalesManager){
            if( Global.Me().ID != $scope.FORM.ORDEREDBY ){
                Global.Alert('Sorry, you dont have privilege to view the record.');
                $location.url('/service-report');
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