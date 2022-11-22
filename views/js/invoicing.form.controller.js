app.controller('FormInvoicingController',function ($scope, $http, $element, $filter, $routeParams, $mdDialog, $location, Global, CustomersList, ItemsList, OrderedByList, UsersList, InvoicingOrderNoList, InvoicingStockOutNoList, InvoicingPurchaseOrderNoList, CustomerPurchaseOrderList, CustomerOrderItemsList){

    Global.pagetitle = 'Invoicing | Invoicing Details';
    $scope.FORM.H_INVOICING = true;  

    $scope.isLoading = false; 
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();
    } 

    $scope.FORM = {
        ID: 0,
        ORDERID:0,
        CSINO:'',
        ORDERID:'',
        CUSTOMERNAME: '',
        NAME: '',
        INVOICESALESREP:'',
        PO: '',
        ITEM_NAME: '', 
        QUANTITY: '',
        VATINC: true,
        SUBTOTAL:0,
        VAT: 0,
        DELIVERYDATE: new Date(),
        REMARKS:'',
        UPLOAD:'',
        CURRENTORDER:'',
        TOTALPAY:0,
        TOTALEWT:0,
        COUNTITEMS:0,
        TOTALVATAMOUNT:0,
        TOTALNETOFVAT:0, 
        TOTALAMOUNT:0,
        NEW:0,
        EXIST:0,
        NETAMOUNT:0,
        EXISTPONO:0,
        DETAILS: [],
        CDETAILS: [],
        REMOVEITEM:[],
        CURRENTPONO:[],
        CURRENTDETAILS:[],
        isSubmit: false        
    }
 
    $scope.search = {
        name: '',
        limit: 20, 
        current: 1 
    }
 
    $scope.SearchCustomer = '';
    $scope.SearchStockOut = '';
    $scope.SearchORDERID = '';

    $scope.ClearSearchCustomer = function () {
        $scope.SearchCustomer = '';
    }

    $scope.ClearSearchStockOut = function () {
        $scope.SearchStockOut = '';
    }
    $scope.ClearSearchORDERID = function () {
        $scope.SearchORDERID = '';
    }
   

    $element.find('input').on('keydown', function (ev) {
        ev.stopPropagation();
    })
 
    $scope.Identify_User_Category = function(){
        $scope.FORM.INVOICESALESREP  = GLOBAL_USER_ID;
        $scope.NAME  = GLOBAL_NAME;   
        $scope.USERCATEGORIES = GLOBAL_USER_CATEGORIES;
    }

    $scope.Posted_Date = function(){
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

    $scope.Zoom_Invoice_Image = function (ev, VIEW) { 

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

    $scope.Customers_List = function(){        
        return CustomersList.Customers_List();
    }

    $scope.Users_List = function(){        
        return UsersList.Users_List(); 
    }

    $scope.Change_Item = function (DETAIL) {
        CustomerOrderItemsList.List().map((v) => {
            if(v.ITEMID==DETAIL.ITEMID){
                DETAIL.PRICE    = v.PRICE;
                DETAIL.TYPE     = v.TYPE;
                DETAIL.UNITID   = v.UNITID;
                DETAIL.UNIT     = v.UNIT;
                DETAIL.VAT      = v.VAT;
                DETAIL.NETOFVAT = v.NETOFVAT;
            }
        })

        $scope.Customer_Order_Items_List();
        $scope.Save_Disable();
    }

    $scope.Calculate_Items_Amount = function () { 

        if( $scope.FORM != null ){

            $scope.FORM.COUNTITEMS     = 0;
            $scope.FORM.TOTALVATAMOUNT = 0;
            $scope.FORM.TOTALNETOFVAT  = 0;
            $scope.FORM.TOTALAMOUNT    = 0;
            $scope.FORM.NEW            = 0;
            $scope.FORM.EXIST          = 0;

            angular.forEach( $scope.FORM.DETAILS, function(val,key){ 

                $scope.FORM.COUNTITEMS      = $scope.FORM.DETAILS.length;
                $scope.FORM.TOTALVATAMOUNT += parseFloat(val.VATAMOUNT);
                $scope.FORM.TOTALNETOFVAT  += parseFloat(val.NETOFVAT);
                $scope.FORM.TOTALAMOUNT    += parseFloat(val.AMOUNT);

                if(val.PRICETYPEID == 1){ 
                    $scope.FORM.NEW += 1;
                }
                else if(val.PRICETYPEID == 2){
                    $scope.FORM.EXIST += 1;
                }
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
            .htmlContent('Would you like to remove <strong>'+ $scope.FORM.DETAILS[k].ITEM_NAME +'</strong> item?')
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
                $scope.Calculate_Items();
                Global.Toast('REMOVE');
             
            }, 
            function(){ 
                
            });

        }
        else{ 
            $scope.FORM.DETAILS.splice(k,1); 
        }

    }

    $scope.Get_Current_Details = function(){ 

        if($scope.FORM != null){

            angular.forEach($scope.FORM.DETAILS,function(value,key,obj){

                if($scope.FORM.CURRENTDETAILS == undefined){
                    $scope.FORM.CURRENTDETAILS = [];
                }
                $scope.FORM.CURRENTDETAILS.push({
                    ID: value.ID,
                    ORDERID: value.ORDERID
                });
            });

        }
        else{
            console.log('Not calculated');
        }
    }

    $scope.Submit_Form_Invoicing = function(e){

        e.preventDefault();
        $scope.FORM.isSubmit = true;
        var fd = new FormData();
        if($routeParams.PID > 0 ){
            fd.append('ID',$routeParams.PID);
        }
        fd.append('CUSTOMERID',$scope.FORM.CUSTOMERID);
        fd.append('INVOICESALESREP',$scope.FORM.INVOICESALESREP);
        fd.append('STOCKOUTID',$scope.FORM.STOCKOUTID);
        fd.append('ORDERID',$scope.FORM.ORDERID);
        fd.append('CSINO',$scope.FORM.CSINO);
        fd.append('DELIVERYDATE', $filter('date')($scope.FORM.DELIVERYDATE, 'yyyy-MM-dd') );
        fd.append('TOTALVATAMOUNT',$scope.FORM.TOTALVATAMOUNT);
        fd.append('TOTALAMOUNT',$scope.FORM.TOTALAMOUNT);
        fd.append('REMARKS',$scope.FORM.REMARKS);
        fd.append('POSTED',$scope.FORM.POSTED == 1 ? true : false);
        fd.append('CANCELLED',$scope.FORM.CANCELLED);
        fd.append('file',$scope.FORM.UPLOAD);
        fd.append('DETAILS',JSON.stringify($scope.FORM.DETAILS));
        fd.append('REMOVEITEM',JSON.stringify($scope.FORM.REMOVEITEM));

        $http.post( Global.BaseUrl() +'invoicing/submit-invoicing',fd,{ headers: { 'Content-Type': undefined } }).then(function(response){

            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR,'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/invoicing');
                // history.back();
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

        $http.post( Global.BaseUrl() +'invoicing/submit-file-upload',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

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

    // display customer stock out no
    $scope.Invoicing_Stock_Out_No_List = function(){ 

        return InvoicingStockOutNoList.List(); 
    }
    // -----ORDER--------
    $scope.Invoicing_Order_No_List = function(){ 
        return InvoicingOrderNoList.List();
    }

    // filter stock out no based on CUSTOMER ID 
    $scope.Clear_Sales_And_SO = function(){

        $scope.FORM.STOCKOUTID = '';
        $scope.FORM.ORDERID = '';
        $scope.FORM.DETAILS = [];

        $scope.Load_Invoicing_SO_No();
        $scope.Load_Invoicing_OD_No();
        $scope.Calculate_Items();
    }

    // filter stock out no based on CUSTOMER ID 
    // -----------STOCKOUT----------
    $scope.Load_Invoicing_SO_No = function(){

        $scope.FORM.STOCKOUTID = '';
        $scope.FORM.DETAILS = [];

        $scope.Calculate_Items();
        InvoicingStockOutNoList.Load_Invoicing_Stock_Out_No($scope.FORM);
    }
    // ------------ORDER--------
    $scope.Load_Order_ID = function(){

        $scope.FORM.ORDERID = '';
        $scope.FORM.DETAILS = [];
        $scope.Calculate_Items();
        
        InvoicingOrderNoList.Load_Order_ID_No_List($scope.FORM);
        $scope.Load_Stock_Out_Items();
    }
// -----------STOCKOUT------
    $scope.Load_Invoicing_SO_No_Display = function(){
        InvoicingStockOutNoList.Load_Invoicing_Stock_Out_No($scope.FORM);
        $scope.Load_Invoicing_Purchase_Order_No();
    }
    // --------ORDER---------
    $scope.Load_Order_ID_No_Display = function(){
        InvoicingOrderNoList.Load_Order_ID_No_List($scope.FORM);
        $scope.Load_Stock_Out_Items();
    }

    // display customer purchase order no
    $scope.Invoicing_Purchase_Order_No_List = function(){ 
        return InvoicingPurchaseOrderNoList.List(); 
    }
// ---------------STOCKOUT---------
    $scope.Load_Stock_Out_Items = function(){
        CustomerStockOutItemsList.Load_Customer_Stock_Out_Items($scope.FORM.CUSTOMERID); 
    }

    // filter purchase order no based on stock out id
    // -------STOCKOUT-----------
    $scope.Load_Invoicing_Purchase_Order_No = function(){
        InvoicingPurchaseOrderNoList.Load_Invoicing_Purchase_Order_No($scope.FORM.STOCKOUTID);
        $scope.Load_Customers_Items();
    }
    // display customer order items
    $scope.Customer_Order_Items_List = function(){ 
        return CustomerOrderItemsList.List(); 
    }

    $scope.Items_List = function(){         
        return ItemsList.Items_List();
    }

    // filter order items based on CUSTOMER ID
    $scope.Load_Customers_Items = function(){
        CustomerOrderItemsList.Load_CustomerOrderItems($scope.FORM.CUSTOMERID); 
    }

    $scope.Notification = function(ev){
        $mdDialog.show(
            $mdDialog.alert()
            .parent(angular.element(document.querySelector('#popupContainer')))
            .clickOutsideToClose(true)
            .title('Notification')
            .textContent('The invoice quantity you tried to enter should not greater than from stock out and delivered total quantity.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    } 

    // retrieve invoicing on edit
    $scope.Get_Form_Data_Invoicing = function(ID){ 
        
        $scope.isLoading = true; 
        $http.post( Global.BaseUrl() +'invoicing/get-form-invoicing-info',{ID:ID}, Global.AjaxConfig()).then(function(response){

            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.POSTED       = $scope.FORM.POSTED == 1? true : false;
            $scope.FORM.POSTED       = $scope.FORM.POSTED ? true : false;
            $scope.FORM.STOCKOUTID   = JSON.parse($scope.FORM.STOCKOUTID); 
            $scope.FORM.ORDERID      = JSON.parse($scope.FORM.ORDERID); 
            $scope.FORM.DELIVERYDATE = new Date($scope.FORM.DELIVERYDATE);
            $scope.FORM.CSINO        = parseInt($scope.FORM.CSINO);

            if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

                $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
            }

            if( $scope.FORM.POSTEDDATETIME == null){
                $scope.FORM.POSTEDDATETIME = '';
            }
            else{
                $scope.FORM.POSTEDDATETIME = new Date(  $scope.FORM.POSTEDDATETIME );
            }

            $scope.FORM.TOTALPAY = 0;
            $scope.FORM.TOTALEWT = 0;
            $scope.FORM.NETAMOUNT = 0;
            angular.forEach($scope.FORM.PAIDDETAILS,function(value,key,obj){

                value.PAY      = parseFloat(value.PAY);
                value.EWT      = parseFloat(value.EWT);
                value.SUBTOTAL = parseFloat(value.SUBTOTAL);

                $scope.FORM.TOTALPAY += value.PAY;
                $scope.FORM.TOTALEWT += value.EWT;
                $scope.FORM.NETAMOUNT += $scope.FORM.TOTALPAY + $scope.FORM.TOTALEWT;
                
            });

            $scope.FORM.isSubmit = false; 
            $scope.isLoading = false;

            // call to load stock out no
            $scope.Load_Invoicing_SO_No_Display();

            // call to load order items on table
            $scope.Get_Order_Items();

            // call to load dropdown order id
            $scope.Load_Invoicing_OD_No_Display();

            $scope.Get_Order_No_Items();

            $scope.Load_Customers_Items();
      
            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        }) 
    } 

    $scope.Calculate_Items = function () {  

        if( $scope.FORM != null ){

            $scope.FORM.TOTALAMOUNT = 0;
            angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                value.ITEMID           = parseInt(value.ITEMID);
                value.UNITID           = parseInt(value.UNITID);
                value.QUANTITY         = parseInt(value.QUANTITY);
                value.STOCKOUTQUANTITY = parseInt(value.STOCKOUTQUANTITY);
                value.INVOICEQUANTITY  = parseInt(value.INVOICEQUANTITY);
                value.VAT              = value.VAT == 1? true : false;

                value.AMOUNT    = 0;
                value.NETOFVAT  = 0;
                value.VATAMOUNT = 0;

                if(value.DELIVEREDQUANTITY == null){
                    value.DELIVEREDQUANTITY = 0;
                }
                else{
                    value.DELIVEREDQUANTITY = parseInt(value.DELIVEREDQUANTITY);
                }

                // filter invoice quantity should not greater than to stock out quantity
                if(value.STOCKNO!=0 && value.PONO!=0){
                    if( value.INVOICEQUANTITY > (value.STOCKOUTQUANTITY - value.DELIVEREDQUANTITY) ){
                        $scope.Notification();
                        value.INVOICEQUANTITY = value.STOCKOUTQUANTITY - value.DELIVEREDQUANTITY;
                    }
                }

                // identify inclusive or exclusive vat items
                if( value.VAT ){

                    // get net of vat for inclusive
                    value.AMOUNT =  parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE);

                    // net of vat = amount / 1.12
                    value.NETOFVAT = parseFloat(value.AMOUNT) / parseFloat( '1.' + value.VATVALUE );

                    // vat amount = amount - netofvat
                    value.VATAMOUNT = parseFloat(value.AMOUNT) - parseFloat(value.NETOFVAT);
                }
                else{

                    // get net of vat for exclusive
                    value.NETOFVAT = parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE);

                    // vat amount = (quantity * price) * 0.12
                    value.VATAMOUNT = ( parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE) ) * parseFloat( value.VATVALUE / 100 );
                    
                    // amount = net of vat + vat amount
                    value.AMOUNT = value.NETOFVAT + value.VATAMOUNT;
                }

                $scope.Calculate_Items_Amount();
            });
            
        } 
        else{
            console.log('Not calculated');
        }
    }
    
    // grid rows when search active 
    $scope.Get_Order_Items = function(){

        if($scope.FORM.ID > 0){

            //edit
            $scope.isLoading = true;
            $http.post( Global.BaseUrl() + 'invoicing/id-po-invoice-items-list', {CUSTOMERID:$scope.FORM.CUSTOMERID, STOCKOUTID:$scope.FORM.STOCKOUTID, PONO:$scope.FORM.PONO, ID: $scope.FORM.ID}, Global.AjaxConfig()).then(function(response){

                $scope.FORM.DETAILS = response.data.LIST;

                $scope.FORM.POSTED = $scope.FORM.POSTED ? true : false;
                
                angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                    value.ITEMID           = parseInt(value.ITEMID);
                    value.UNITID           = parseInt(value.UNITID);
                    value.QUANTITY         = parseInt(value.QUANTITY);
                    value.STOCKOUTQUANTITY = parseInt(value.STOCKOUTQUANTITY);
                    value.INVOICEQUANTITY  = parseInt(value.INVOICEQUANTITY);
                    value.VAT              = value.VAT == 1? true : false; 
                    value.NETOFVAT         = parseFloat(value.NETOFVAT);
                    value.AMOUNT           = parseFloat(value.AMOUNT);

                    if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

                        $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
                    }

                    if($scope.FORM.UPLOAD == null){
                        $scope.FORM.readUpload = 0;
                    }

                    if(value.DELIVEREDQUANTITY == null){
                        value.DELIVEREDQUANTITY = 0;
                    }

                    // on print condition for vat
                    if(value.VAT == 1){
                        value.VATLABEL ='Yes';
                    }
                    else{
                        value.VATLABEL ='No';
                    }

                    // identify if direct invoice
                    if(value.STOCKNO == 0 && value.PONO == 0){
                        $scope.DIRECTINVOICE = true;
                    }
                    else{
                        $scope.DIRECTINVOICE = false;
                    }
                    
                });

                $scope.isLoading = false;

                $scope.Calculate_Items_Amount();

            }, function(err){
                Global.Alert(err.statusText,'System');
                $scope.isLoading = false;
            })

            $scope.DISABLECLICK = 'unclick';
        }
        else{

            // new
            $scope.isLoading = true;
            $http.post( Global.BaseUrl() + 'invoicing/id-po-order-items-list', {CUSTOMERID:$scope.FORM.CUSTOMERID, STOCKOUTID:$scope.FORM.STOCKOUTID}, Global.AjaxConfig()).then(function(response){

                $scope.FORM.DETAILS = response.data.LIST;
                angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                    value.ITEMID            = parseInt(value.ITEMID);
                    value.UNITID            = parseInt(value.UNITID);
                    value.QUANTITY          = parseInt(value.QUANTITY);
                    value.STOCKOUTQUANTITY  = parseInt(value.STOCKOUTQUANTITY);
                    // invoice quantity set value from stockout quantity temporary adjustment
                    value.INVOICEQUANTITY   = parseInt(value.STOCKOUTQUANTITY);
                    value.VAT               = value.VAT == 1? true : false; 

                    if(value.DELIVEREDQUANTITY == null){
                        value.DELIVEREDQUANTITY = 0;
                    }

                    if( value.VAT ){
                        // get net of vat for inclusive
                        value.AMOUNT =  parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE);
                        // net of vat = amount / 1.12
                        value.NETOFVAT = parseFloat(value.AMOUNT) / parseFloat( '1.' + value.VATVALUE );
                        // vat amount = amount - netofvat
                        value.VATAMOUNT = parseFloat(value.AMOUNT) - parseFloat(value.NETOFVAT);
                    }
                    else{
                        // get net of vat for exclusive
                        value.NETOFVAT = parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE);
                        // vat amount = (quantity * price) * 0.12
                        value.VATAMOUNT = ( parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE) ) * parseFloat( value.VATVALUE / 100 );
                        // amount = net of vat + vat amount
                        value.AMOUNT = value.NETOFVAT + value.VATAMOUNT;
                    }
                  
                });

                $scope.isLoading = false;

                $scope.Calculate_Items_Amount();

            }, function(err){
                Global.Alert(err.statusText,'System');
                $scope.isLoading = false;
            })

        }

    }

    $scope.Change_Order_Items = function(){
    
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'invoicing/change-order-items', {FORM: $scope.FORM, CUSTOMERID:$scope.FORM.CUSTOMERID, STOCKOUTID:$scope.FORM.STOCKOUTID}, Global.AjaxConfig()).then(function(response){

            $scope.DIRECTINVOICE = false;
            $scope.FORM.DETAILS  = response.data.LIST;

            angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                value.ITEMID            = parseInt(value.ITEMID);
                value.UNITID            = parseInt(value.UNITID);
                value.QUANTITY          = parseInt(value.QUANTITY);
                value.STOCKOUTQUANTITY  = parseInt(value.STOCKOUTQUANTITY);
                // invoice quantity set value from stockout quantity temporary adjustment
                value.INVOICEQUANTITY   = parseInt(value.STOCKOUTQUANTITY);
                value.VAT               = value.VAT == 1? true : false;

                // set this ID value to 0 on from add new form only
                if(value.ID == undefined){
                    value.ID = 0;
                } 

                if(value.DELIVEREDQUANTITY == null){
                    value.DELIVEREDQUANTITY = 0;
                }

                if(value.VAT){

                    // get net of vat for inclusive
                    value.AMOUNT =  parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE);

                    // net of vat = amount / 1.12
                    value.NETOFVAT = parseFloat(value.AMOUNT) / parseFloat('1.' + value.VATVALUE);

                    // vat amount = amount - netofvat
                    value.VATAMOUNT = parseFloat(value.AMOUNT) - parseFloat(value.NETOFVAT);
                }
                else{

                    // get net of vat for exclusive
                    value.NETOFVAT = parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE);

                    // vat amount = (quantity * price) * 0.12
                    value.VATAMOUNT = ( parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE) ) * parseFloat( value.VATVALUE / 100 );
                    
                    // amount = net of vat + vat amount
                    value.AMOUNT = value.NETOFVAT + value.VATAMOUNT;
                }
              
            });

            $scope.isLoading = false;

            $scope.Load_Customers_Items();
            $scope.Calculate_Items_Amount();

        }, function(err){
            Global.Alert(err.statusText,'System'); 
            $scope.isLoading = false;
        })        

    }

    // ---ORDER--------

    // $scope.Get_Order_No_Items = function(){

    //     $scope.isLoading = true;
    //     $http.post( Global.BaseUrl() + 'invoicing/get-order-no-items', {FORM:$scope.FORM, ID:$scope.FORM.ID, CUSTOMERID:$scope.FORM.CUSTOMERID},  Global.AjaxConfig()).then(function(response){
        
    //         $scope.FORM.DETAILS  = response.data.LIST;
    //         $scope.FORM.POSTED = $scope.FORM.POSTED ? true : false;

    //         $scope.FORM.TOTALAMOUNT=0;
    //         angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
    //             value.ORDEREDBY        = parseInt(value.ORDEREDBY);
    //             value.ITEMID           = parseInt(value.ITEMID);
    //             value.PRICE            = parseFloat(value.PRICE);
    //             value.VAT              = value.VAT == 1? true : false;
    //             value.QUANTITY         = parseInt(value.QUANTITY);
    //             value.STOCKOUTQUANTITY = parseInt(value.STOCKOUTQUANTITY);

    //             $scope.FORM.TOTALAMOUNT += parseFloat(value.AMOUNT);

    //             if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

    //                 $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
    //             }
    

    //             // null received quantity, if no saved stock quantity already
    //             if(value.RECEIVEDQUANTITY == null){
    //                 value.RECEIVEDQUANTITY = 0;
    //             }

    //             if(value.STOCKOUTQUANTITY == null){
    //                 value.STOCKOUTQUANTITY = 0;
    //             }

    //         });

    //         if( $scope.FORM.POSTEDDATETIME == null){
    //             $scope.FORM.POSTEDDATETIME = '';
    //         }
    //         else{
    //             $scope.FORM.POSTEDDATETIME = new Date($scope.FORM.POSTEDDATETIME);
    //         }

    //         $scope.Get_Current_Details();

    //         $scope.isLoading = false;
    //     }, function(err){
    //         Global.Alert(err.statusText,'System');
    //         $scope.isLoading = false;
    //     })
        
    // }
    $scope.Get_Order_No_Items = function(){

        if($scope.FORM.ID > 0){

            //edit
            $scope.isLoading = true;
            $http.post( Global.BaseUrl() + 'invoicing/id-po-invoice-items-list', {CUSTOMERID:$scope.FORM.CUSTOMERID, ORDERID:$scope.FORM.ORDERID, PONO:$scope.FORM.PONO, ID: $scope.FORM.ID}, Global.AjaxConfig()).then(function(response){

                $scope.FORM.DETAILS = response.data.LIST;

                $scope.FORM.POSTED = $scope.FORM.POSTED ? true : false;
                
                angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                    value.ITEMID           = parseInt(value.ITEMID);
                    value.UNITID           = parseInt(value.UNITID);
                    value.QUANTITY         = parseInt(value.QUANTITY);
                    value.STOCKOUTQUANTITY = parseInt(value.STOCKOUTQUANTITY);
                    value.INVOICEQUANTITY  = parseInt(value.INVOICEQUANTITY);
                    value.VAT              = value.VAT == 1? true : false; 
                    value.NETOFVAT         = parseFloat(value.NETOFVAT);
                    value.AMOUNT           = parseFloat(value.AMOUNT);

                    if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

                        $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
                    }

                    if($scope.FORM.UPLOAD == null){
                        $scope.FORM.readUpload = 0;
                    }

                    if(value.DELIVEREDQUANTITY == null){
                        value.DELIVEREDQUANTITY = 0;
                    }

                    // on print condition for vat
                    if(value.VAT == 1){
                        value.VATLABEL ='Yes';
                    }
                    else{
                        value.VATLABEL ='No';
                    }
                    
                });

                $scope.isLoading = false;

                $scope.Calculate_Items_Amount();

            }, function(err){
                Global.Alert(err.statusText,'System');
                $scope.isLoading = false;
            })

            $scope.DISABLECLICK = 'unclick';
        }
        else{

            // new
            $scope.isLoading = true;
            $http.post( Global.BaseUrl() + 'invoicing/id-po-order-items-list', {CUSTOMERID:$scope.FORM.CUSTOMERID, ORDERID:$scope.FORM.ORDERID}, Global.AjaxConfig()).then(function(response){

                $scope.FORM.DETAILS = response.data.LIST;
                angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                    value.ITEMID            = parseInt(value.ITEMID);
                    value.UNITID            = parseInt(value.UNITID);
                    value.QUANTITY          = parseInt(value.QUANTITY);
                    value.STOCKOUTQUANTITY  = parseInt(value.STOCKOUTQUANTITY);
                    // invoice quantity set value from stockout quantity temporary adjustment
                    value.INVOICEQUANTITY   = parseInt(value.STOCKOUTQUANTITY);
                    value.VAT               = value.VAT == 1? true : false; 

                    if(value.DELIVEREDQUANTITY == null){
                        value.DELIVEREDQUANTITY = 0;
                    }

                    if( value.VAT ){
                        // get net of vat for inclusive
                        value.AMOUNT =  parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE);
                        // net of vat = amount / 1.12
                        value.NETOFVAT = parseFloat(value.AMOUNT) / parseFloat( '1.' + value.VATVALUE );
                        // vat amount = amount - netofvat
                        value.VATAMOUNT = parseFloat(value.AMOUNT) - parseFloat(value.NETOFVAT);
                    }
                    else{
                        // get net of vat for exclusive
                        value.NETOFVAT = parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE);
                        // vat amount = (quantity * price) * 0.12
                        value.VATAMOUNT = ( parseInt(value.INVOICEQUANTITY) * parseFloat(value.PRICE) ) * parseFloat( value.VATVALUE / 100 );
                        // amount = net of vat + vat amount
                        value.AMOUNT = value.NETOFVAT + value.VATAMOUNT;
                    }
                  
                });

                $scope.isLoading = false;

                $scope.Calculate_Items_Amount();

            }, function(err){
                Global.Alert(err.statusText,'System');
                $scope.isLoading = false;
            })

        }

    }

    $scope.Change_Order_No_Items = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'invoicing/change-order-no-items',{FORM: $scope.FORM, CUSTOMERID:$scope.FORM.CUSTOMERID, ORDERID:$scope.FORM.ORDERID, PONO:$scope.FORM.PONO}, Global.AjaxConfig()).then(function(response){ 

            $scope.FORM.DETAILS  = response.data.LIST;
            $scope.FORM.POSTED = $scope.FORM.POSTED ? true : false;

            $scope.FORM.TOTALAMOUNT = 0;
            angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                value.ORDEREDBY        = parseInt(value.ORDEREDBY);
                value.ITEMID           = parseInt(value.ITEMID);
                value.PRICE            = parseFloat(value.PRICE);
                value.VAT              = value.VAT == 1? true : false;
                value.QUANTITY         = parseInt(value.QUANTITY);
                value.STOCKOUTDATE     = new Date(value.STOCKOUTDATE);
                value.STOCKOUTQUANTITY = parseInt( value.STOCKOUTQUANTITY );

                if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

                    $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
                }

                // check new id for new add details from existing pono in stockout
                if(value.ID == null){
                    value.ID = 0;
                    value.STOCKOUTQUANTITY = 0;
                }

                if(value.RECEIVEDQUANTITY == null){
                    value.RECEIVEDQUANTITY = 0;
                }

                if($scope.FORM.ID == 0){
                    value.STOCKOUTQUANTITY = 0;
                }

                if( value.VAT ){

                    // get net of vat for inclusive
                    // amount = (quantity x price)
                    value.AMOUNT =  parseInt(value.STOCKOUTQUANTITY) * parseFloat(value.PRICE);

                    // net of vat = amount / 1.12
                    value.NETOFVAT = parseFloat(value.AMOUNT) / parseFloat( '1.' + value.VATVALUE );

                    // vat amount = amount - netofvat
                    value.VATAMOUNT = parseFloat(value.AMOUNT) - parseFloat(value.NETOFVAT);

                    $scope.FORM.TOTALAMOUNT += parseFloat(value.AMOUNT);
                }
                else{

                    // get net of vat for exclusive
                    value.NETOFVAT = parseInt(value.STOCKOUTQUANTITY) * parseFloat(value.PRICE);

                    // vat amount = (quantity * price) * 0.12
                    value.VATAMOUNT = ( parseInt(value.STOCKOUTQUANTITY) * parseFloat(value.PRICE) ) * parseFloat( value.VATVALUE / 100 );
                    
                    // amount = net of vat + vat amount
                    value.AMOUNT = value.NETOFVAT + value.VATAMOUNT;

                    $scope.FORM.TOTALAMOUNT += parseFloat(value.AMOUNT);
                }

                $scope.Calculate_Items();
            });

            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
        
    }

    $scope.Change_Value_Items = function () {
        if($scope.optionValue == 'stockout'){
           $scope.stockout = true;
           $scope.order = true;
        }else{
            $scope.stockout = false;
            $scope.order = false;
        }
    }

    $scope.Get_CSI_No = function(){  

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'invoicing/csi-list', Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            let si = 0;
            angular.forEach($scope.dataSource, function(v,k){
                if(v.CSINO == $scope.FORM.CSINO){

                    $scope.FORM.CSINO = parseInt( $scope.FORM.CSINO ) + 1;
                    si = $scope.FORM.CSINO;
                }
            })

            // notify if csino duplicated
            if(si > 0){
                $scope.CSI_Notification();
            }

            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false; 
        })
    }

    $scope.CSI_Notification = function(ev){
        $mdDialog.show(
            $mdDialog.alert()
            .parent(angular.element(document.querySelector('#popupContainer')))
            .clickOutsideToClose(true)
            .title('Notification')
            .textContent('The SI No you tried to enter is already exist and done increment to 1.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    } 

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Invoicing($routeParams.PID);
            // $scope.Get_Form_Data_Order($routeParams.PID);
        }
        else{
            Global.Edit_Set_Me(0);
        }
        CustomersList.Load_Customers();
        UsersList.Load_Users();
        ItemsList.Load_Items();

        $scope.Identify_User_Category();
        
    }

})