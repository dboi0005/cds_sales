app.controller('FormInvoicingController',function ($scope, $http, $q, $filter, $routeParams, $mdDialog, $location, 
    Global, InvoicingServices, CustomerServices, UsersServices, ItemsServices, PricesServices, FileServices, LogServices){

    Global.Set_Page('Invoicing | Form', '#!/invoicing');
    
    $scope.Me = function(){
        return Global.Me();
    }

    $scope.search_CUSTOMER = '';
    $scope.search_INVOICESALESREP = '';

    $scope.FORM = {
        ID: 0,
        CUSTOMERID: null,
        SALESREPID: null,
        SOURCETYPE: 'STOCK-OUT',
        STOCKOUTID: null,
        ORDERID: null,
        CSINO: null,
        DELIVERYDATE: null,
        TERMS: null,
        POSTED: false,
        POSTEDDATETIME: null,
        CREATEDDATETIME: new Date(),
        TOTALVATAMOUNT: 0,
        TOTALAMOUNT: 0,
        REMARKS: '',
        ISPAID: false,
        ISPARTIAL: false,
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

    $scope.ItemsServices_List = function(ITEM){
        var temp = [];
        
        if( ITEM.SEARCH_ITEM.length > 0  ){
            temp = $filter('filter')(ItemsServices.List(),{ITEM_NAME: ITEM.SEARCH_ITEM});
        }
        else if( ITEM.ITEMID == null ){
            temp = $filter('filter')(ItemsServices.List(),{ITEM_NAME: ITEM.SEARCH_ITEM});
        }
        else{
            temp = $filter('filter')(ItemsServices.List(),{ID: ITEM.ITEMID}, true);
        }

        return $filter('limitTo')(temp, 50);
    }

    

    $scope.Change_Customer = function(){

        CustomerServices.List().forEach((v)=>{
            if( (Global.Me().isAdmin || Global.Me().isAccounting) && v.ID == $scope.FORM.CUSTOMERID ){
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
                $scope.FORM.REMOVE_DETAILS.push({ID: v.ID , SOID: v.SOID});
            }
        })

        $scope.FORM.DETAILS = [];
        $scope.Calc_Detail();

        Global.Toast('Detail Reset.');
    }


    $scope.Change_Source = function(){

        if( $scope.FORM.SOURCETYPE == 'DI'){
            $scope.FORM.STOCKOUTID = null;
            $scope.FORM.ORDERID = null;
            $scope.FORM.isDI = true;
        }
        else{
            $scope.FORM.isDI = false;
        }
    }


    $scope.Add_Detail = function(){

        $scope.FORM.DETAILS.push({
            ID: 0,
            INVOICEID:  $scope.FORM.ID,
            SOID: null,
            STID: null,
            STDID: null,
            ITEMID: null,
            STOCKOUTQUANTITY: 0,
            INVOICEQUANTITY: 0,
            QUANTITY: 1,
            MAX_QUANTITY: 1000,
            PRICE: 0,
            VAT: false,
            NETOFVAT: 0,
            VATAMOUNT: 0,
            AMOUNT: 0,
            CANCELLED: false,
            SEARCH_ITEM: ''
        })
    }

    $scope.Change_Detail_Item = function(ITEM){

        $filter('filter')(PricesServices.List(),{CUSTOMERID: $scope.FORM.CUSTOMERID}).forEach((v)=>{
            if(v.ITEMID == ITEM.ITEMID){
                ITEM.PRICE = v.PRICE;
                ITEM.VAT = v.VAT;
                ITEM.VATVALUE = v.VATVALUE;
                ITEM.PRICE = v.PRICE;
            }
        })

        ITEM.SEARCH_ITEM = '';

        $scope.Calc_Detail();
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

            templateUrl: 'views/dialog_invoice_select_source_item.html',
            locals:{
                CUSTOMERID : $scope.FORM.CUSTOMERID,
                SALESREPID : $scope.FORM.SALESREPID,
            },
            clickOutsideToClose: false,
            fullscreen: true,

            controller: function($scope, $mdDialog, $filter, CUSTOMERID, SALESREPID, Global, InvoicingServices){

                $scope.isLoading = true;

                $scope.row = 0;
                $scope.limit = 40;
                $scope.isMore = true;
                $scope.data = [];

                $scope.Search_More = function(){

                    $scope.isLoading = true;

                    InvoicingServices.Load_List_Customer_SO({
                        CUSTOMERID: CUSTOMERID,
                        SALESREPID: SALESREPID,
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
            
            var noNotInclude = 0;

            answer.forEach((v)=>{
                
                if( $scope.FORM.DETAILS.filter(v1 => v1.STID == v.STID && v1.STDID == v.STDID ).length == 0 ){
                    $scope.FORM.DETAILS.push({
                        ID: null,
                        INVOICEID: $scope.FORM.ID,
                        SOID: v.SOID,
                        STID: v.STID,
                        STDID: v.STDID,
                        ITEMID: v.ITEMID,
                        ITEM_NAME: v.ITEM_NAME,
                        UNIT: v.UNIT,
                        CODE: v.CODE,
                        STOCKOUTQUANTITY: v.QUANTITY,
                        INVOICEQUANTITY: v.INVOICE_QTY,
                        QUANTITY: v.QUANTITY - v.INVOICE_QTY,
                        MAX_QUANTITY: v.QUANTITY - v.INVOICE_QTY,
                        PRICE: v.PRICE,
                        VAT: v.VAT,
                        NETOFVAT: 0,
                        VATAMOUNT: 0,
                        AMOUNT: 0,
                        CANCELLED: false,
                        SEARCH_ITEM: ''
                    })
                }
                else{
                    noNotInclude += 1;
                }             
            })

            if( noNotInclude > 0){
                Global.Alert(noNotInclude +' items not included because its already added.');
            }

            $scope.Calc_Detail();

        }, function () {
           
        });
    }

    $scope.Calc_Detail = function(){

        $scope.FORM.TOTALVATAMOUNT = 0;
        $scope.FORM.TOTALNETOFVAT = 0;
        $scope.FORM.TOTALAMOUNT = 0;

        $scope.FORM.DETAILS.forEach((v)=>{
            if( !v.CANCELLED ){

                v.AMOUNT = (v.PRICE * v.QUANTITY).decimal;
    
                if( v.VAT ){
                    v.NETOFVAT = (v.AMOUNT / 1.12).decimal;
    
                    v.VATAMOUNT = (v.AMOUNT - v.NETOFVAT).decimal;
                }
                else{
                    v.NETOFVAT = v.AMOUNT;
                    v.VATAMOUNT = 0;
                }
            }
            else{
                v.VATAMOUNT = 0;
                v.NETOFVAT = 0;
                v.AMOUNT = 0;
            }   
            
            $scope.FORM.TOTALVATAMOUNT += v.VATAMOUNT;
            $scope.FORM.TOTALNETOFVAT += v.NETOFVAT;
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
        .textContent('Are you sure to un-post transaction Invoice ID. ' + $scope.FORM.ID +'?')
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


    $scope.Upload_File = function(){
        if( $scope.FORM.ID > 0){
            FileServices.Add_File(Global.BaseUrl('invoicing/upload-file/'+ $scope.FORM.ID), false).then(function(result){
                if( result ){
                    $scope.FORM.UPLOAD = Global.BaseUrl(result.UPLOAD);

                    // UPDATE IN THE LIST IF FOUND
                    InvoicingServices.Data().forEach((v)=>{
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
    
    $scope.View_Report = function(){
        FileServices.View_Report(Global.BaseUrl('invoicing/invoice-report/'+ $scope.FORM.ID), 'Invoice Report');
    }

    $scope.Submit_Form = function(e){

        $scope.FORM.isSubmit = true;
       
        $http.post( Global.BaseUrl('invoicing/submit-form'), Global.Form_Date_String_Format($scope.FORM) , Global.httpConfig ).then(function(response){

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

                
				
                if( $scope.FORM.POSTED ){
					
					var SOList = $scope.FORM.DETAILS.map((v)=>{ return v.SOID}).filter((a,b,c) => c.indexOf(a) == b);

                    SOList.forEach((v)=>{
						LogServices.New('SO', v, Global.Me().ID, 'INVOICED'); 
                    })
                    
                    InvoicingServices.Update_Data($scope.FORM);
                    $scope.Init_Form($scope.FORM.ID);
                }
                else{

					var SOList = $scope.FORM.DETAILS.filter((v)=> v.CANCELLED).map((v)=>{ return v.SOID}).filter((a,b,c) => c.indexOf(a) == b);
					
					SOList.forEach((v)=>{
						LogServices.New('SO', v, Global.Me().ID, 'UPDATE INVOICE'); 
                    })

					var SOList1 = $scope.FORM.REMOVE_DETAILS.map((v)=>{ return v.SOID}).filter((a,b,c) => c.indexOf(a) == b);
					SOList1.forEach((v)=>{
						LogServices.New('SO', v, Global.Me().ID, 'UPDATE INVOICE'); 
                    })

					InvoicingServices.Update_Data($scope.FORM);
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

        InvoicingServices.Load_Form(ID).then(function(response){
            if( response ){

                $scope.FORM = response;
                $scope.FORM.isSubmit = false;

                if( $scope.FORM.SOURCETYPE == 'DI'){
                    $scope.FORM.isDI = true;
                }
                else{
                    $scope.FORM.isDI = false;
                }

                $scope.Privilege();
            }
            else{
                Global.Alert('Invalid Data');
                $location.url('/invoicing');
            }

            Global.Page().isLoading = false;
        })
    }

    $scope.Init = function(){

        Global.Page().isLoading = true;
       
        $q.all([
            CustomerServices.Load_List(),
            UsersServices.Load_List(),
            ItemsServices.Load_List(),
            PricesServices.Load_List()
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
            $location.url('/invoicing');
        }
        else if( Global.Me().isSales || Global.Me().isSalesManager){
            if( $scope.FORM.POSTED ){
                $scope.FORM.readOnly = true;

                if( Global.Me().ID != $scope.FORM.SALESREPID ){
                    Global.Alert('Sorry, you dont have privilege to view the record.');
                    $location.url('/invoicing');
                }
            }
            else{
                Global.Alert('Sorry, the transaction still un-posted.');
                $location.url('/invoicing');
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
