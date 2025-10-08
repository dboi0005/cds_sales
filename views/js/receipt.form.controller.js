app.controller('FormReceiptController',function ($scope, $filter, $http, $q, $routeParams, $mdDialog, $location, Global, 
    ReceiptServices, CustomerServices, UsersServices, FileServices){

    Global.Set_Page('Official Receipt | Form', '#!/receipt');

    $scope.search_CUSTOMER = '';
    $scope.search_INVOICESALESREP = '';

    $scope.isOverPayment = false;

    $scope.FORM = { 
        ID: 0,
        CUSTOMERID: null,
        SALESREPID: Global.Me().isSales ? Global.Me().ID : null,
        ORNO: null,
        RECEIPTDATE: new Date(),
        PAYMENTTYPE: 'CASH',
        BANKNAME: '',
        BANKNAME: '',
        CHEQUENO: null,
        CHEQUEDATETIME: null,
        REMARKS: '',
        TOTALAMOUNT: 0,
        TOTALEWTAMOUNT: 0,
        TOTALNETAMOUNT: 0,
        POSTED: false,
        POSTEDBY: null,
        POSTEDDATETIME: null,
        DETAILS: [],
        CHEQUES: [],
        REMOVE_DETAILS: [],
        CREATEDDATETIME : new Date(),
        isSubmit: false,
        readOnly: false,
    }


    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }

    $scope.UsersServices_List = function(){
        return UsersServices.List();
    }


    $scope.Change_Customer = function(){

        CustomerServices.List().forEach((v)=>{
            if( !Global.Me().isSales && v.ID == $scope.FORM.CUSTOMERID && $scope.FORM.SALESREPID == null){
                $scope.FORM.SALESREPID = v.SALESREPID;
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
    }

    $scope.Change_Payment = function(){
        if( $scope.FORM.PAYMENTTYPE == 'CASH'){
            $scope.FORM.CHEQUE = '';
            $scope.FORM.CHEQUENO = null;
            $scope.FORM.CHEQUEDATETIME = null;
        }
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


    $scope.Import_Source = function(){

        $mdDialog.show({

            templateUrl: 'views/dialog_or_select_invoice.html',
            locals:{
                CUSTOMERID : $scope.FORM.CUSTOMERID
            },
            clickOutsideToClose: false,
            fullscreen: true,

            controller: function($scope, $mdDialog, $filter, CUSTOMERID, Global, ReceiptServices){

                $scope.isLoading = true;

                $scope.row = 0;
                $scope.limit = 100;
                $scope.isMore = true;
                $scope.data = [];

                $scope.Search_More = function(){

                    $scope.isLoading = true;

                    ReceiptServices.Load_List_Customer_Invoice({
                        CUSTOMERID: CUSTOMERID,
                        ROW: $scope.row,
                        LIMIT: $scope.limit
                    }).then(function(response){

                        if( response ){

                            response.forEach((v)=>{
                                $scope.data.push(v);
                            })

                            if( response.length == $scope.limit ){ 
                                $scope.row += $scope.limit; 
                            }
                            else{
                                $scope.isMore = false; 
                            }
                        }

                        $scope.isLoading = false;
                    })
                }

                $scope.Add = function(){
                    $mdDialog.hide($filter('filter')( $scope.data, {isSelect: true}, true));
                }

                $scope.Init = function(){
                    $scope.Search_More();
                }

                $scope.cancel = function () {
                  $mdDialog.cancel();
                };
            },

        }).then(function (answer) {
            
            answer.forEach((v)=>{
                
                if( $scope.FORM.DETAILS.filter(v1 => v1.INVOICEID == v.ID).length == 0 ){
                    $scope.FORM.DETAILS.push({
                        ID: null,
                        INVOICEID: v.ID,
                        INVOICENO: v.CSINO,
                        INVOICEDATE: v.DELIVERYDATE,
                        INVOICEAMOUNT: v.TOTALAMOUNT,
                        AGING: v.AGING,
                        PAIDAMOUNT: v.PAIDAMOUNT,
                        EWTAMOUNT: 0,
                        PAYAMOUNT: v.TOTALAMOUNT - v.PAIDAMOUNT,
                        NETAMOUNT: 0,
                        CANCELLED: false
                    })
                }                
            })

            $scope.Calc_Detail();

        }, function () {
           
        });
    }

    $scope.Calc_Detail = function(){

        $scope.FORM.TOTALEWTAMOUNT = 0;
        $scope.FORM.TOTALAMOUNT = 0;
        $scope.FORM.TOTALNETAMOUNT = 0;

        $scope.isOverPayment = false;

        $scope.FORM.DETAILS.forEach((v)=>{
            if( !v.CANCELLED ){
                v.NETAMOUNT = v.EWTAMOUNT + v.PAYAMOUNT;

                $scope.FORM.TOTALEWTAMOUNT += v.EWTAMOUNT;
                $scope.FORM.TOTALAMOUNT += v.PAYAMOUNT;
                $scope.FORM.TOTALNETAMOUNT += v.NETAMOUNT;
            
                if( v.INVOICEAMOUNT < (v.PAIDAMOUNT + v.NETAMOUNT).decimal  ){
                    v.isOverPayment = true;
                    $scope.isOverPayment = true;
                }
                else{
                    v.isOverPayment = false;
                }
            }
        })



    }


    $scope.Add_Cheque = function(){
        $scope.FORM.CHEQUES.push({
            ID: 0,
            BANKNAME: '',
            CHEQUENO: null,
            CHEQUEDATE: null,
            CHEQUEAMOUNT: 0,
            CANCELLED: false
        });
    }

    $scope.Cancel_Cheque = function(key, CHEQUE){
        if( CHEQUE.ID > 0 ){
            CHEQUE.CANCELLED = !CHEQUE.CANCELLED
        }
        else{
            $scope.FORM.CHEQUES.splice(key, 1);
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
        .textContent('Are you sure to un-post transaction OR ID. ' + $scope.FORM.ID +'?')
        .ariaLabel('UNPOST')
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function () {
            $scope.FORM.POSTED = false;
            $scope.FORM.readOnly = false;
    
            Global.Toast('Unpost transaction');

        }, function () {
           
        });

    }

    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('receipt/submit-form'), $scope.FORM , Global.httpConfig ).then(function(response){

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
                        $scope.FORM.DESIGNATION = v.DESIGNATION; 
                        $scope.FORM.AVATAR = v.AVATAR;
                        $scope.FORM.FLCHAR = v.FLCHAR;
                    }
                })

                ReceiptServices.Update_Data($scope.FORM);
                $scope.Init_Form($scope.FORM.ID);
            }         

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;  
        })
    }


    $scope.Upload_File = function(){
        if( $scope.FORM.ID > 0){

            FileServices.Add_File(Global.BaseUrl('receipt/upload-file/'+ $scope.FORM.ID), false).then(function(result){
                if( result ){
                    $scope.FORM.UPLOAD = Global.BaseUrl(result.UPLOAD);

                    // UPDATE IN THE LIST IF FOUND
                    ReceiptServices.Data().forEach((v)=>{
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

        ReceiptServices.Load_Form(ID).then(function(response){
            if( response ){

                $scope.FORM = response;
                $scope.FORM.isSubmit = false;

                $scope.Privilege();
            }
            else{
                Global.Alert('Invalid Data');
                $location.url('/receipt');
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

        if( Global.Me().isPurchasing || Global.Me().isEngineer || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/receipt');
        }
        else if( Global.Me().isSales || Global.Me().isSalesManager){

            if( $scope.FORM.ID > 0 && Global.Me().ID != $scope.FORM.SALESREPID ){
                Global.Alert('Sorry, you dont have privilege to view the record.');
                $location.url('/receipt');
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