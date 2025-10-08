app.controller('FormOrdersController',function ($scope, $filter, $http, $q, $routeParams, $mdDialog, $location, 
    Global, FileServices, OrdersServices, CustomerServices, UsersServices, PricesServices , LogServices){
    
    Global.Set_Page('Sales Order | Form', '#!/sales-order');

    $scope.Me = function(){
        return Global.Me();
    }

    $scope.search_CUSTOMER = '';
    $scope.search_SALESREP = '';

    $scope.FORM = {
        ID: 0,
        CUSTOMERID: null,
        ORDEREDBY: Global.Me().isSales ? Global.Me().ID : null,
        ORDEREDBY: Global.Me().isSalesManager ? Global.Me().ID : null,
        TARGETDELIVERY: null,
        WITHPONO: true,
        PONO: '0',
        PODATE: new Date(),
        TERMS: 30,
        REMARKS: '',
        UPLOAD: null,
        TOTALVATAMOUNT: 0,
        TOTALNETOFVAT: 0,
        TOTALAMOUNT: 0,
        POSTED: false,
        POSTEDDATETIME: null,
        CREATEDDATETIME: new Date(),        
        DETAILS: [],
        REMOVE_DETAILS: [],
        isSubmit: false
    }

    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }

    $scope.UsersServices_List = function(){
        return UsersServices.List();
    }


    $scope.Change_Customer = function(){

        CustomerServices.List().forEach((v)=>{
            if( Global.Me().isAdmin && v.ID == $scope.FORM.CUSTOMERID && $scope.FORM.ORDEREDBY == null){
                $scope.FORM.ORDEREDBY = v.SALESREPID;
            }
        })
        
        $scope.search_CUSTOMER = '';
        $scope.Remove_List();
    }


    $scope.Remove_List = function(){
        if( $scope.FORM.REMOVE_DETAILS == undefined){ $scope.FORM.REMOVE_DETAILS = []; }

        $scope.FORM.DETAILS.forEach((v)=>{
            if( v.ID > 0 ){
                $scope.FORM.REMOVE_DETAILS.push({ID: v.ID});
            }
        })

        $scope.FORM.DETAILS = [];
        $scope.Calc_Detail();

        Global.Toast('Detail Reset.');
    }


    $scope.Add_Detail = function(){

        if( $scope.FORM.CUSTOMERID == null){
            Global.Alert('Please select client first');
            return;
        }

        $mdDialog.show({

            templateUrl: 'views/dialog_so_items.html',
            locals:{
                CUSTOMERID: $scope.FORM.CUSTOMERID
            },
            clickOutsideToClose: false,
            fullscreen: true,

            controller: function($scope, $mdDialog, $filter, CUSTOMERID, PricesServices){

                $scope.Data = function(){
                    return $filter('filter')( PricesServices.List(), {CUSTOMERID : CUSTOMERID}, true);
                }

                $scope.Add = function(){
                    $mdDialog.hide($filter('filter')( PricesServices.List(), {isSelect: true}, true));
                }

                $scope.Init = function(){
                    PricesServices.List().forEach((v)=>{
                        v.isSelect = false;
                    })
                }

                $scope.Cancel = function () {
                  $mdDialog.cancel();
                };
            },

        }).then(function (answer) {
            
            answer.forEach((v)=>{
                                
                $scope.FORM.DETAILS.push({
                    ID: null,
                    HEADERID: $scope.FORM.ID,
                    ITEMID: v.ITEMID,
                    ITEM_NAME: v.ITEM_NAME,
                    UNIT: v.UNIT,
                    CODE: v.CODE,                    
                    QUANTITY: 1,
                    PRICE: v.PRICE,
                    VAT: v.VAT,
                    NETOFVAT: 0,
                    VATAMOUNT: 0,
                    AMOUNT: 0,
                    CANCELLED: false
                })              
            })

            $scope.Calc_Detail();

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

        $scope.Calc_Detail();
    }


    $scope.Calc_Detail = function(){

        $scope.FORM.TOTALNETOFVAT = 0;
        $scope.FORM.TOTALVATAMOUNT = 0;
        $scope.FORM.TOTALAMOUNT = 0;

        $scope.FORM.DETAILS.forEach((v)=>{
            if( !v.CANCELLED ){

                // v.AMOUNT = (v.PRICE * v.QUANTITY).decimal;
                v.NETOFVAT = (v.PRICE * v.QUANTITY).decimal;
                
                if( v.VAT ){
                    // v.NETOFVAT = (v.AMOUNT / 1.12).decimal;    
                    // v.VATAMOUNT = (v.AMOUNT - v.NETOFVAT).decimal;    
                    v.VATAMOUNT =  (v.NETOFVAT * 0.12).decimal; 
                    v.AMOUNT = v.NETOFVAT + v.VATAMOUNT;   
                }
                else{
                    // v.NETOFVAT = v.AMOUNT;
                    v.VATAMOUNT = 0;
                    v.AMOUNT = v.NETOFVAT;
                }
            }
            else{
                v.VATAMOUNT = 0;
                v.NETOFVAT = 0;
                v.AMOUNT = 0;
            }

            $scope.FORM.TOTALNETOFVAT += v.NETOFVAT;
            $scope.FORM.TOTALVATAMOUNT += v.VATAMOUNT;
            $scope.FORM.TOTALAMOUNT += v.AMOUNT;
        })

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
        .textContent('Are you sure to un-post Sales Order ID. ' + $scope.FORM.ID +'?')
        .ariaLabel('UNPOST')
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function (result) {

            Global.Page().isLoading = true;

            OrdersServices.Unpost($scope.FORM.ID).then(function(result1){
                
                if( result1 ){

                    $scope.FORM.POSTED = false;
                    $scope.FORM.POSTEDDATETIME = null;
                    $scope.FORM.readOnly = false;
        
                    LogServices.New('SO', $scope.FORM.ID, Global.Me().ID, 'UNPOST', '').then(function(result2){
                        LogServices.New('SO', $scope.FORM.ID, Global.Me().ID, 'PENDING', '').then(function(result3){
                            Global.Page().isLoading = false;
                            
                            $scope.FORM.LOGSTATUS = 'PENDING';
                            
                            $scope.Submit_Form();
                            Global.Toast('Unpost transaction');
                        })
                    })
                }
                else{
                    Global.Page().isLoading = false;
                }
            })


        }, function () {
           
        });
    }


    $scope.Upload_File = function(){
        if( $scope.FORM.ID > 0){
            FileServices.Add_File(Global.BaseUrl('orders/upload-file/'+ $scope.FORM.ID), false).then(function(result){
                if( result ){
                    $scope.FORM.UPLOAD = Global.BaseUrl(result.UPLOAD);

                    // UPDATE IN THE LIST IF FOUND
                    OrdersServices.Data().forEach((v)=>{
                        if( v.ID == $scope.FORM.ID){
                            v.UPLOAD = $scope.FORM.UPLOAD;
                        }
                    })
                }
            })            
        }
        else{
            Global.Alert('Please save first the transaction before uploading files');
        }
    }


    $scope.View_File = function(){
        FileServices.View_File($scope.FORM.UPLOAD);
    }


    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('orders/submit-form'), Global.Form_Date_String_Format($scope.FORM) , Global.httpConfig ).then(function(response){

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

                UsersServices.List().forEach((v)=>{
                    if(v.ID == $scope.FORM.ORDEREDBY){ 
                        $scope.FORM.SALESREPNAME = v.NAME; 
                        $scope.FORM.DESIGNATION = v.DESIGNATION; 
                        $scope.FORM.AVATAR = v.AVATAR;
                        $scope.FORM.FLCHAR = v.FLCHAR;
                    }
                })
                
                if( $scope.FORM.POSTED){
                    LogServices.New('SO',$scope.FORM.ID, Global.Me().ID, 'POST ORDER').then(function(result){
                        LogServices.Notify('New Sales Order', 'SO', $scope.FORM.ID, 'POST', Global.Me().ID, 'PURCHASING').then(function(result1){
                            $scope.FORM.LOGSTATUS = 'POST ORDER';
                            OrdersServices.Update_Data($scope.FORM);
                            $scope.Init_Form($scope.FORM.ID);
                        })
                    })
                }
                else{
                    OrdersServices.Update_Data($scope.FORM);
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

        OrdersServices.Load_Form(ID).then(function(response){
            if( response ){

                $scope.FORM = response;
                $scope.FORM.isSubmit = false;

                $scope.Privilege();
            }
            else{
                Global.Alert('Invalid Data');
                $location.url('/sales-order');
            }

            Global.Page().isLoading = false;
        })
    }


    $scope.Init = function(){

        Global.Page().isLoading = true;
       
        $q.all([
            CustomerServices.Load_List(),
            UsersServices.Load_List(),
            PricesServices.Load_List(),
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
            $location.url('/sales-order');
        }
        else if( Global.Me().isPurchasing || Global.Me().isAccounting  ){
            $scope.FORM.readOnly = true;
        }
        else if( Global.Me().isSales || Global.Me().isSalesManager){
            if( Global.Me().ID != $scope.FORM.ORDEREDBY ){
                Global.Alert('Sorry, you dont have privilege to view the record.');
                $location.url('/sales-order');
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