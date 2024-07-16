app.controller('FormMafController',function ($scope, $http, $q, $filter, $routeParams, $mdDialog, $location, 
    Global, MafServices, UsersServices, LogServices, CustomerServices, FileServices){

    Global.Set_Page('Marketing Assessment | Form');

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.search_SALESREP = '';

    $scope.FORM = {
        ID: 0,
        SALESREPID: Global.Me().isSales ? Global.Me().ID : null,
        ADDRESS: '',       
        OPPORTUNITY: '',       
        RAPNAME: '',       
        REMARKS: '',  
        POSTED: false,
        POSTEDBY: null,
        POSTEDDATETIME: null,     
        CREATEDDATETIME: new Date(),        
        DETAILS: [],
        REMOVE_DETAILS: [],
        isSubmit: false
    }


    $scope.UsersServices_List = function(){
        return UsersServices.List();
    }
    
    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }

    $scope.Change_SalesRep = function(){

        $scope.search_SALESREP = '';
        $scope.Remove_List();
    }

    $scope.Remove_List = function(){
        if( $scope.FORM.REMOVE_DETAILS == undefined){ $scope.FORM.REMOVE_DETAILS = []; }

        $scope.FORM.DETAILS.forEach((v)=>{
            if( v.ID > 0 ){
                $scope.FORM.REMOVE_DETAILS.push({
                    ID: v.ID
                });
            }
        })

        $scope.FORM.DETAILS = [];

        Global.Toast('Detail Reset.');
    }
    
    $scope.Change_Customer = function(){

        CustomerServices.List().forEach((v)=>{
            if( (Global.Me().isAdmin || Global.Me().isAccounting) && v.ID == $scope.FORM.CUSTOMERID ){
                $scope.FORM.SALESREPID = v.SALESREPID;
                $scope.FORM.ADDRESS = v.ADDRESS;
            }
            else if((Global.Me().isSales) && v.ID == $scope.FORM.CUSTOMERID){
                $scope.FORM.ADDRESS = v.ADDRESS;
            }
        })
        
        $scope.search_CUSTOMER = '';
        $scope.Remove_List();
    }

    $scope.Add_Detail = function(){

        $scope.FORM.DETAILS.push({
            ID: 0,
            HEADERID:  $scope.FORM.ID,
            DEPTNAME: '',
            MACHINENAME: '',
            MTYPE: '',
            SUPPLIERNAME: '',
            CREATEDDATETIME: new Date(),  
            CANCELLED: false
        })
    }

    $scope.Cancel_Item = function(key, ITEM){
        if( ITEM.ID > 0 ){
            ITEM.CANCELLED = !ITEM.CANCELLED
        }
        else{
            $scope.FORM.DETAILS.splice(key, 1);
        }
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

    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('maf/submit-form'), Global.Form_Date_String_Format($scope.FORM) , Global.httpConfig ).then(function(response){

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
                    if(v.ID == $scope.FORM.CUSTOMERID){ $scope.FORM.CUSTOMERNAME = v.CUSTOMERNAME; }
                })

                UsersServices.List().forEach((v)=>{
                    if(v.ID == $scope.FORM.SALESREPID){ 
                        $scope.FORM.SALESREPNAME = v.NAME; 
                    }
                })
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

        MafServices.Load_Form(ID).then(function(response){
            if( response ){

                $scope.FORM = response;
                $scope.FORM.isSubmit = false;

                $scope.Privilege();
            }
            else{
                Global.Alert('Invalid Data');
                $location.url('/maform');
            }

            Global.Page().isLoading = false;
        })
    }


    $scope.Init = function(){

        Global.Page().isLoading = true;
       
        $q.all([
            CustomerServices.Load_List(),
            UsersServices.Load_List()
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

        if( Global.Me().isAccounting || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/maf');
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