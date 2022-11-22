app.controller('FormOrdersController',function ($scope, $timeout, $element, $filter, $http, $routeParams, $mdDialog, $location, Global, CustomersList, StatusList, CustomerOrderItemsList, OrderedByList, UsersList){

    Global.pagetitle = 'Sales Order | Order Details';
    $scope.FORM.H_ORDERS = true; 

    $scope.isAdmin = true;

    Global.Page().title = 'Sales Order';
    Global.Page().activebutton = 'sales order';

    $scope.isLoading = false;  
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();
    } 
 
    $scope.Do_Reload = function(){
        location.reload();
    }  
    
    $scope.FORM = {
        ID: 0,
        CUSTOMERNAME: '',
        NAME: '',
        WITHPONO: true,  
        PONO: '',
        ITEM_NAME: '',
        QUANTITY: '', 
        DETAILS: null,
        STATUSDETAILS: null, 
        ORDEREDBY: 0,
        TOTALVATAMOUNT:0,
        TOTALNETOFVAT:0, 
        TOTALAMOUNT:0,
        NEWORDERED: true,
        TARGETDELIVERY: new Date(),  
        PODATE: new Date(),
        TERMS: 30,
        UPLOAD: '',
        POSTED: false,
        CANCELLED: false,
        REMOVEITEM:[],  
        isSubmit: false     
    } 
 
    $scope.MSG = {
        DATEFROM:'',
        DATETO:'',
        STATUS: false,
        MESSAGE:''
    }

    $scope.search = { 
        name: '',  
        limit: 20, 
        current: 1    
    }

    $scope.SearchCustomer = '';
    $scope.SearchOrdered = '';

    $scope.ClearSearchCustomer = function () {
        $scope.SearchCustomer = '';
    }

    $scope.ClearSearchOrderedBy = function () {
        $scope.SearchOrdered = '';
    } 

    $element.find('input.dpsearch').on('keydown', function (ev) {
        ev.stopPropagation();
    }) 

    $scope.Users_List = function(){        
        return UsersList.Users_List();
    }

    $scope.LinkToPrevious = function(){        
        history.back();
    }

    $scope.checkAll = function(){
        $scope.checkall = true; 
    }

    $scope.Identify_User_Category = function(){  
        
        $scope.USERCATEGORIES = GLOBAL_USER_CATEGORIES;
        if($scope.USERCATEGORIES == 2 || $scope.USERCATEGORIES == 3 ){
            $scope.CATEGORYVALUE = 1;
        }
        else{
            $scope.CATEGORYVALUE = 0;
        }
      
    } 

    $scope.SelectFile = function (e) {
        
        var reader = new FileReader();
        reader.onload = function (e) {
            $scope.PreviewImage = e.target.result;
            $scope.$apply();
        };
        reader.readAsDataURL(e.target.files[0]);
    };

    $scope.Zoom_Order_Image = function (ev, VIEW) { 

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

    // dialog pop up
    $scope.New_Status = function (ev, VIEW) {  

        $mdDialog.show({
            templateUrl: 'views/dialog_add_status.html',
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

    // dialog pop up
    $scope.New_Order_Acknowledge = function (ev, VIEW) {  

        $mdDialog.show({
            templateUrl: 'views/dialog_add_order_acknowledge.html',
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

    $scope.Checkbox_Posted = function(){
        if($scope.FORM.POSTED) {
            $scope.FORM.POSTED = $scope.FORM.POSTED == 1 ? true : false;
            $scope.FORM.POSTEDDATETIME = new Date();
        } 
        else{
            $scope.FORM.POSTEDDATETIME = '';
        }
    }

    // display order status once posted
    $scope.Display_Order_Status = function(){
        if($scope.FORM.POSTED) {
            $scope.ONHIDE = '';
        } 
        else{
            $scope.ONHIDE = "on-hide";
        }
    } 

    $scope.Add_Item = function () {
        if($scope.FORM.DETAILS == undefined){
            $scope.FORM.DETAILS = [];
        }
        $scope.FORM.DETAILS.push({
            ID:0,
            ITEMID:null,
            UNITID: 0,
            HEADERID: $routeParams.PID,
            QUANTITY:1,
            PRICE:0,
            VAT:'',
            VATAMOUNT:0,
            NETOFVAT:0,
            AMOUNT:0
        });
        $scope.Load_Customers_Items();
        $scope.Calculate_Items();
    }

    $scope.Add_Status = function () {
        if($scope.FORM.STATUSDETAILS == undefined){
            $scope.FORM.STATUSDETAILS = [];
        }
        $scope.FORM.STATUSDETAILS.push({
            ID:0,
            STATUSID:0,
            DATE: new Date(),
            REMARKS: ''
        });
    }

    $scope.Remove_Status = function(k){

        if ($scope.FORM.STATUSDETAILS[k].ID > 0) { 

            $scope.FORM.STATUSDETAILS[k].CANCELLED = !$scope.FORM.STATUSDETAILS[k].CANCELLED; 

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .htmlContent('Would you like to cancelled <strong>'+ $scope.FORM.STATUSDETAILS[k].STATUS +'</strong> status?')
            .ariaLabel('Delete Item')
            .ok('Yes')
            .cancel('No');

            $mdDialog.show(confirm).then(function() {

                k.isDeleting = true;
                $http.post( Global.BaseUrl() + 'orders/order-status-cancel',{ID: $scope.FORM.STATUSDETAILS[k].ID}, Global.AjaxConfig()).then(function(response){
                    
                    k.isDeleting = false;
                    $scope.FORM.STATUSDETAILS.splice(k,1); 
                    Global.Toast('Remove');
        
                }, function(err){
                    Global.Alert(err.statusText,'System');
                    k.isDeleting = false;
                })
            }, 
            function(){ 
                
            });

        }
        else{ 
            $scope.FORM.STATUSDETAILS.splice(k,1); 
        } 

    }

    $scope.Change_Item = function (DETAIL) {

        CustomerOrderItemsList.List().map((v) => {
            if(v.ITEMID==DETAIL.ITEMID){
                DETAIL.PRICE    = v.PRICE;
                DETAIL.UNITID   = v.UNITID;
                DETAIL.UNIT     = v.UNIT;
                DETAIL.VAT      = v.VAT == 1? true : false;
                DETAIL.VATVALUE = v.VATVALUE;
                DETAIL.VATAMOUNT = 0;
                DETAIL.NETOFVAT = 0;
                DETAIL.AMOUNT   = 0;

                if( DETAIL.VAT ){

                    // get net of vat for inclusive
                    // amount = (quantity x price)
                    DETAIL.AMOUNT =  parseInt(DETAIL.QUANTITY) * parseFloat(DETAIL.PRICE);

                    // net of vat = amount / 1.12
                    DETAIL.NETOFVAT = parseFloat(DETAIL.AMOUNT) / parseFloat( '1.' + DETAIL.VATVALUE );

                    // vat amount = amount - netofvat
                    DETAIL.VATAMOUNT = parseFloat(DETAIL.AMOUNT) - parseFloat(DETAIL.NETOFVAT);
                }
                else{

                    // get net of vat for exclusive
                    // net of vat = quantity * price
                    DETAIL.NETOFVAT = parseInt(DETAIL.QUANTITY) * parseFloat(DETAIL.PRICE);

                    // vat amount = (quantity * price) * 0.12
                    DETAIL.VATAMOUNT = ( parseInt(DETAIL.QUANTITY) * parseFloat(DETAIL.PRICE) ) * parseFloat( DETAIL.VATVALUE / 100 );
                    
                    // amount = net of vat + vat amount
                    DETAIL.AMOUNT = DETAIL.NETOFVAT + DETAIL.VATAMOUNT;
                }
                
            }
        })

        $scope.Calculate_Items();
        $scope.Calculate_Items_If_Edit();
        $scope.Load_Customers_Items();
    }

    $scope.Calculate_Items = function () {  

        if( $scope.FORM != null ){

            $scope.FORM.TOTALVATAMOUNT = 0;
            $scope.FORM.TOTALNETOFVAT  = 0;
            $scope.FORM.TOTALAMOUNT = 0;

            angular.forEach( $scope.FORM.DETAILS, function(val,key){ 
                if( !val.CANCELLED){
                    $scope.FORM.TOTALVATAMOUNT += parseFloat(val.VATAMOUNT);
                    $scope.FORM.TOTALNETOFVAT  += parseFloat(val.NETOFVAT);
                    $scope.FORM.TOTALAMOUNT    += parseFloat(val.AMOUNT);
                }
            });

            $scope.Calculate_Items_If_Edit();
        }
        else{
            console.log('Not calculated');

            $scope.Calculate_Items_If_Edit();
        }
    }  

    $scope.Calculate_Items_If_Edit = function (k) { 

        $scope.FORM.TOTALVATAMOUNT = 0;
        $scope.FORM.TOTALNETOFVAT  = 0;
        $scope.FORM.TOTALAMOUNT    = 0;

        angular.forEach( $scope.FORM.DETAILS, function(val,key){ 

            $scope.FORM.TOTALVATAMOUNT += parseFloat(val.VATAMOUNT);
            $scope.FORM.TOTALNETOFVAT  += parseFloat(val.NETOFVAT);
            $scope.FORM.TOTALAMOUNT    += parseFloat(val.AMOUNT);

            val.VAT = val.VAT == 1? true : false;
        });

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

    $scope.Submit_Form_Orders = function(e){

        e.preventDefault();
        $scope.FORM.isSubmit = true;
        var fd = new FormData();
        if($routeParams.PID > 0 ){
            fd.append('ID',$routeParams.PID);
        }
        fd.append('CUSTOMERID',$scope.FORM.CUSTOMERID);
        fd.append('ORDEREDBY',$scope.FORM.ORDEREDBY);
        fd.append('POSTED',$scope.FORM.POSTED == 1 ? true : false);
        fd.append('TARGETDELIVERY',$filter('date')($scope.FORM.TARGETDELIVERY, 'yyyy-MM-dd') );
        fd.append('PODATE',$filter('date')($scope.FORM.PODATE, 'yyyy-MM-dd') );
        fd.append('WITHPONO',$scope.FORM.WITHPONO);
        fd.append('PONO',$scope.FORM.PONO);
        fd.append('TERMS',$scope.FORM.TERMS);
        fd.append('REMARKS',$scope.FORM.REMARKS);
        fd.append('DETAILS',JSON.stringify($scope.FORM.DETAILS));
        fd.append('STATUSDETAILS',JSON.stringify($scope.FORM.STATUSDETAILS));
        fd.append('TOTALVATAMOUNT',$scope.FORM.TOTALVATAMOUNT);
        fd.append('TOTALNETOFVAT',$scope.FORM.TOTALNETOFVAT);
        fd.append('TOTALAMOUNT',$scope.FORM.TOTALAMOUNT);
        fd.append('file',$scope.FORM.UPLOAD);
        fd.append('CANCELLED',$scope.FORM.CANCELLED);
        fd.append('REMOVEITEM',JSON.stringify($scope.FORM.REMOVEITEM));

        $http.post( Global.BaseUrl() +'orders/submit-orders',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/orders');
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

        $http.post( Global.BaseUrl() +'orders/submit-file-upload',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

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

    // get inputs data on edit/view
    $scope.Get_Form_Data_Orders = function(ID){
        
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'orders/get-form-orders-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.WITHPONO    = $scope.FORM.WITHPONO    == 1? true : false;
            $scope.FORM.POSTED      = $scope.FORM.POSTED      == 1? true : false;
            $scope.FORM.ORDERED     = $scope.FORM.ORDERED     == 1? true : false;
            $scope.FORM.ACKNOWLEDGE = $scope.FORM.ACKNOWLEDGE == 1? true : false;
            $scope.FORM.ONPROCESS   = $scope.FORM.ONPROCESS   == 1? true : false;
            $scope.FORM.FORPICKUP   = $scope.FORM.FORPICKUP   == 1? true : false;
            $scope.FORM.FORDELIVERY = $scope.FORM.FORDELIVERY == 1? true : false; 
            $scope.FORM.POSTED    = $scope.FORM.POSTED      ? true : false ;

            if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

                $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
            }

            if($scope.FORM.UPLOAD == null ){
                $scope.FORM.readUpload = 0;
            }

            if( $scope.FORM.POSTEDDATETIME == null){
                $scope.FORM.POSTEDDATETIME = '';
            }
            else{
                $scope.FORM.POSTEDDATETIME = new Date($scope.FORM.POSTEDDATETIME);
            }
            
            angular.forEach($scope.FORM,function(value,key,obj){ 
                $scope.FORM.PONO           = parseInt($scope.FORM.PONO);
                $scope.FORM.TERMS          = parseInt($scope.FORM.TERMS);
                $scope.FORM.PODATE         = new Date($scope.FORM.PODATE);
                $scope.FORM.TARGETDELIVERY = new Date($scope.FORM.TARGETDELIVERY);

                // execute if not admin( a category 3)
                if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){
                    // execute if not own the sales order
                    if( $scope.FORM.ORDEREDBY != GLOBAL_USER_ID){
                        $scope.NOTOWNER = 'unclick';
                    }
                    else{
                        $scope.OWNER = 'unclick';
                    }
                    $scope.VIEW = 'view';
                }
            }); 

            angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                value.VAT      = value.VAT == 1? true : false;
                value.QUANTITY = parseInt(value.QUANTITY);
                value.ITEMID   = parseInt(value.ITEMID);
                value.UNITID   = parseInt(value.UNITID);
                value.NETOFVAT = parseFloat(value.NETOFVAT);

            });   

            angular.forEach($scope.FORM.STATUSDETAILS,function(value,key,obj){
                value.STATUSID = parseInt(value.STATUSID);
                value.DATE     = new Date(value.DATE);
            });
 
            $scope.FORM.isSubmit = false; 
            $scope.isLoading = false;

            $scope.Load_Customers_Items();
            $scope.Customer_Order_Items_List();
            $scope.Calculate_Items_If_Edit();
            $scope.Checkbox_Posted();
            $scope.Display_Order_Status();
            $scope.Load_Status_List();
      
            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        }) 
    }

    // get inputs data on edit/view
    $scope.Get_Order_Acknowledge = function(ID){
        
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'orders/get-order-acknowledge',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.MSG = response.data.MSG;

            angular.forEach($scope.MSG,function(value,key,obj){

                $scope.MSG.DATEFROM = new Date(value.DATEFROM);
                $scope.MSG.DATETO   = new Date(value.DATETO);     
                $scope.MSG.STATUS   = value.STATUS == 1? true : false;
                $scope.MSG.MESSAGE  = value.MESSAGE;    
            }); 
 
            $scope.MSG.isSubmit = false; 
            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        }) 
    }

    $scope.Get_Purchase_Order = function(){  

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'orders/purchase-order-list', Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            let po = 0;
            angular.forEach($scope.dataSource, function(v,k){
                if(v.PONO == $scope.FORM.PONO){
        
                    $scope.FORM.PONO = parseInt( $scope.FORM.PONO ) + 1;
                    po = $scope.FORM.PONO;
                }
            })

            // notify if csino duplicated
            if(po > 0){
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
            .textContent('The Sales Order No you tried to enter is already in exist, and done increment to 1 value.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    }

    $scope.Customers_List = function(){  
        return CustomersList.Customers_List();
    }

    $scope.Status_List = function(){  
        return StatusList.List();
    }

    $scope.Load_Status_List = function(){  
        return StatusList.Load_Status();
    }

    $scope.Customer_Order_Items_List = function(){ 
        return CustomerOrderItemsList.List(); 
    }

    $scope.Load_Customers_Items = function(){
        CustomerOrderItemsList.Load_CustomerOrderItems($scope.FORM.CUSTOMERID);
    }

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Orders($routeParams.PID);
            $scope.Get_Order_Acknowledge($routeParams.PID)
        }
        else{
            Global.Edit_Set_Me(0);
        }
        CustomersList.Load_Customers();
        UsersList.Load_Users();
        StatusList.Load_Status();
        $scope.Display_Order_Status();
        $scope.Identify_User_Category();

        if(GLOBAL_USER_CATEGORIES != 3){
            $scope.isAdmin = false;
            $scope.Calculate_Items();
            $scope.FORM.ORDEREDBY  = GLOBAL_USER_ID;
            $scope.ORDERED_NAME    = GLOBAL_NAME;
        }
        
    }

})