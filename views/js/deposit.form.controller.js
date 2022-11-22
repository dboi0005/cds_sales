app.controller('FormDepositController',function ($scope, $element, $filter, $http, $routeParams, $mdDialog, $location, Global, CustomersList, ItemsList, BankList, OrderedByList, UsersList, DepositList, PaymentList, OfficialReceiptList, SalesRepresentativeList, CustomerPurchaseOrderList, InvoiceNoList, CustomerOrderItemsList){

    Global.pagetitle = 'Deposit | Deposit Details';
    $scope.FORM.H_DEPOSIT = true;  

    $scope.isAdmin = true;
 
    $scope.isLoading = false; 
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();
    } 

    $scope.FORM = {
        ID: 0,
        DEPOSITDATE: new Date(),
        POSTED: false,
        PAYMENTID:'',
        AMOUNT: '',
        BANKRECEIPT: '',
        REMARKS: '',
        UPLOAD:'',
        isSubmit: false     
    }

    $scope.search = { 
        name: '', 
        limit: 20, 
        current: 1 
    }
 
    $scope.SearchPayment = '';
    $scope.SearchDeposit = '';

    $scope.ClearSearchPayment = function () {
        $scope.SearchPayment = '';
    }

    $scope.ClearSearchDeposit = function () {
        $scope.SearchDeposit = '';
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

    $scope.Payment_List = function(){        
        return PaymentList.List();
    }

    $scope.Load_Payment_List = function(){        
        return PaymentList.Load_Payment_No($scope.FORM);
    }

    $scope.Deposit_List = function(){        
        return DepositList.List();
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

    $scope.Zoom_Deposit_Image = function (ev, VIEW) { 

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

    $scope.Submit_Form_Deposit = function(e){

        e.preventDefault();
        $scope.FORM.isSubmit = true;
        var fd = new FormData();
        if($routeParams.PID > 0 ){
            fd.append('ID',$routeParams.PID);
        }
        fd.append('PAYMENTID',$scope.FORM.PAYMENTID);
        fd.append('DEPOSITBY',$scope.FORM.DEPOSITBY);
        fd.append('DEPOSITDATE',$filter('date')($scope.FORM.DEPOSITDATE, 'yyyy-MM-dd') );
        fd.append('POSTED',$scope.FORM.POSTED);
        fd.append('AMOUNT',$scope.FORM.AMOUNT);
        fd.append('BANKRECEIPT',$scope.FORM.BANKRECEIPT); 
        fd.append('BANKID',$scope.FORM.BANKID);
        fd.append('REMARKS',$scope.FORM.REMARKS);
        fd.append('CANCELLED',$scope.FORM.CANCELLED);
        fd.append('file',$scope.FORM.UPLOAD); 

        $http.post( Global.BaseUrl() +'deposit/submit-deposit',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/deposit');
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

        $http.post( Global.BaseUrl() +'deposit/submit-file-upload',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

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

    $scope.Get_Form_Data_Deposit = function(ID){ 
        
        $scope.isLoading = true; 
        $http.post( Global.BaseUrl() +'deposit/get-form-deposit-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.POSTED   = $scope.FORM.POSTED == 1? true : false;
            $scope.FORM.POSTED = $scope.FORM.POSTED ? true : false;

            $scope.FORM.AMOUNT      = parseFloat( $scope.FORM.AMOUNT );
            $scope.FORM.BANKRECEIPT = parseFloat( $scope.FORM.BANKRECEIPT );
            $scope.FORM.DEPOSITDATE = new Date( $scope.FORM.DEPOSITDATE );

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

            // execute if not admin( a category 3)
            if(GLOBAL_USER_CATEGORIES != 3){
                // execute if not own the deposit
                if( $scope.FORM.DEPOSITBY != GLOBAL_USER_ID){
                    $scope.NOTOWNER = 'unclick';
                }
                else{
                    $scope.OWNER = 'unclick';
                }
                $scope.VIEW = 'view';
            }

             $scope.Load_Payment_List();

            $scope.FORM.isSubmit = false; 
            $scope.isLoading = false;
           
            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        }) 
    }

    $scope.Get_Payment_Amount = function(){ 
        
        $scope.isLoading = true; 
        $http.post( Global.BaseUrl() +'deposit/get-payment-amount',{PAYMENTID:$scope.FORM.PAYMENTID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORMAMOUNT = response.data.FORM;
            $scope.FORM.AMOUNT = parseFloat($scope.FORMAMOUNT.TOTALAMOUNT);

            $scope.FORMAMOUNT.isSubmit = false; 
            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        }) 
    }

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Deposit($routeParams.PID);
        }
        else{
            Global.Edit_Set_Me(0);
        }

        PaymentList.Load_Payment_No();
        DepositList.Load_Users();
        BankList.Load_Bank();
        $scope.Load_Payment_List();

        if(GLOBAL_USER_CATEGORIES != 3){
            $scope.isAdmin = false;
            $scope.FORM.DEPOSITBY  = GLOBAL_USER_ID;
            $scope.DEPOSIT_NAME    = GLOBAL_NAME;
        }
    }

})