app.controller('FormCustomersController',function ($scope, $mdDialog, $element, $filter, $http, $routeParams, $location, ClientList, SalesRepresentativeList, Global){

    Global.pagetitle = 'Customers | Customer Details';
    $scope.FORM.H_CUSTOMERS = true;

    $scope.isLoading = false; 
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();
    }
    
    $scope.FORM = {
        ID: 0,
        SALESREPID: '',
        DATEREGISTERED: $filter('date')(new Date(), 'MM/dd/yyyy'),
        NAME: '',
        REPRESENTATIVE: '',
        DESIGNATION: '',
        TIN: '',
        CLIENTID: 1,
        REPMOBILENO: '',
        ADDRESS: '',
        CONTACTPERSON: '',
        MOBILENO: '', 
        POSITION: '',
        EMAIL: '',
        OTHERCONTACTPERSON: '',
        OTHERMOBILENO: '',
        OTHERPOSITION: '',
        OTHEREMAIL: '',
        CUSTOMER: true,
        isSubmit: false     
    }

    let setdate = new Date();
    let prevdate = $filter('date')( setdate.setDate(setdate.getDate() - 7), 'MM/dd/yyyy');

    $scope.search = { 
        name: '',
        datefrom: new Date(prevdate),
        dateto: new Date(),
        limit: 20,
        current: 1
    }

    $scope.SearchSales = '';

    $scope.ClearSearchSales = function () {
        $scope.SearchSales = '';
    }
 
    $element.find('input').on('keydown', function (ev) {
        ev.stopPropagation();
    })

    $scope.Sales_Reprentative_List = function(){ 
        return SalesRepresentativeList.List(); 
    }

    $scope.Client_List = function(){ 
        return ClientList.List(); 
    }

    $scope.Get_Current_User = function(){
        $scope.FORM.SALESREPID = GLOBAL_USER_ID;
        $scope.NAME = GLOBAL_NAME;
    }

    $scope.Get_Assessment = function (ev, FORM) { 

        $mdDialog.show({
            templateUrl: 'views/dialog_assessment.html',
            locals:{dataToPass : FORM},
            clickOutsideToClose: true,
            fullscreen: true, 
            controller: function($scope,dataToPass){

                $scope.PASS = dataToPass;
                $scope.cancel = function () {
                  $mdDialog.cancel();
                };
            },
        })
    };

    $scope.Get_Form_Data_Customers = function(ID){
        
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'customers/get-form-customers-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.ACTIVE         = $scope.FORM.ACTIVE == 1? true : false;
            $scope.FORM.MOBILENO       = parseInt($scope.FORM.MOBILENO);
            $scope.FORM.OTHERMOBILENO  = parseInt($scope.FORM.OTHERMOBILENO);
            $scope.FORM.DATEREGISTERED = $filter('date')($scope.FORM.CREATEDDATETIME, 'MM/dd/yyyy');
            $scope.FORM.ASSESSMENTDATE = $filter('date')($scope.FORM.ASSESSMENTDATE, 'MMMM dd, yyyy');
            
            if($scope.FORM.DATEPROPOSAL == null){
                $scope.FORM.DATEPROPOSAL = '';
            }
            else{
                $scope.FORM.DATEPROPOSAL = new Date($scope.FORM.DATEPROPOSAL);
            }

            if($scope.FORM.DATEPRESENTATION == null){
                $scope.FORM.DATEPRESENTATION = '';
            }
            else{
                $scope.FORM.DATEPRESENTATION = new Date($scope.FORM.DATEPRESENTATION);
            }

            $scope.Customer_Invoice_List();

            $scope.FORM.CUSTOMER = true;
            $scope.FORM.isSubmit = false;
            $scope.isLoading = false;

            Global.Edit_Set_Me(ID);
            $scope.Edit_Me(); 

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false; 
        })
    }

    $scope.Customer_Invoice_List = function(){

        $scope.DATE_FROM = $filter('date')($scope.search.datefrom, 'yyyy-MM-dd');
        $scope.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd');
        
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'customers/customer-invoice-list',{DATE_FROM:$scope.DATE_FROM, DATE_TO:$scope.DATE_TO, ID:$scope.FORM.ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.LIST = response.data.LIST;

            $scope.FORM.COUNT        = 0;
            $scope.FORM.TOTALAMOUNT  = 0;
            $scope.FORM.TOTALPAYMENT = 0;
            $scope.FORM.TOTALBALANCE = 0;
            angular.forEach($scope.LIST,function(val,key,obj){

                val.POSTED       = val.POSTED == 1? true : false;
                val.DELIVERYDATE = $filter('date')(val.DELIVERYDATE, 'MM/dd/yyyy');

                // footer totals
                $scope.FORM.COUNT        = $scope.LIST.length;
                $scope.FORM.TOTALAMOUNT += parseFloat(val.TOTALAMOUNT);

                if(val.SUBTOTAL == null){

                    $scope.GET_AMOUNT   = 0;
                    $scope.GET_SUBTOTAL = 0;
                } 
                else{
                    $scope.GET_AMOUNT   = val.AMOUNT;
                    $scope.GET_SUBTOTAL = val.SUBTOTAL;
                }

                $scope.GET_BALANCE        = parseFloat($scope.GET_AMOUNT) - parseFloat($scope.GET_SUBTOTAL);
                $scope.FORM.TOTALPAYMENT += parseFloat($scope.GET_SUBTOTAL);
                $scope.FORM.TOTALBALANCE += parseFloat($scope.GET_BALANCE);

            });  

            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    $scope.Submit_Form_Customers = function(){

        $scope.FORM.SETDATEPROPOSAL     = $filter('date')($scope.FORM.DATEPROPOSAL, 'yyyy-MM-dd');
        $scope.FORM.SETDATEPRESENTATION = $filter('date')($scope.FORM.DATEPRESENTATION, 'yyyy-MM-dd');

        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'customers/submit-customers',$scope.FORM, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            } 
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/customers');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }

    $scope.Get_Customer = function(){  

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'customers/filter-customer-list', Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            angular.forEach($scope.dataSource, function(v,k){
                if(v.CUSTOMERNAME == $scope.FORM.CUSTOMERNAME){

                    $scope.FORM.CUSTOMERNAME = '';
                    $scope.Notification();
                }
            })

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
            .textContent('The customer you tried to enter is already exist.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    }

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Customers($routeParams.PID);
        }
        else{
             Global.Edit_Set_Me(0);
        }

        SalesRepresentativeList.Load_Sales();
        ClientList.Load_Client_Type();
        $scope.Get_Current_User();
    }
    
})