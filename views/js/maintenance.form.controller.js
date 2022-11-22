app.controller('FormMaintenanceController',function ($scope, $filter, $element, $http, $routeParams, $mdDialog, $location, Global, CustomersList, ItemsList, MaintenanceStatusList, OrderedByList, UsersList, OfficialReceiptList, SalesRepresentativeList, CustomerPurchaseOrderList, InvoiceNoList, CustomerOrderItemsList){

    Global.pagetitle = 'Maintenance | Maintenance Details';
    $scope.FORM.H_MAINTENANCE = true;

    $scope.isLoading = false; 
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();
    } 

    $scope.FORM = {
        ID: 0,
        CUSTOMERID: '',
        MACHINE: '',
        STATUSID: '',
        MAINTENANCEDATE: new Date(),
        POSTED: false,
        DESCRIPTION: '',
        UPLOAD:'',
        isSubmit: false     
    }

    $scope.search = { 
        name: '', 
        limit: 20, 
        current: 1 
    }

    $scope.SearchCustomer = '';
    $scope.SearchItem = '';

    $scope.ClearSearchCustomer = function () {
        $scope.SearchCustomer = '';
    }

    $scope.ClearSearchItem = function () {
        $scope.SearchItem = '';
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

    $scope.Items_List = function(){         
        return ItemsList.Items_List();
    }

    $scope.Maintenance_Status_List = function(){         
        return MaintenanceStatusList.List();
    }

    $scope.Official_Receipt_List = function(){        
        return OfficialReceiptList.List();
    }

    // display customer order items
    $scope.Sales_Reprentative_List = function(){ 
        return SalesRepresentativeList.List(); 
    }

    // filter order items based on CUSTOMER ID
    $scope.Load_Sales_Reprentative = function(){
        SalesRepresentativeList.Load_Sales($scope.FORM.ORNO); 
    }

    $scope.SelectFile = function (e) {

        var reader = new FileReader();
        reader.onload = function (e) {
            $scope.PreviewImage = e.target.result;
            $scope.$apply();
        };
        reader.readAsDataURL(e.target.files[0]);
    };

    // dialog pop up 
    $scope.Zoom_Maintenance_Image = function (ev, VIEW) { 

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
        fd.append('CUSTOMERID',$scope.FORM.CUSTOMERID);
        fd.append('MACHINE',$scope.FORM.MACHINE);
        fd.append('POSTED',$scope.FORM.POSTED);
        fd.append('STATUSID',$scope.FORM.STATUSID);
        fd.append('MAINTENANCEDATE',$filter('date')($scope.FORM.MAINTENANCEDATE, 'yyyy-MM-dd') );
        fd.append('DESCRIPTION',$scope.FORM.DESCRIPTION);
        fd.append('file',$scope.FORM.UPLOAD);
        fd.append('CANCELLED',$scope.FORM.CANCELLED);

        $http.post( Global.BaseUrl() +'maintenance/submit-maintenance',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/maintenance');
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
        fd.append('DESCRIPTION',$scope.FORM.DESCRIPTION);
        fd.append('file',$scope.FORM.UPLOAD);

        $http.post( Global.BaseUrl() +'maintenance/submit-file-upload',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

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

    $scope.Get_Form_Data_Maintenance = function(ID){ 
        
        $scope.isLoading = true; 
        $http.post( Global.BaseUrl() +'maintenance/get-form-maintenance-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.POSTED   = $scope.FORM.POSTED == 1? true : false
            $scope.FORM.POSTED = $scope.FORM.POSTED ? true : false;
            $scope.FORM.COST     = parseFloat($scope.FORM.COST);

            if(GLOBAL_USER_CATEGORIES != 2 && GLOBAL_USER_CATEGORIES != 3){

                $scope.FORM.readOnly    = $scope.FORM.POSTED      ? true : false ;
            }

            if($scope.FORM.UPLOAD == null ){
                $scope.FORM.readUpload = 0;
            }

            $scope.FORM.MAINTENANCEDATE = new Date( $scope.FORM.MAINTENANCEDATE ); 

            if( $scope.FORM.POSTEDDATETIME == null){
                $scope.FORM.POSTEDDATETIME = '';
            }
            else{ 
                $scope.FORM.POSTEDDATETIME = new Date(  $scope.FORM.POSTEDDATETIME );
            }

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
            $scope.Get_Form_Data_Maintenance($routeParams.PID);
        }
        else{
            Global.Edit_Set_Me(0);
        }
        CustomersList.Load_Customers();
        ItemsList.Load_Items();
        MaintenanceStatusList.Load_Status();
    }

})