app.controller('FormStockOutController',function ($scope, $http, $element, $filter, $routeParams, $mdDialog, $location, Global, CustomersList, ItemsList, OrderedByList, UsersList, OrderIDList, CustomerStockOutItemsList){

    Global.Set_Page('Stock Out | Form');
    Global.pagetitle = 'Stock Out | Stock Out Details';
    $scope.FORM.H_STOCKOUT = true;  

    $scope.isLoading = false; 
    $scope.Edit_Me = function(){ 
        return Global.Edit_Get_Me();   
    } 
 
    $scope.FORM = {
        ID: 0,
        ORDERID:0, 
        CUSTOMERNAME: '',
        NAME: '',
        ORDERID:'',
        ITEM_NAME: '',  
        QUANTITY: '',
        TOTALAMOUNT: 0,
        EXISTPONO:0,
        ORDERSTATUSCOUNT: 0,
        DETAILS: null,
        CURRENTPONO:[],
        REMOVEITEM:[],
        CURRENTORDER:'',
        CURRENTDETAILS:[],
        isSubmit: false      
    }

    $scope.search = {
        name: '', 
        limit: 20,   
        current: 1  
    }

    $scope.SearchCustomer = '';
    $scope.SearchORDERID  = '';

    $scope.ClearSearchCustomer = function () {
        $scope.SearchCustomer = '';
    }

    $scope.ClearSearchORDERID = function () {
        $scope.SearchORDERID = '';
    }

    $element.find('input').on('keydown', function (ev) {
        ev.stopPropagation();
    })    

    $scope.Posted_Date = function () {
        if ($scope.FORM.POSTED) {
            $scope.FORM.POSTEDDATETIME = new Date();
        }
        else{
            $scope.FORM.POSTEDDATETIME = '';
        }
    }

    $scope.Customers_List = function(){        
        return CustomersList.Customers_List();
    }
    
    $scope.Users_List = function(){        
        return UsersList.Users_List();
    }

    $scope.Change_Item = function (DETAIL) {

        Customer_Stock_Out_Items_List.List().map((v) => {
            if(v.ITEMID==DETAIL.ITEMID){
                DETAIL.PRICE    = v.PRICE;
                DETAIL.QUANTITY = v.QUANTITY;
                DETAIL.UNIT     = v.UNIT;
                DETAIL.RECEIVEDQUANTITY = v.RECEIVEDQUANTITY;
            }
        })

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
    

    $scope.Submit_Form_Stock_Out = function(){

        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'stockout/submit-stockout',$scope.FORM, Global.AjaxConfig()).then(function(response){

            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/stockout');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false; 
        })

    }

    // retrieve customer(ID) on edit only
    $scope.Get_Form_Data_Stock_Out = function(ID){ 

        $scope.isLoading = true; 
        $http.post( Global.BaseUrl() +'stockout/get-form-stockout-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.POSTED = $scope.FORM.POSTED == 1? true : false;

            $scope.FORM.ORDERID = JSON.parse($scope.FORM.ORDERID);

            $scope.FORM.isSubmit = false; 
            $scope.isLoading = false;

            $scope.DISABLECLICK = 'unclick';
 
            // call to load dropdown order id
            $scope.Load_Order_ID_Display();

            // call to load order items on table
            $scope.Get_Stock_Out_Items();

            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        }) 
    } 

    $scope.Order_ID_List = function(){ 
        return OrderIDList.List();
    }

    $scope.Load_Order_ID = function(){

        $scope.FORM.ORDERID = '';
        $scope.FORM.DETAILS = [];
        $scope.Calculate_Items();
        
        OrderIDList.Load_Order_ID_List($scope.FORM);
        $scope.Load_Stock_Out_Items();
    }

    $scope.Load_Order_ID_Display = function(){
        OrderIDList.Load_Order_ID_List($scope.FORM);
        $scope.Load_Stock_Out_Items();
    }

    // display customer order items
    $scope.Customer_Stock_Out_Items_List = function(){ 
        return CustomerStockOutItemsList.List(); 
    }

    // filter order items based on customer id
    $scope.Load_Stock_Out_Items = function(){
        CustomerStockOutItemsList.Load_Customer_Stock_Out_Items($scope.FORM.CUSTOMERID); 
    }

    $scope.Notification = function(ev){
        $mdDialog.show(
            $mdDialog.alert()
            .parent(angular.element(document.querySelector('#popupContainer')))
            .clickOutsideToClose(true)
            .title('Notification')
            .textContent('The quantity you tried to enter should not greater than from SO & Received total quantity.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    } 

    $scope.Calculate_Items = function () { 

        if( $scope.FORM != null ){

            $scope.FORM.RECEIVED_STOCK_QUANTITY  = 0;
            $scope.FORM.TOTALAMOUNT = 0;

            angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                value.PRICE        = parseFloat(value.PRICE);
                value.VAT          = value.VAT == 1? true : false;
                value.QUANTITY     = parseInt(value.QUANTITY);
                value.STOCKOUTDATE = new Date(value.STOCKOUTDATE);

                value.AMOUNT    = 0;
                value.NETOFVAT  = 0;
                value.VATAMOUNT = 0;

                $scope.FORM.RECEIVED_STOCK_QUANTITY = parseInt(value.RECEIVEDQUANTITY) + parseInt(value.STOCKOUTQUANTITY);

                // filter invoice quantity should not greater than to stock out quantity
                if( $scope.FORM.RECEIVED_STOCK_QUANTITY > value.QUANTITY ){

                    $scope.Notification();
                    value.STOCKOUTQUANTITY = parseInt(value.QUANTITY) - parseInt(value.RECEIVEDQUANTITY);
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

            });
      
        }
        else{
            console.log('Not calculated');
        }
    }
    
    // stock out details, grid rows when search active 
    $scope.Get_Stock_Out_Items = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'stockout/get-stock-out-items', {FORM:$scope.FORM, ID:$scope.FORM.ID, CUSTOMERID:$scope.FORM.CUSTOMERID},  Global.AjaxConfig()).then(function(response){
        
            $scope.FORM.DETAILS  = response.data.LIST;
            $scope.FORM.POSTED = $scope.FORM.POSTED ? true : false;

            $scope.FORM.TOTALAMOUNT=0;
            angular.forEach($scope.FORM.DETAILS,function(value,key,obj){
                value.ORDEREDBY        = parseInt(value.ORDEREDBY);
                value.ITEMID           = parseInt(value.ITEMID);
                value.PRICE            = parseFloat(value.PRICE);
                value.VAT              = value.VAT == 1? true : false;
                value.QUANTITY         = parseInt(value.QUANTITY);
                value.STOCKOUTQUANTITY = parseInt(value.STOCKOUTQUANTITY);

                $scope.FORM.TOTALAMOUNT += parseFloat(value.AMOUNT);

                if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

                    $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
                }
    

                // null received quantity, if no saved stock quantity already
                if(value.RECEIVEDQUANTITY == null){
                    value.RECEIVEDQUANTITY = 0;
                }

                if(value.STOCKOUTQUANTITY == null){
                    value.STOCKOUTQUANTITY = 0;
                }

            });

            if( $scope.FORM.POSTEDDATETIME == null){
                $scope.FORM.POSTEDDATETIME = '';
            }
            else{
                $scope.FORM.POSTEDDATETIME = new Date($scope.FORM.POSTEDDATETIME);
            }

            $scope.Get_Current_Details();

            $scope.isLoading = false;
        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
        
    }

    $scope.Change_Stock_Out_Items = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'stockout/change-stock-out-items',{FORM: $scope.FORM, CUSTOMERID:$scope.FORM.CUSTOMERID, PONO:$scope.FORM.PONO}, Global.AjaxConfig()).then(function(response){ 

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

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Stock_Out($routeParams.PID);
        }
        else{
            Global.Edit_Set_Me(0);
        }

        CustomersList.Load_Customers();
        UsersList.Load_Users();
    }

})