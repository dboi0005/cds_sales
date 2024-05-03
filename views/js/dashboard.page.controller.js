app.controller('PageDashboardController',function ($rootScope, $q, $scope, $filter, $http, $mdDialog, Global, UsersServices){

    Global.Set_Page('Dashboard');
    Global.pagetitle = 'Dashboard';

    $scope.Me = function(){
        return Global.Me();
    }

    // set weekly date by default
    var curr  = new Date();
    var first = curr.getDate() - curr.getDay();
    var last = first + 6;

    $scope.search = {
        yearMonth: null,
        year: null,
        month: null,
        userID: null,
        dateFrom: new Date(curr.setDate(first)),
        dateTo: new Date(curr.setDate(last)),
        isView: false
    }
    
    $scope.YearMonth = [];

    $scope.data = {
        row1:{
            MONTH_ORDERS_TOTAL: 0,
            MONTH_ORDERS: 0,
            MONTH_ORDERS_COM: 0,
            ORDERS_GAIN: 0,

            MONTH_SALES_TOTAL: 0,
            MONTH_SALES: 0,
            MONTH_SALES_COM: 0,
            SALES_GAIN: 0,
            
            MONTH_COLLECTION_TOTAL: 0,
            MONTH_COLLECTION: 0,
            MONTH_COLLECTION_COM: 0,
            COLLECTION_GAIN: 0,

            MONTH_DEPOSITED_TOTAL: 0,
            MONTH_DEPOSITED: 0,
            MONTH_DEPOSITED_COM: 0,
            DEPOSITED_GAIN: 0,


        },
        row2: {
            classification: [],
            client: [],
            salesRep: [],
            collection: []
        }
    };

    var chartTopClassItem = null;
    var chartTopClient = null;

    var topColors = ['#2196F3','#4CAF50', '#FFEB3B', '#FF5722', '#E91E63', '#673AB7'];
    // ================

    $scope.Sales_Month = function(){

        return $http.post( Global.BaseUrl('dashboard/sales-month-total'), Global.Form_Date_String_Format($scope.search), Global.AjaxConfig()).then(function(response){
           
            $scope.data.row1.MONTH_ORDERS_TOTAL = parseFloat(response.data.MONTH_ORDERS_TOTAL);
            $scope.data.row1.MONTH_ORDERS = parseFloat(response.data.MONTH_ORDERS);
            $scope.data.row1.MONTH_ORDERS_COM = parseFloat(response.data.MONTH_ORDERS_COM);

            $scope.data.row1.MONTH_SALES_TOTAL = parseFloat(response.data.MONTH_SALES_TOTAL);
            $scope.data.row1.MONTH_SALES = parseFloat(response.data.MONTH_SALES);
            $scope.data.row1.MONTH_SALES_COM = parseFloat(response.data.MONTH_SALES_COM);

            $scope.data.row1.MONTH_COLLECTION_TOTAL = parseFloat(response.data.MONTH_COLLECTION_TOTAL);
            $scope.data.row1.MONTH_COLLECTION = parseFloat(response.data.MONTH_COLLECTION);
            $scope.data.row1.MONTH_COLLECTION_COM = parseFloat(response.data.MONTH_COLLECTION_COM);

            $scope.data.row1.MONTH_DEPOSITED_TOTAL = parseFloat(response.data.MONTH_DEPOSITED_TOTAL);
            $scope.data.row1.MONTH_DEPOSITED = parseFloat(response.data.MONTH_DEPOSITED);
            $scope.data.row1.MONTH_DEPOSITED_COM = parseFloat(response.data.MONTH_DEPOSITED_COM);

            if( $scope.data.row1.MONTH_ORDERS > 0 && $scope.data.row1.MONTH_ORDERS_COM > 0){
                $scope.data.row1.ORDERS_GAIN = (($scope.data.row1.MONTH_ORDERS/$scope.data.row1.MONTH_ORDERS_COM) * 100).decimal - 100;
            }
            else if( $scope.data.row1.MONTH_ORDERS > 0 && $scope.data.row1.MONTH_ORDERS_COM == 0){
                $scope.data.row1.ORDERS_GAIN = 100;
            }
            else{
                $scope.data.row1.ORDERS_GAIN = 0;
            }

            if( $scope.data.row1.MONTH_SALES > 0 && $scope.data.row1.MONTH_SALES_COM > 0){
                $scope.data.row1.SALES_GAIN = (($scope.data.row1.MONTH_SALES/$scope.data.row1.MONTH_SALES_COM) * 100).decimal - 100;
            }
            else if( $scope.data.row1.MONTH_SALES > 0 && $scope.data.row1.MONTH_SALES_COM == 0){
                $scope.data.row1.SALES_GAIN = 100;
            }
            else{
                $scope.data.row1.SALES_GAIN = 0;
            }

            if( $scope.data.row1.MONTH_COLLECTION > 0 && $scope.data.row1.MONTH_COLLECTION_COM > 0){
                $scope.data.row1.COLLECTION_GAIN = (($scope.data.row1.MONTH_COLLECTION/$scope.data.row1.MONTH_COLLECTION_COM) * 100).decimal - 100;
            }
            else if( $scope.data.row1.MONTH_COLLECTION > 0 && $scope.data.row1.MONTH_COLLECTION_COM == 0){
                $scope.data.row1.COLLECTION_GAIN = 100;
            }
            else{
                $scope.data.row1.COLLECTION_GAIN = 0;
            }

            if( $scope.data.row1.MONTH_DEPOSITED > 0 && $scope.data.row1.MONTH_DEPOSITED_COM > 0){
                $scope.data.row1.DEPOSITED_GAIN = (($scope.data.row1.MONTH_DEPOSITED/$scope.data.row1.MONTH_DEPOSITED_COM) * 100).decimal - 100;
            }
            else if( $scope.data.row1.MONTH_DEPOSITED > 0 && $scope.data.row1.MONTH_DEPOSITED_COM == 0){
                $scope.data.row1.DEPOSITED_GAIN = 100;
            }
            else{
                $scope.data.row1.DEPOSITED_GAIN = 0;
            }


            
            return true;
        }, function(err){ 
            Global.Alert(err.statusText,'System'); 
            return false;            
        })
    }

    $scope.Top_Details = function(){


        return $http.post( Global.BaseUrl('dashboard/top-details'), Global.Form_Date_String_Format($scope.search), Global.AjaxConfig()).then(function(response){
           
          
            $scope.data.row2.classification = response.data.CLASSIFICATION;
            $scope.data.row2.client = response.data.CLIENT;
            $scope.data.row2.orderRep = response.data.ORDERREP;
            $scope.data.row2.salesRep = response.data.SALESREP;
            $scope.data.row2.collection = response.data.COLLECTION;

            var totalClassAmt = 0;

            $scope.data.row2.classification.forEach((v)=>{
                v.TOTAL_AMOUNT = v.TOTAL_AMOUNT ? parseFloat(v.TOTAL_AMOUNT) : 0;
                v.TOTAL_QTY = v.TOTAL_QTY ? parseFloat(v.TOTAL_QTY) : 0;
                v.percent = 0;
                totalClassAmt += v.TOTAL_AMOUNT;
            })
            
            $scope.data.row2.classification.forEach((v)=>{
                if( totalClassAmt > 0 ){ v.percent = ((v.TOTAL_AMOUNT / totalClassAmt) * 100).decimal; }
            })

            $scope.data.row2.client.forEach((v)=>{
                v.TOTAL_AMOUNT = v.TOTAL_AMOUNT ? parseFloat(v.TOTAL_AMOUNT) : 0;
                v.COLLECTION_AMOUNT = v.COLLECTION_AMOUNT ? parseFloat(v.COLLECTION_AMOUNT) : 0;
            })

            $scope.data.row2.orderRep.forEach((v)=>{
                v.TOTAL_AMOUNT = v.TOTAL_AMOUNT ? parseFloat(v.TOTAL_AMOUNT) : 0;
                v.AVATAR = Global.Avatar_Check(v.AVATAR);
            })

            $scope.data.row2.salesRep.forEach((v)=>{
                v.TOTAL_AMOUNT = v.TOTAL_AMOUNT ? parseFloat(v.TOTAL_AMOUNT) : 0;
                v.AVATAR = Global.Avatar_Check(v.AVATAR);
            })

            $scope.data.row2.collection.forEach((v)=>{
                v.TOTAL_AMOUNT = v.TOTAL_AMOUNT ? parseFloat(v.TOTAL_AMOUNT) : 0;
                v.AVATAR = Global.Avatar_Check(v.AVATAR);
            })


            //$scope.Update_Top_Client_Chart();
            //$scope.Update_Top_Class_Item_Chart();
            
            return true;
        }, function(err){ 
            Global.Alert(err.statusText,'System'); 
            return false;            
        })
    }


    $scope.Init_Top_Client_Chart = function(){
        
        chartTopClient = new Chart(document.getElementById('topClientChart'), {
            type: 'bar',
            options: {
                responsive: true,                
                indexAxis: 'y',
                elements: {
                    bar: {
                        borderWidth: 2,
                    }
                },
                plugins: {
                    legend:  false,
                    title: {
                      display: false,
                      text: 'Top Client'
                    }
                }
            },
            data: {
              labels: [],
              datasets: [
                {
                  label: 'Top Client',
                  backgroundColor: topColors,
                  data: []
                }
              ]
            }
        });
    }

    
    $scope.Update_Top_Client_Chart = function(){
        

        var labels = $scope.data.row2.client.filter((v,k)=>{ if(k < 3){return v;}}).map((v) =>{ return v.CUSTOMERNAME;});
        var datas = $scope.data.row2.client.filter((v,k)=>{ if(k < 3){return v;}}).map((v) =>{ return v.percent;});

        chartTopClient.data.labels = labels;
        chartTopClient.data.datasets[0].data = datas;
        chartTopClient.update();
    }

    $scope.Init_Top_Class_Item_Chart = function(){
        
        chartTopClassItem = new Chart(document.getElementById('topClassChart'), {
            type: 'polarArea',
            options: {
                responsive: true,                
                scales: {
                    r: {
                      pointLabels: {
                        display: true,
                        centerPointLabels: true,
                        font: {
                          size: 12
                        }
                      }
                    }
                },
                plugins: {
                    legend:  false,
                    title: {
                      display: false,
                      text: 'Top Item Classification'
                    }
                }
            },
            data: {
              labels: [],
              datasets: [
                {
                  label: 'Top Item Classification',
                  backgroundColor: topColors,
                  data: []
                }
              ]
            }
        });
    }

    
    $scope.Update_Top_Class_Item_Chart = function(){        

        var labels = $scope.data.row2.classification.filter((v,k)=>{ if(k < 3){return v;}}).map((v) =>{ return v.MACHINE_NAME.substring(0,10);});
        var datas = $scope.data.row2.classification.filter((v,k)=>{ if(k < 3){return v;}}).map((v) =>{ return v.percent;});

        chartTopClassItem.data.labels = labels;
        chartTopClassItem.data.datasets[0].data = datas;
        chartTopClassItem.update();
    }


    $scope.Load_All = function(){
        Global.Page().isLoading = true;

        $scope.YearMonth.forEach((v)=>{
            if( v.ID == $scope.search.yearMonth){
                $scope.search.year = v.year;
                $scope.search.month = v.month;
            }
        })
        
        $q.all([
            $scope.Sales_Month(),
            $scope.Top_Details(),
        ]).then(function(result){
            
            Global.Page().isLoading = false;
        })
    }


    $scope.View_Deposited = function(){
        $mdDialog.show({
            templateUrl: 'views/dialog_preview_deposited.html',
            locals:{
                SEARCH : Global.Form_Date_String_Format($scope.search)
            },
            clickOutsideToClose: true,
            fullscreen: true,

            controller: function($scope, $mdDialog, $filter, SEARCH, Global){

                $scope.isLoading = true;
                $scope.total_month = 0;
                $scope.total_all = 0;

				$scope.isMore = true;
				$scope.limit = 100;
				$scope.row = 0;
               
                $scope.data = [];
				$scope.dataAll = [];


				$scope.Search_More = function(){

					SEARCH.limit = $scope.limit;
					SEARCH.row = $scope.row;

					$http.post( Global.BaseUrl('dashboard/deposited-list-all'), SEARCH , Global.httpConfig ).then(function(response){
                
						$scope.isLoading = false;
						
						if( response.data.length == 0 ){ $scope.isMore = false;}

						response.data.forEach((v)=>{
							if(typeof v.CHEQUEDATETIME != 'object'){ v.CHEQUEDATETIME = new Date(v.CHEQUEDATETIME); }

							v.CHEQUEAMOUNT = v.CHEQUEAMOUNT == null ? 0 : parseFloat(v.CHEQUEAMOUNT);

							if(typeof v.DEPOSITEDDATE != 'object'){ v.DEPOSITEDDATE = new Date(v.DEPOSITEDDATE); }

							$scope.total_all += v.CHEQUEAMOUNT;

							$scope.dataAll.push(v);
						})

						$scope.row += $scope.limit;

					}, function(err){
                        Global.Alert(err.statusText,'System');
                        $scope.cancel();
                    })
				}
 
                $scope.Init = function(){

                    $scope.isLoading = true;

                    $http.post( Global.BaseUrl('dashboard/deposited-list'), SEARCH , Global.httpConfig ).then(function(response){
                
                        $scope.isLoading = false;
            
                        $scope.data = response.data;
                        
                        $scope.data.forEach((v)=>{
                            if(typeof v.CHEQUEDATETIME != 'object'){ v.CHEQUEDATETIME = new Date(v.CHEQUEDATETIME); }

                            v.CHEQUEAMOUNT = v.CHEQUEAMOUNT == null ? 0 : parseFloat(v.CHEQUEAMOUNT);

                            if(typeof v.DEPOSITEDDATE != 'object'){ v.DEPOSITEDDATE = new Date(v.DEPOSITEDDATE); }

                            $scope.total_month += v.CHEQUEAMOUNT;
                        })

						$scope.Search_More();
            
                    }, function(err){
                        Global.Alert(err.statusText,'System');
                        $scope.cancel();
                    })					

                }

                $scope.cancel = function () {
                  $mdDialog.cancel();
                }
            },

        }).then(function (answer) {           


        }, function () {
           
        });
    }

    $scope.View_Undeposited = function(){
        $mdDialog.show({
            templateUrl: 'views/dialog_preview_undeposited.html',
            locals:{
                SEARCH : Global.Form_Date_String_Format($scope.search)
            },
            clickOutsideToClose: true,
            fullscreen: true,

            controller: function($scope, $mdDialog, $filter, SEARCH, Global){

                $scope.isLoading = true;
                $scope.total_month = 0;
                $scope.total_all = 0;
               
                $scope.data = [];
 
                $scope.Init = function(){

                    $scope.isLoading = true;

                    $http.post( Global.BaseUrl('dashboard/undeposited-list'), SEARCH , Global.httpConfig ).then(function(response){
                
                        $scope.isLoading = false;
            
                        $scope.data = response.data;
                        
                        $scope.data.month.forEach((v)=>{
                            if(typeof v.CHEQUEDATETIME != 'object'){ v.CHEQUEDATETIME = new Date(v.CHEQUEDATETIME); }

                            v.CHEQUEAMOUNT = v.CHEQUEAMOUNT == null ? 0 : parseFloat(v.CHEQUEAMOUNT);

                            $scope.total_month += v.CHEQUEAMOUNT;
                        })

                        $scope.data.all.forEach((v)=>{
                            if(typeof v.CHEQUEDATETIME != 'object'){ v.CHEQUEDATETIME = new Date(v.CHEQUEDATETIME); }

                            v.CHEQUEAMOUNT = v.CHEQUEAMOUNT == null ? 0 : parseFloat(v.CHEQUEAMOUNT);

                            $scope.total_all += v.CHEQUEAMOUNT;
                        })
            
                    }, function(err){
                        Global.Alert(err.statusText,'System');
                        $scope.cancel();
                    })


                }

                $scope.cancel = function () {
                  $mdDialog.cancel();
                }
            },

        }).then(function (answer) {           


        }, function () {
           
        });
    }

    $scope.SalesPerson_List = function(){
        return UsersServices.List().filter(v => v.isSales  );
        
    }


    $scope.Init = function(){

        $q.all([
            UsersServices.Load_List()
        ]).then(function(result){ 
            
            var fromDate = new Date(2000, 0, 1);
            var toDate = new Date();
    
            $scope.search.year = toDate.getFullYear();
            $scope.search.month = toDate.getMonth() + 1;
    
             $scope.search.yearMonth = toDate.getFullYear() + toDate.getMonth() + 1;
             
             var id = 0;
             for (let index = toDate.getFullYear(); index >= fromDate.getFullYear(); index--) {
       
                $scope.YearMonth.push({ID: id++, year: index, month: 0, label: 'All'});
                $scope.YearMonth.push({ID: id++, year: index, month: 12, label: 'Dec'});             
                $scope.YearMonth.push({ID: id++, year: index, month: 11, label: 'Nov'});
                $scope.YearMonth.push({ID: id++, year: index, month: 10, label: 'Oct'});
                $scope.YearMonth.push({ID: id++, year: index, month: 9, label: 'Sep'});
                $scope.YearMonth.push({ID: id++, year: index, month: 8, label: 'Aug'});
                $scope.YearMonth.push({ID: id++, year: index, month: 7, label: 'Jul'});
                $scope.YearMonth.push({ID: id++, year: index, month: 6, label: 'Jun'});
                $scope.YearMonth.push({ID: id++, year: index, month: 5, label: 'May'});
                $scope.YearMonth.push({ID: id++, year: index, month: 4, label: 'Apr'});
                $scope.YearMonth.push({ID: id++, year: index, month: 3, label: 'Mar'});
                $scope.YearMonth.push({ID: id++, year: index, month: 2, label: 'Feb'});
                $scope.YearMonth.push({ID: id++, year: index, month: 1, label: 'Jan'});
             }
    
             $scope.YearMonth.forEach((v)=>{
                if( v.year == $scope.search.year && $scope.search.month == v.month){
                    $scope.search.yearMonth = v.ID;
                }
            })
            
            //$scope.Init_Top_Client_Chart();
            //$scope.Init_Top_Class_Item_Chart();
    
            Global.Page().isLoading = false;
            $scope.Load_All();
        })
        
    } 


      
})
