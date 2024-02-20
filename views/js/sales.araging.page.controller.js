app.controller('PageSalesARAgingController',function ($scope, $filter, $q, $http, Global, CustomerServices, ReceiptServices){

    Global.Set_Page('AR Aging');


    // set weekly date by default
    var curr  = new Date();
    var first = curr.getDate() - curr.getDay();
    var last = first + 6;

    $scope.search = {
        dateFrom: new Date(curr.setDate(first)),
        dateTo: new Date(curr.setDate(last)),
        customerID: null,
        machineID: null,
        name: '',
        customerName: '',
        className: '',
        isView: false,
        paidStatus: 'ALL'
    }


    $scope.data = [];

    $scope.summary = {
        total_Count: 0,
        total_Amt: 0,
        total_Paid: 0,
        total_Bal: 0,
        total_030: 0,
        total_3160: 0,
        total_6190: 0,
        total_91over: 0,
        total_Post: 0,
        total_Unpost: 0
    }

    $scope.Search_Form = function(){
   
        Global.Page().isLoading = true;
        
        $http.post( Global.BaseUrl() + 'sales/sales-ar-aging-report', Global.Form_Date_String_Format($scope.search), Global.AjaxConfig()).then(function(response){
            
            $scope.data = [];

            response.data.forEach((v)=>{
                v.ID = parseInt(v.ID);

                if(typeof v.DELIVERYDATE != 'object'){ v.DELIVERYDATE = new Date(v.DELIVERYDATE); }
                v.AGING = v.AGING != null ? parseInt(v.AGING).decimal : 0;

                v.TOTALVATAMOUNT = v.TOTALVATAMOUNT != null ? parseFloat(v.TOTALVATAMOUNT).decimal : 0;
                v.TOTALNETOFVAT = v.TOTALNETOFVAT != null ? parseFloat(v.TOTALNETOFVAT).decimal : 0;
                v.TOTALAMOUNT = v.TOTALAMOUNT != null ? parseFloat(v.TOTALAMOUNT).decimal : 0;
                v.PAIDAMOUNT = v.PAIDAMOUNT != null ? parseFloat(v.PAIDAMOUNT).decimal : 0;

                v.POSTED = parseInt(v.POSTED) == 1 ? true : false;

                v.AVATAR = Global.Avatar_Check(v.AVATAR);
                
                if( $scope.data.filter(v1 => v1.CUSTOMERNAME == v.CUSTOMERNAME && v1.SALESREPNAME == v.SALESREPNAME).length > 0 ){

                    $scope.data.forEach((v1)=>{
                        if( v1.CUSTOMERNAME == v.CUSTOMERNAME && v1.SALESREPNAME == v.SALESREPNAME ){
                            v1.INVOICES.push({
                                ID: v.ID,
                                CSINO: v.CSINO,
                                DELIVERYDATE: v.DELIVERYDATE,
                                AGING: v.AGING,
                                TOTALVATAMOUNT: v.TOTALVATAMOUNT,
                                TOTALNETOFVAT: v.TOTALNETOFVAT,
                                TOTALAMOUNT: v.TOTALAMOUNT,
                                PAIDAMOUNT: v.PAIDAMOUNT,
                                DAYS030: 0,
                                DAYS3160: 0,
                                DAYS6190: 0,
                                DAYS91OVER: 0,
                                POSTED: v.POSTED
                            })
                        }
                    })
                }
                else{

                    $scope.data.push({
                        CUSTOMERNAME: v.CUSTOMERNAME,
                        SALESREPNAME: v.SALESREPNAME,
                        DESIGNATION: v.DESIGNATION,
                        FLCHAR: v.FLCHAR,
                        AVATAR: v.AVATAR,
                        INVOICES: [{
                            ID: v.ID,
                            CSINO: v.CSINO,
                            DELIVERYDATE: v.DELIVERYDATE,
                            AGING: v.AGING,
                            TOTALVATAMOUNT: v.TOTALVATAMOUNT,
                            TOTALNETOFVAT: v.TOTALNETOFVAT,
                            TOTALAMOUNT: v.TOTALAMOUNT,
                            PAIDAMOUNT: v.PAIDAMOUNT,
                            BALANCE: v.TOTALAMOUNT - v.PAIDAMOUNT,
                            DAYS030: 0,
                            DAYS3160: 0,
                            DAYS6190: 0,
                            DAYS91OVER: 0,
                            POSTED: v.POSTED
                        }],
                        sub_Count: 0,
                        sub_Amt: 0,
                        sub_Bal: 0,
                        sub_Paid: 0,
                        sub_030: 0,
                        sub_3160: 0,
                        sub_6190: 0,
                        sub_91over: 0
                    })
                } 
                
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

        $scope.summary.total_Count = 0;  
        $scope.summary.total_Amt = 0;  
        $scope.summary.total_Paid = 0;  
        $scope.summary.total_Bal = 0;  
        $scope.summary.total_030 = 0;  
        $scope.summary.total_3160 = 0;  
        $scope.summary.total_6190 = 0;  
        $scope.summary.total_91over = 0;  
        $scope.summary.total_Post = 0;
        $scope.summary.total_Unpost = 0;
        
        $scope.data.forEach((v)=>{

            v.sub_Count = 0;
            v.sub_Amt = 0;
            v.sub_Paid = 0;
            v.sub_Bal = 0;
            v.sub_030 = 0;
            v.sub_3160 = 0;
            v.sub_6190 = 0;
            v.sub_91over = 0;

            v.INVOICES.forEach((v1)=>{
                v1.BALANCE =  (v1.TOTALAMOUNT - v1.PAIDAMOUNT).decimal;

                if( v1.BALANCE > 0 ){
                    if( v1.AGING > 90 ){ v1.DAYS91OVER += v1.BALANCE; }
                    else if( v1.AGING > 60 ){ v1.DAYS6190 += v1.BALANCE; }
                    else if( v1.AGING > 30 ){ v1.DAYS3160 += v1.BALANCE; }
                    else { v1.DAYS030 += v1.BALANCE; }
                }
                else{
                    v1.AGING = 0;
                    v1.DAYS030 = 0;
                    v1.DAYS3160 = 0;
                    v1.DAYS6190 = 0;
                    v1.DAYS91OVER = 0;
                }

                v.sub_Count += 1;
                v.sub_Amt += v1.TOTALAMOUNT;
                v.sub_Paid += v1.PAIDAMOUNT;
                v.sub_Bal += v1.BALANCE;
                v.sub_030 += v1.DAYS030;
                v.sub_3160 += v1.DAYS3160;
                v.sub_6190 += v1.DAYS6190;
                v.sub_91over += v1.DAYS91OVER;

                $scope.summary.total_Count += 1;
                $scope.summary.total_Amt += v1.TOTALAMOUNT;
                $scope.summary.total_Paid += v1.PAIDAMOUNT;
                $scope.summary.total_Bal += v1.BALANCE;
                $scope.summary.total_030 += v1.DAYS030;
                $scope.summary.total_3160 += v1.DAYS3160;
                $scope.summary.total_6190 += v1.DAYS6190;
                $scope.summary.total_91over += v1.DAYS91OVER;

                if( v1.POSTED ){ $scope.summary.total_Post += 1; }
                else{ $scope.summary.total_Unpost += 1; }
            })            
        })
    }
    
    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }
    

    $scope.View_OR_Logs = function(ID){
        ReceiptServices.View_Invoice_OR_Logs(ID);
    }

    $scope.Init = function(){
        
        Global.Page().isLoading = true;
        
        $q.all([
            CustomerServices.Load_List()
        ]).then((function(result){
            
            Global.Page().isLoading = false;

            $scope.Search_Form();
            $scope.Privilege();
        }))
    }  

    $scope.Privilege = function(){

        if( Global.Me().isEngineer || Global.Me().isPurchasing || Global.Me().isSales || Global.Me().isLogistics ){
            Global.Alert('Sorry, you dont have privilege');
            $location.url('/error');
        }
    }

})