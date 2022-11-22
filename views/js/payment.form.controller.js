app.controller('FormPaymentController',function ($scope, $filter, $element, $http, $routeParams, $mdDialog, $location, Global, CustomersList, ItemsList, OrderedByList, UsersList, BankList, OfficialReceiptList, SalesRepresentativeList, CustomerPurchaseOrderList, InvoiceNoList, CustomerOrderItemsList){

    Global.pagetitle = 'Payment | Payment Details'; 
    $scope.FORM.H_PAYMENT = true;

    $scope.isLoading = false; 
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me(); 
    } 

    $scope.FORM = {
        ID: 0,
        ORNO: '',
        RECEIVEDDATE: new Date(),
        POSTED: false,
        CASH: false,
        CASHAMOUNT: '',
        CHEQUE: false,
        CHEQUEAMOUNT: '',
        CHEQUENO: '',
        CHEQUEBANK: '',
        REMARKS: '',
        UPLOAD:'',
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

    $scope.SearchOrderedBy = '';

    $scope.ClearSearchOrderedBy = function () {
        $scope.SearchOrderedBy = '';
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

    $scope.Add_Payment = function () {

        if($scope.FORM.DETAILS == undefined){
            $scope.FORM.DETAILS = [];
        }
        $scope.FORM.DETAILS.push({
            ID: 0,
            ORNO: '',
            CUSTOMERNAME: '',
            POSTEDDATETIME: '',
            PAY: '',
            EWT: '',
            NETAMOUNT: '',
            TYPE:'',
            CHEQUENO:'',
            CHEQUEDATETIME:''
        });

    }

    $scope.Change_Item = function (DETAIL) {

        // identify if ORNO already exist in payments
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'payment/identify-or-no', {ID: $scope.FORM.ID}, Global.AjaxConfig()).then(function(response){
            
            $scope.IDENTIFIED = response.data.LIST;
            angular.forEach($scope.IDENTIFIED, function(value,key){
                angular.forEach($scope.FORM.DETAILS,function(v,k,o){

                    // new orno on details
                    if(v.ID == 0){

                        // check if orno already exist in paymentdetails
                        if(v.ORNO == value.ORNO){
                            $scope.Notification();
                            $scope.FORM.DETAILS.splice(k,1);
                        }
                    }
                });
            })
            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })

        OfficialReceiptList.List().map((v) => {

            if(DETAIL.ORNO == v.ORNO){

                if(v.CHEQUE == 0){
                    DETAIL.TYPE = 'Cash';
                }
                else{
                    DETAIL.TYPE = 'Cheque';
                }
        
                if(v.CHEQUEDATETIME == null){
                    DETAIL.CHEQUEDATETIME = '';
                }
                else{
                    DETAIL.CHEQUEDATETIME =  $filter('date')( v.CHEQUEDATETIME , 'MM/dd/yyyy');
                }

                DETAIL.INVOICEID      = v.INVOICEID;
                DETAIL.CUSTOMERID     = v.CUSTOMERID;
                DETAIL.CUSTOMERNAME   = v.CUSTOMERNAME;
                DETAIL.RECEIPTPOSTEDDATETIME = $filter('date')( v.POSTEDDATETIME , 'MM/dd/yyyy');
                DETAIL.PAY            = v.PAY;
                DETAIL.EWT            = v.EWT;
                DETAIL.NETAMOUNT      = v.NETAMOUNT;
                DETAIL.CHEQUE         = v.CHEQUE;        
                DETAIL.CHEQUENO       = v.CHEQUENO;
                
            }
        }) 

        $scope.Calculate_Payment();
    }

    $scope.Notification = function(ev){
        $mdDialog.show(
            $mdDialog.alert()
            .parent(angular.element(document.querySelector('#popupContainer')))
            .clickOutsideToClose(true)
            .title('Notification')
            .textContent('OR No already Paid.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    }

    $scope.Remove_Items = function(k){

        if ($scope.FORM.DETAILS[k].ID > 0) { 

            $scope.FORM.DETAILS[k].CANCELLED = !$scope.FORM.DETAILS[k].CANCELLED; 

            var confirm = $mdDialog.confirm()
            .title('Confirmation')
            .htmlContent('Would you like to remove <strong>'+ $scope.FORM.DETAILS[k].ORNO +'</strong> ORNO?')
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
                $scope.Calculate_Payment();
                Global.Toast('REMOVE');
             
            }, 
            function(){ 
                
            });

        }
        else{ 
            $scope.FORM.DETAILS.splice(k,1); 
        }

    }

    $scope.Official_Receipt_List = function(){
        return OfficialReceiptList.List();       
    }

    $scope.Load_Official_Receipt = function(){
        OfficialReceiptList.Load_Receipt($scope.FORM); 
    }

    $scope.Change_Sales_Rep = function(){

        $scope.FORM.DETAILS.map((v) => {
            if(v.ID > 0){
                $scope.FORM.CDETAILS.push(v.ID);
            }
        } )
        $scope.FORM.DETAILS = [];

        OfficialReceiptList.Load_Receipt($scope.FORM);
    }

    $scope.Sales_Reprentative_List = function(){ 
        return SalesRepresentativeList.List(); 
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

    $scope.Zoom_Payment_Image = function (ev, VIEW) { 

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

    $scope.Submit_Form_Payment = function(e){

        e.preventDefault();
        $scope.FORM.isSubmit = true;
        var fd = new FormData();
        if($routeParams.PID > 0 ){
            fd.append('ID',$routeParams.PID);
        }
        fd.append('ORDEREDBY',$scope.FORM.ORDEREDBY);
        fd.append('RECEIVEDDATE',$filter('date')($scope.FORM.RECEIVEDDATE, 'yyyy-MM-dd') );
        fd.append('POSTED',$scope.FORM.POSTED);
        fd.append('REMARKS',$scope.FORM.REMARKS);
        fd.append('TOTALAMOUNT',$scope.FORM.TOTALAMOUNT);
        fd.append('CANCELLED',$scope.FORM.CANCELLED);
        fd.append('file',$scope.FORM.UPLOAD);
        fd.append('DETAILS',JSON.stringify($scope.FORM.DETAILS));
        fd.append('CDETAILS',JSON.stringify($scope.FORM.CDETAILS));
        fd.append('REMOVEITEM',JSON.stringify($scope.FORM.REMOVEITEM));

        $http.post( Global.BaseUrl() +'payment/submit-payment',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/payment');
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

        $http.post( Global.BaseUrl() +'payment/submit-file-upload',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != ''){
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

    $scope.Calculate_Payment = function () { 

        if( $scope.FORM != null ){

            $scope.FORM.TOTALAMOUNT = 0;
            angular.forEach( $scope.FORM.DETAILS, function(val,key,obj){ 
     
                $scope.FORM.TOTALAMOUNT += parseFloat( val.NETAMOUNT );
            }); 
            
        }
        else{
            console.log('Not calculated');
        }

    } 

    $scope.Get_Form_Data_Payment = function(ID){ 
        
        $scope.isLoading = true; 
        $http.post( Global.BaseUrl() +'payment/get-form-payment-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.POSTED   = $scope.FORM.POSTED == 1? true : false;
            $scope.FORM.POSTED = $scope.FORM.POSTED ? true : false; 
            $scope.FORM.RECEIVEDDATE   = new Date($scope.FORM.RECEIVEDDATE);

            if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

                $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
            }

            if($scope.FORM.UPLOAD == null ){
                $scope.FORM.readUpload = 0;
            } 

            if($scope.FORM.POSTEDDATETIME ==null){
                $scope.FORM.POSTEDDATETIME = '';
            }
            else{
                $scope.FORM.POSTEDDATETIME = new Date($scope.FORM.POSTEDDATETIME);
            }

            angular.forEach($scope.FORM.DETAILS,function(value,key,obj){

                $scope.FORM.RECEIPTPOSTEDDATETIME = new Date( $scope.FORM.RECEIPTPOSTEDDATETIME );

                if(value.CHEQUEDATETIME == null){
                    value.CHEQUEDATETIME='';
                }

                if(value.CHEQUE == 0){
                    value.TYPE = 'Cash';
                }
                else{
                    value.TYPE = 'Cheque';
                }

            });  

             // load receipt id/no
            $scope.Load_Official_Receipt();
            $scope.Calculate_Payment(); 

            $scope.FORM.CDETAILS = [];
            $scope.FORM.isSubmit = false; 
            $scope.isLoading = false;

            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        }) 
    }


    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Payment($routeParams.PID);
        }
        else{
            Global.Edit_Set_Me(0);
        }

        OfficialReceiptList.Load_Receipt();
        BankList.Load_Bank();
        SalesRepresentativeList.Load_Sales();
        $scope.Calculate_Payment(); 

    }

})