app.controller('PageSalesInventoryController',function ($scope, $filter, $http, $mdDialog, Global){

    Global.Set_Page('Sales Inventory');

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
    $scope.data1 = [];

    $scope.filterData = {
        isHideNoQty: false,
    };

    $scope.summary = {
        totalSO_Qty: 0,
        totalStock_Qty: 0,
        totalInvoice_Qty: 0,
        totalInvoice_Amt: 0
    }

    $scope.Search_Form = function(){
   
        Global.Page().isLoading = true;
        
        $http.post( Global.BaseUrl() + 'sales/sales-inventory-report', Global.Form_Date_String_Format($scope.search), Global.AjaxConfig()).then(function(response){
            
            $scope.data1 = [];

            response.data.forEach((v)=>{
                v.SO_QTY = v.SO_QTY != null ? parseInt(v.SO_QTY) : 0;
                v.ST_QTY = v.ST_QTY != null ? parseInt(v.ST_QTY) : 0;
                v.INVOICE_QTY = v.INVOICE_QTY != null ? parseInt(v.INVOICE_QTY) : 0;
                v.TOTAL_AMOUNT = v.TOTAL_AMOUNT != null ? parseFloat(v.TOTAL_AMOUNT).decimal : 0;

                $scope.data1.push(v);
            })

            $scope.Change_Filter();
            
            Global.Page().isLoading = false;
            $scope.search.isView = false;
            
        }, function(err){ 
            Global.Alert(err.statusText);
            Global.Page().isLoading = false;
            $scope.search.isView = false;
        })
    }


    $scope.Change_Filter = function(){
        
        $scope.data = [];

        $scope.data1.forEach((v)=>{

            if( $scope.filterData.isHideNoQty ){
                if( (v.SO_QTY + v.INVOICE_QTY) > 0 ){
                    $scope.data.push(v);
                }
            }
            else{
                $scope.data.push(v);
            }
        })

        $scope.Init_Summary();
    }

    
    $scope.Init_Summary = function(){

        $scope.summary.totalSO_Qty = 0;
        $scope.summary.totalStock_Qty = 0;
        $scope.summary.totalInvoice_Qty = 0;
        $scope.summary.totalInvoice_Amt = 0;  
        
        $scope.data.forEach((v)=>{
            $scope.summary.totalSO_Qty += v.SO_QTY;
            $scope.summary.totalStock_Qty += v.ST_QTY;
            $scope.summary.totalInvoice_Qty += v.INVOICE_QTY;
            $scope.summary.totalInvoice_Amt += v.TOTAL_AMOUNT;
        })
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