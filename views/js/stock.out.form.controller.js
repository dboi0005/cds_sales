app.controller('FormStockOutController',function ($scope, $http, $q, $filter, $routeParams, $mdDialog, $location, 
    Global, StockOutServices, UsersServices, LogServices, FileServices){

    Global.Set_Page('Stock Out | Form');

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.search_SALESREP = '';

    $scope.FORM = {
        ID: 0,
        STOCKBY: Global.Me().ID,
        STOCKDATE: new Date(),
        SALESREPID: Global.Me().isSales ? Global.Me().ID : null,
        REMARKS: '',        
        POSTED: false,
        POSTEDDATETIME: null,
        CREATEDDATETIME: new Date(),        
        DETAILS: [],
        REMOVE_DETAILS: [],
        isSubmit: false
    }


    $scope.UsersServices_List = function(){
        return UsersServices.List();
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
                    ID: v.ID,
                    SODID: v.SODID
                });
            }
        })

        $scope.FORM.DETAILS = [];

        Global.Toast('Detail Reset.');
    }


    $scope.Add_Detail = function(){

        if( $scope.FORM.SALESREPID == null){
            Global.Alert('Please select sales representative first');
            return;
        }

        $mdDialog.show({

            templateUrl: 'views/dialog_stockout_items.html',
            locals:{
                SALESREPID: $scope.FORM.SALESREPID
            },
            clickOutsideToClose: false,
            fullscreen: true,

            controller: function($scope, $mdDialog, $filter, SALESREPID, PricesServices){

                $scope.isLoading = false;
                $scope.data = [];


                $scope.Add = function(){
                    $mdDialog.hide($filter('filter')( $scope.data, {isSelect: true}, true));
                }

                $scope.Init = function(){

                    $scope.isLoading = true;
                    
                    $http.get(Global.BaseUrl('inventory/stockout/pending-orders/'+ SALESREPID), Global.AjaxConfig()).then(function(response){      

                        response.data.forEach((v)=>{
                            v.ID = parseInt(v.ID);
                            v.HEADERID = parseInt(v.HEADERID);
                            v.ORDEREDBY = parseInt(v.ORDEREDBY);
                            v.REQ_QUANTITY = parseInt(v.REQ_QUANTITY);
                            v.OUT_QUANTITY = v.OUT_QUANTITY ? parseInt(v.OUT_QUANTITY) : 0;
                            
                            if(typeof v.PODATE != 'object'){ v.PODATE = new Date(v.PODATE); }
                            if(typeof v.TARGETDELIVERY != 'object'){ v.TARGETDELIVERY = new Date(v.TARGETDELIVERY); }

                            v.AVATAR = Global.Avatar_Check(v.AVATAR);
                            v.isSelect = false;
                        })

                        $scope.data = response.data;
                        $scope.isLoading = false;  
                        
                    }, function(err){
                        Global.Alert(err);
                        $scope.isLoading = false;  
                    })
                }

                $scope.Cancel = function () {
                  $mdDialog.cancel();
                };
            },

        }).then(function (answer) {
            let noNotInclude = 0;

            answer.forEach((v)=>{                
                
                if( $scope.FORM.DETAILS.filter(v1 => v1.SODID == v.ID).length == 0 ){

                    $scope.FORM.DETAILS.push({
                        ID: null,
                        HEADERID: $scope.FORM.ID,
                        SOID: v.HEADERID,
                        SODID: v.ID,
                        QUANTITY: 1,
                        EXPIRYDATE: null,
                        REQ_QUANTITY: v.REQ_QUANTITY,  
                        OUT_QUANTITY: v.OUT_QUANTITY,
                        CUSTOMERNAME: v.CUSTOMERNAME,
                        ITEM_NAME: v.ITEM_NAME,
                        UNIT: v.UNIT,
                        CANCELLED: false
                    })              
                }
                else{
                    noNotInclude += 1;
                }
                
            })

            if( noNotInclude ){
                Global.Alert(noNotInclude + ' item(s) not included because already added');
            }


        }, function () {
           
        });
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

    $scope.Unpost_Form = function(){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .textContent('Are you sure to un-post Stock Out ID. ' + $scope.FORM.ID +'?')
        .ariaLabel('UNPOST')
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function () {

            Global.Page().isLoading = true;

            StockOutServices.Unpost($scope.FORM.ID).then(function(result1){
                
                if( result1 ){

                    $scope.FORM.POSTED = false;
                    $scope.FORM.POSTEDDATETIME = null;
                    $scope.FORM.readOnly = false;
        
                    Global.Page().isLoading = false;
                    $scope.Submit_Form();
                    Global.Toast('Unpost transaction');
                }
                else{
                    Global.Page().isLoading = false;
                }
            })

        }, function () {
           
        });
    }

    $scope.View_Report = function(){
        FileServices.View_Report(Global.BaseUrl('inventory/stockout/stockout-report/'+ $scope.FORM.ID), 'Stock-Out Report');
    }

    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('inventory/stockout/submit-form'), Global.Form_Date_String_Format($scope.FORM) , Global.httpConfig ).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{
                Global.Toast('SAVE');

                var isNew = false;

                if( $scope.FORM.ID == 0){
                    $scope.FORM.ID = parseInt(response.data.SUCCESS.ID);
                    isNew = true;
                }

                UsersServices.List().forEach((v)=>{
                    if(v.ID == $scope.FORM.SALESREPID){ 
                        $scope.FORM.SALESREPNAME = v.NAME; 
                        $scope.FORM.DESIGNATION = v.DESIGNATION; 
                        $scope.FORM.AVATAR = v.AVATAR;
                        $scope.FORM.FLCHAR = v.FLCHAR;
                    }
                    
                    if(v.ID == $scope.FORM.STOCKBY){ 
                        $scope.FORM.STOCKNAME = v.NAME; 
                        $scope.FORM.DESIGNATION1 = v.DESIGNATION; 
                        $scope.FORM.AVATAR1 = v.AVATAR;
                        $scope.FORM.FLCHAR1 = v.FLCHAR;
                    }
                })

                $scope.FORM.SOLIST = $scope.FORM.DETAILS.map((v)=>{ return v.SOID}).filter((a,b,c) => c.indexOf(a) == b);
                
                if( $scope.FORM.POSTED){

                    $scope.FORM.SOLIST.forEach((v)=>{
                        if(v){
                            LogServices.New('SO', v, Global.Me().ID, 'STOCK-OUT');   
                        }
                    })

                    LogServices.Notify('New Stock-Out', 'STOCK-OUT', $scope.FORM.ID, 'POST', Global.Me().ID, $scope.FORM.SALESREPID).then(function(result){
                        StockOutServices.Update_Data($scope.FORM);
                        $scope.Init_Form($scope.FORM.ID);
                    })

                }
                else{
                    StockOutServices.Update_Data($scope.FORM);
                    $scope.Init_Form($scope.FORM.ID);
                }
                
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

        StockOutServices.Load_Form(ID).then(function(response){
            if( response ){

                $scope.FORM = response;
                $scope.FORM.isSubmit = false;

                $scope.Privilege();
            }
            else{
                Global.Alert('Invalid Data');
                $location.url('/stockout');
            }

            Global.Page().isLoading = false;
        })
    }


    $scope.Init = function(){

        Global.Page().isLoading = true;
       
        $q.all([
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

        if( Global.Me().isAccounting || Global.Me().isSales || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/stockout');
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