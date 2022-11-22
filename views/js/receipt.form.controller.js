app.controller('FormReceiptController',function ($scope, $filter, $element, $http, $routeParams, $mdDialog, $location, Global, CustomersList, ItemsList, BankList, OrderedByList, UsersList, CustomerPurchaseOrderList, InvoiceNoList, CustomerOrderItemsList){

    Global.pagetitle = 'Receipt | Receipt Details';
    $scope.FORM.H_RECEIPT = true;

    $scope.isLoading = false;  
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();
    } 

    $scope.FORM = { 
        ID: 0,
        ORDERID:0,
        CUSTOMERNAME: '',
        NAME: '',
        PO: '',
        ITEM_NAME: '', 
        QUANTITY: '',
        VATINC: true, 
        VAT: 1,
        DETAILS: null,
        TOTALAMOUNT:0,
        NEWORDERED: true,
        RECEIPTDATE: new Date(),
        RECEIPT: '',
        CHEQUE: false,
        CHEQUENO: '',
        CHEQUEDATETIME: '',
        SUBTOTAL:0,
        EWT:0,
        TOTAL:0,
        EWTTOTAL:0,
        NETAMOUNT:0,
        DETAILS: [],
        CDETAILS:[],
        REMOVEITEM:[],
        isSubmit: false     
    }

    $scope.search = {  
        name: '',  
        limit: 20, 
        current: 1 
    }  
 
    $scope.SearchCustomer = '';

    $scope.ClearSearchCustomer = function () {
        $scope.SearchCustomer = '';
    }

    $element.find('input').on('keydown', function (ev) {
        ev.stopPropagation();
    })   

    $scope.Identify_User_Category = function(){  
        $scope.USERCATEGORIES = GLOBAL_USER_CATEGORIES;
    }  

    $scope.Posted_Date = function () {
        if ($scope.FORM.POSTED) {
            $scope.FORM.POSTEDDATETIME = new Date();
        }
        else{
            $scope.FORM.POSTEDDATETIME = '';
        }
    }
 
    $scope.Checkbox_Cheque = function(){
        if ($scope.FORM.CHEQUE) {
            if($scope.FORM.ID == 0){
                $scope.FORM.CHEQUEDATETIME = new Date();
            }
        } 
        else{
            $scope.FORM.CHEQUENO = '';
            $scope.FORM.CHEQUEDATETIME = '';
        }
    }

    $scope.Checkbox_Vat_Inc = function(){ 
        if($scope.FORM.VATINC) {

            $scope.DISPLAYVAT = "";
            $scope.Calculate_Items_With_Vat();
        } 
        else{

            $scope.DISPLAYVAT = "on-hide";
            $scope.Calculate_Items_No_Vat();
        }

    }

    $scope.Customers_List = function(){        
        return CustomersList.Customers_List();
    }

    $scope.Users_List = function(){        
        return UsersList.Users_List();
    }

    $scope.Bank_List = function(){ 
        return BankList.List(); 
    }

    $scope.SelectFile = function (e) {
        
        var reader = new FileReader();
        reader.onload = function (e) {
            $scope.PreviewImage = e.target.result;
            $scope.$apply();
        };
        reader.readAsDataURL(e.target.files[0]);
    };

    $scope.Zoom_Receipt_Image = function (ev, VIEW) { 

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

    }

    $scope.Add_Payment = function () {

        if($scope.FORM.DETAILS == undefined){
            $scope.FORM.DETAILS = [];
        }
        $scope.FORM.DETAILS.push({
            ID: 0,
            INVOICEID: 0,
            DELIVERYDATE: '',
            PONO: 0,
            NOOFDAYS: 0,
            AMOUNT: 0,
            PAID: 0,
            PAY:0,
            EWT:0.00,
            SUBTOTAL:''
        });

    }

    $scope.Get_Official_Receipt = function(){  

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'receipt/official-receipt-list', Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            let or = 0;
            angular.forEach($scope.dataSource, function(v,k){
                if(v.ORNO == $scope.FORM.ORNO){

                    $scope.FORM.ORNO = parseInt( $scope.FORM.ORNO ) + 1;
                    or = $scope.FORM.ORNO;
                } 
            })

            // notify if csino duplicated
            if(or > 0){
                $scope.Notification();
            }

            $scope.isLoading = false;
        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false; 
        })
    }

    $scope.Notification = function(ev){
        $mdDialog.show(
            $mdDialog.alert()
            .parent(angular.element(document.querySelector('#popupContainer')))
            .clickOutsideToClose(true)
            .title('Notification')
            .textContent('The Official Receipt No you tried to enter is already in exist, and done increment to 1 value.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    }

    $scope.Notification_Payment = function(ev){
        $mdDialog.show(
            $mdDialog.alert()
            .parent(angular.element(document.querySelector('#popupContainer')))
            .clickOutsideToClose(true)
            .title('Notification')
            .textContent('You entered a maximum payment.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    }

    $scope.Change_Item = function (DETAIL) {
       
        InvoiceNoList.List().map((v) => {
            if(v.ID==DETAIL.INVOICEID){

                // calculate no of days
                let deliverydate = new Date(v.DELIVERYDATE);
                let currentdate  = new Date();
                var totaltime    = currentdate.getTime() - deliverydate.getTime(); 
                var noofdays     = totaltime / (1000 * 3600 * 24);

                DETAIL.DELIVERYDATE = v.DELIVERYDATE;
                DETAIL.CSINO        = v.CSINO;
                DETAIL.NOOFDAYS     = noofdays;
                DETAIL.AMOUNT       = v.TOTALAMOUNT;
                DETAIL.SUBTOTAL     = v.SUBTOTAL;

                // paid
                if(v.PAID == null){
                    DETAIL.PAID = 0;
                }
                else{
                    DETAIL.PAID = parseFloat(v.PAID); 
                }

                // pay
                if(v.PAY == null){
                    let forpay = parseFloat( parseFloat(DETAIL.AMOUNT) - parseFloat(DETAIL.PAID) ).toFixed(2);
                    DETAIL.PAY = parseFloat(forpay);
                }
                else{
                    DETAIL.PAY = parseFloat(v.PAY); 
                }

                // ewt
                if(v.EWT == null){
                    DETAIL.EWT = 0;
                }
                else{
                    DETAIL.EWT = parseFloat(v.EWT); 
                }
                
            }
        })

        $scope.Calculate_Receipt(); 

    }

    $scope.Calculate_Receipt = function () { 

        if( $scope.FORM != null ){

            $scope.FORM.TOTAL = 0;
            $scope.FORM.EWTTOTAL = 0;
            $scope.FORM.NETAMOUNT = 0;

            angular.forEach( $scope.FORM.DETAILS, function(val,key,obj){ 

                // new amount entered
                val.SUBTOTAL = parseFloat( val.PAY ) + parseFloat( val.EWT );
                // amount balance
                $scope.BALANCE = parseFloat(val.AMOUNT) - parseFloat(val.PAID);

                // identify if payment should not greater than price amount of invoice
                if(val.SUBTOTAL > $scope.BALANCE){
                    $scope.Notification_Payment();
                    val.EWT = 0;
                    val.PAY = parseFloat(val.AMOUNT) - parseFloat(val.PAID);
                }
     
                // sub total
                $scope.FORM.TOTAL += parseFloat( val.PAY );

                // ewt
                $scope.FORM.EWTTOTAL += parseFloat( val.EWT );

                // net amount
                $scope.FORM.NETAMOUNT = parseFloat( $scope.FORM.TOTAL ) + parseFloat( $scope.FORM.EWTTOTAL );
            });
        }
        else{
            console.log('Not calculated');
        }

    } 

    $scope.Remove_Items = function(k){

        if ($scope.FORM.DETAILS[k].ID > 0) { 

            $scope.FORM.DETAILS[k].CANCELLED = !$scope.FORM.DETAILS[k].CANCELLED; 

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .htmlContent('Would you like to remove <strong>'+ $scope.FORM.DETAILS[k].INVOICEID +'</strong> invoice?')
            .ariaLabel('Delete Item')
            .ok('Yes')
            .cancel('No');

            $mdDialog.show(confirm).then(function() {

                if($scope.FORM.REMOVEITEM == undefined){
                    $scope.FORM.REMOVEITEM = [];
                }
                $scope.FORM.REMOVEITEM.push({
                    ID: $scope.FORM.DETAILS[k].ID
                });

                $scope.FORM.DETAILS.splice(k,1);
                $scope.Calculate_Receipt();
                Global.Toast('REMOVE');
             
            }, 
            function(){ 
                
            });

        }
        else{ 
            $scope.FORM.DETAILS.splice(k,1); 
        }

    }

    $scope.Submit_Form_Receipt = function(e){

        e.preventDefault();
        $scope.FORM.isSubmit = true;
        var fd = new FormData();
        if($routeParams.PID > 0 ){
            fd.append('ID',$routeParams.PID);
        }
        fd.append('CUSTOMERID',$scope.FORM.CUSTOMERID);
        fd.append('RECEIPTDATE',$filter('date')($scope.FORM.RECEIPTDATE, 'yyyy-MM-dd') );
        fd.append('POSTED',$scope.FORM.POSTED);
        fd.append('ORNO',$scope.FORM.ORNO);
        fd.append('CHEQUE',$scope.FORM.CHEQUE);
        fd.append('CHEQUENO',$scope.FORM.CHEQUENO);
        fd.append('CHEQUEDATETIME',$filter('date')($scope.FORM.CHEQUEDATETIME, 'yyyy-MM-dd') );
        fd.append('BANKID',$scope.FORM.BANKID);
        fd.append('REMARKS',$scope.FORM.REMARKS);
        fd.append('CANCELLED',$scope.FORM.CANCELLED);
        fd.append('file',$scope.FORM.UPLOAD);
        fd.append('TOTAL',$scope.FORM.TOTAL);
        fd.append('EWTTOTAL',$scope.FORM.EWTTOTAL);
        fd.append('NETAMOUNT',$scope.FORM.NETAMOUNT);
        fd.append('DETAILS',JSON.stringify($scope.FORM.DETAILS));
        fd.append('REMOVEITEM',JSON.stringify($scope.FORM.REMOVEITEM));

        $http.post( Global.BaseUrl() +'receipt/submit-receipt',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/receipt');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false; 
        })
    }

    $scope.Submit_File_Upload = function(e){

        e.preventDefault();
        $scope.FORM.isSubmit = true;
        var fd = new FormData();
        if($routeParams.PID > 0 ){
            fd.append('ID',$routeParams.PID);
        }
        fd.append('REMARKS',$scope.FORM.REMARKS);
        fd.append('file',$scope.FORM.UPLOAD);

        $http.post( Global.BaseUrl() +'receipt/submit-file-upload',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY UPLOAD');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false; 
        })
    }

    // retrieve receipt on edit
    $scope.Get_Form_Data_Receipt = function(ID){ 
        
        $scope.isLoading = true; 
        $http.post( Global.BaseUrl() +'receipt/get-form-receipt-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.POSTED   = $scope.FORM.POSTED == 1? true : false;
            $scope.FORM.CHEQUE   = $scope.FORM.CHEQUE == 1? true : false;
            $scope.FORM.POSTED = $scope.FORM.POSTED ? true : false;

            $scope.FORM.RECEIPTDATE = new Date( $scope.FORM.RECEIPTDATE ); 
            $scope.FORM.ORNO        = parseInt( $scope.FORM.ORNO );
            $scope.FORM.CHEQUENO    = $scope.FORM.CHEQUENO;

            if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

                $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
            }

            if($scope.FORM.UPLOAD == null ){
                $scope.FORM.readUpload = 0;
            }

            // for print cheque
            if($scope.FORM.CHEQUE == 1){
                $scope.FORM.CHEQUELABEL = 'Yes';
            }
            else{
                $scope.FORM.CHEQUELABEL = 'No';
            }

            // for print date
            if($scope.FORM.CHEQUEDATETIME == null){
                $scope.HIDE = 'on-hide';
            }

            angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                value.PAY = parseFloat( value.PAY );
                value.EWT = parseFloat( value.EWT );

                // calculate no of days
                let deliverydate = new Date(value.DELIVERYDATE);
                let currentdate = new Date();
                var totaltime   = currentdate.getTime() - deliverydate.getTime(); 
                var noofdays    = totaltime / (1000 * 3600 * 24);
                
                value.NOOFDAYS = noofdays;

                if(value.INVOICETERMS == null){
                    value.TERMS = value.ORDERTERMS;
                }
                else{
                    value.TERMS = value.INVOICETERMS;
                } 

                if(value.DELIVERYDATE == null){
                    value.DELIVERYDATE = ''; 
                }
                else{
                    value.DELIVERYDATE = value.DELIVERYDATE;
                }

                // paid
                if(value.PAID == null){
                    value.PAID = 0;
                }
                else{
                    value.PAID = value.PAID; 
                }
            }); 

            if( $scope.FORM.CHEQUEDATETIME == null){
                $scope.FORM.CHEQUEDATETIME = null;
            }
            else{
                $scope.FORM.CHEQUEDATETIME = new Date($scope.FORM.CHEQUEDATETIME);
            }

            if( $scope.FORM.POSTEDDATETIME == null){
                $scope.FORM.POSTEDDATETIME = '';
            }
            else{
                $scope.FORM.POSTEDDATETIME = new Date($scope.FORM.POSTEDDATETIME);
            }

            $scope.FORM.isSubmit = false; 
            $scope.isLoading = false;

            $scope.Checkbox_Cheque();

            // call to load PO No
            $scope.Load_Invoice_No_Display();

            // $scope.Get_Invoice_Details();
            $scope.Calculate_Receipt();

            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        }) 
    }

    // display customer invoice
    $scope.Customer_Invoice_List = function(){ 

        return InvoiceNoList.List(); 
    }

    // filter invoice based on CUSTOMER ID 
    $scope.Load_Invoice_No = function(){

        if($scope.FORM.ID > 0){
            $scope.FORM.DETAILS = [];
        }
  
        InvoiceNoList.Load_Invoice_No_From_PO_Stock_No($scope.FORM);
        $scope.Load_Customers_Items();
    }

    $scope.Load_Invoice_No_Display = function(){

        InvoiceNoList.Load_Invoice_No_From_PO_Stock_No($scope.FORM);
        $scope.Load_Customers_Items();
    }

    // filter order items based on CUSTOMER ID
    $scope.Load_Customers_Items = function(){

        CustomerOrderItemsList.Load_CustomerOrderItems($scope.FORM.CUSTOMERID); 
    }

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Receipt($routeParams.PID);
        }
        else{
            Global.Edit_Set_Me(0);
        }
        CustomersList.Load_Customers();
        UsersList.Load_Users();
        BankList.Load_Bank();

        $scope.Checkbox_Cheque();
        $scope.Identify_User_Category();

    }

})