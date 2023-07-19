app.controller('PageSalesRegisterController',function ($scope, $filter, $http, $mdDialog, Global){

    Global.Set_Page('Sales Register');

    // set weekly date by default
    var curr  = new Date();
    var first = curr.getDate() - curr.getDay();
    var last = first + 6;

    $scope.search = {
        dateFrom: new Date(curr.setDate(first)),
        dateTo: new Date(curr.setDate(last)),
        name: '', 
        isView: false
    }


    $scope.data = [];

    $scope.summary = {
        totalQty: 0,
        totalVat: 0,
        totalAmount: 0,
        totalCosting: 0,
        differenceAmt: 0
    }


    $scope.Search_Form = function(){

        Global.Page().isLoading = true;
        
        $http.post( Global.BaseUrl() + 'sales/sales-register-report', Global.Form_Date_String_Format($scope.search), Global.AjaxConfig()).then(function(response){
            
            $scope.data = [];

            response.data.forEach((v)=>{
                if(typeof v.DELIVERYDATE != 'object'){ v.DELIVERYDATE = new Date(v.DELIVERYDATE); }

                v.QUANTITY = v.QUANTITY != null ? parseInt(v.QUANTITY) : 0;
                v.PRICE = v.PRICE != null ? parseFloat(v.PRICE).decimal : 0;
                v.VATAMOUNT = v.VATAMOUNT != null ? parseFloat(v.VATAMOUNT).decimal : 0;
                v.AMOUNT = v.AMOUNT != null ? parseFloat(v.AMOUNT).decimal : 0;
                v.COSTING = v.COSTING != null ? parseFloat(v.COSTING).decimal : 0;
                v.COSTING_AMOUNT = v.COSTING_AMOUNT != null ? parseFloat(v.COSTING_AMOUNT).decimal : 0;

                v.AVATAR = Global.Avatar_Check(v.AVATAR);
                
                $scope.data.push(v);
            })

            $scope.Init_Summary();
            
            Global.Page().isLoading = false;
            $scope.search.isView = false;
            
        }, function(err){ 
            Global.Alert(err.statusText);
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        })
    }


    $scope.Init_Summary = function(){

        $scope.summary.totalQty = 0;
        $scope.summary.totalVat = 0;
        $scope.summary.totalAmount = 0; 
        $scope.summary.totalCosting = 0; 
        $scope.summary.differenceAmt = 0; 
        
        $scope.data.forEach((v)=>{
            $scope.summary.totalQty += v.QUANTITY;
            $scope.summary.totalVat += v.VATAMOUNT;
            $scope.summary.totalAmount += v.AMOUNT;
            $scope.summary.totalCosting += v.COSTING_AMOUNT;
        })

        
        $scope.summary.differenceAmt = $scope.summary.totalAmount - $scope.summary.totalCosting ; 
    }


    $scope.Init = function(){        
        $scope.Search_Form();
        $scope.Privilege();
    }  

    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isPurchasing || Global.Me().isSales || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/error');
        }
    }

})