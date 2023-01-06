app.controller('PageDashboardController',function ($rootScope, $q, $scope, $filter, $http, $mdDialog, Global){

    Global.Set_Page('Dashboard');
    Global.pagetitle = 'Dashboard';

    $scope.isLoading = false; 

    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();
    }

    $scope.Identify_User_Category = function(){  
        
        // $scope.USERCATEGORIES = GLOBAL_USER_CATEGORIES;
        // if($scope.USERCATEGORIES == 2 || $scope.USERCATEGORIES == 3 ){
        //     $scope.CATEGORYVALUE = 1;
        // }
        // else{
        // }
        $scope.CATEGORYVALUE = 1;
      
    } 

    $scope.FORM = {
        ID: 0,
        ANNOUNCEMENT: '',
        UPDATEDDATETIME: '',
        INVOICEQUANTITY: '', 
        isSubmit: false     
    }  

    $scope.search = { 
        name: '', 
        limit: 20,
        datetoday: new Date(),
        datefrom: new Date('2022-01-01'),
        dateto: new Date(), 
        current: 1 
    } 

    $scope.Get_Counts = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'dashboard/counts', Global.AjaxConfig()).then(function(response){

            $scope.FORM = response.data.FORM;

            $scope.TOTAL_ORDER    = $scope.FORM.TOTALORDERS;
            $scope.TOTAL_STOCKOUT = $scope.FORM.TOTALSTOCKOUT;
            $scope.TOTAL_INVOICE  = $scope.FORM.TOTALINVOICE;
            
            $scope.isLoading = false;

            $scope.Get_Counts_Chart();
            $scope.Get_Invoice_Today();
            $scope.Get_Announcement();
            $scope.Identify_User_Category();

        }, function(err){ 
            Global.Alert(err.statusText,'System'); 
            $scope.isLoading = false;
        })
    }

    // counts doughnut
    $scope.Get_Counts_Chart = function(){

        var ctx = document.getElementById("counts").getContext('2d');
        var counts = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ["Sales Order", "Stockout",  "Invoice"],
                datasets: [{    
                    data: [$scope.TOTAL_ORDER, $scope.TOTAL_STOCKOUT, $scope.TOTAL_INVOICE],
                    borderColor: ['#2196f38c', '#3f51b570', '#00968896'],
                    backgroundColor: ['#2196f38c', '#3f51b570', '#00968896'],
                    borderWidth: 1
                }]},         
            options: {
              responsive: true,
              maintainAspectRatio: false,
            }
        });
    }

    // invoice today
    $scope.Get_Invoice_Today = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'dashboard/invoice-today', $scope.search, Global.AjaxConfig()).then(function(response){

            let classification = response.data.LIST;
            $scope.dataSource = classification.filter((el) =>{
                return el.QUANTITYCOUNT != null;
            });

            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System'); 
            $scope.isLoading = false;
        })
    }

    // invoice monthly
    $scope.Get_Invoice_Monthly = function(){ 

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'dashboard/invoice-monthly', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.FORM;

            $scope.JAN = 0;
            $scope.FEB = 0;
            $scope.MAR = 0;
            $scope.APRIL = 0;
            $scope.MAY = 0;
            $scope.JUN = 0;
            $scope.JUL = 0;
            $scope.AUG = 0;
            $scope.SEPT = 0;
            $scope.OCT = 0;
            $scope.NOV = 0;
            $scope.DEC = 0;
            angular.forEach($scope.dataSource, function(v,k){

                if(v.MONTH == 1){
                    $scope.JAN = v.INVTOTALMONTHLY;
                }   
                else if(v.MONTH == 2){
                    $scope.FEB = v.INVTOTALMONTHLY;
                }
                else if(v.MONTH == 3){
                    $scope.MAR = v.INVTOTALMONTHLY;
                }
                else if(v.MONTH == 4){
                    $scope.APRIL = v.INVTOTALMONTHLY;
                }
                else if(v.MONTH == 5){
                    $scope.MAY = v.INVTOTALMONTHLY;
                }
                else if(v.MONTH == 6){
                    $scope.JUN = v.INVTOTALMONTHLY;
                }
                else if(v.MONTH == 7){
                    $scope.JUL = v.INVTOTALMONTHLY;
                }
                else if(v.MONTH == 8){
                    $scope.AUG = v.INVTOTALMONTHLY;
                }
                else if(v.MONTH == 9){
                    $scope.SEPT = v.INVTOTALMONTHLY;
                }
                else if(v.MONTH == 10){
                    $scope.OCT = v.INVTOTALMONTHLY;
                }
                else if(v.MONTH == 11){
                    $scope.NOV == v.INVTOTALMONTHLY;
                }
                else if(v.MONTH == 12){
                    $scope.DEC = v.INVTOTALMONTHLY;
                }
                
            })

            $scope.isLoading = false;
            $scope.Get_Invoice_Monthly_Chart();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    // invoice monthly line chart
    $scope.Get_Invoice_Monthly_Chart = function(){

        var ctx = document.getElementById("invoice-monthly").getContext("2d");
        var chart = new Chart(ctx, {
            
          type: "line",
          data: {
            labels: ['Jan', 'Feb', 'Mar', 'April', 'May', 'Jun', 'July', 'Aug', 'Sept', 'Oct', 'Nov', 'Dec'],
            datasets: [
              {
                label: "Total Tally",
                backgroundColor: "rgb(154, 196, 252, 0.5)",
                borderColor: "rgb(77, 147, 240)",
                borderWidth: 1,
                data: [$scope.JAN, $scope.FEB, $scope.MAR, $scope.APRIL, $scope.MAY, $scope.JUN, $scope.JUL, $scope.AUG, $scope.SEPT, $scope.OCT, $scope.NOV, $scope.DEC]
              } 
            ]
          },
          options: {
            animation: {
              x: {
                duration: 3000,
                from: 0
              },
              y: {
                duration: 1000,
                from: 500
              }
            },
            responsive: true
          }
        })
    }

    $scope.Get_Invoice_Yearly = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'dashboard/invoice-yearly', Global.AjaxConfig()).then(function(response){

            $scope.FORM = response.data.FORM;

            $scope.YEAR_2022 = $scope.FORM.YEAR2022;
            $scope.YEAR_2023 = $scope.FORM.YEAR2023;
            $scope.YEAR_2024 = $scope.FORM.YEAR2024;
            $scope.YEAR_2025 = $scope.FORM.YEAR2025;

            $scope.isLoading = false;

            $scope.Get_Invoice_Yearly_Chart();

        }, function(err){ 
            Global.Alert(err.statusText,'System'); 
            $scope.isLoading = false;
        })
    }

    $scope.Get_Invoice_Yearly_Chart = function(){

        // invoice yearly
        var pie1 = document.getElementById("invoice-yearly").getContext("2d");

        var yearly = {
            labels: ["2022", "2023", "2024"],
            datasets: [
            {
              lable: "Invoice Yearly",
              data: [$scope.YEAR_2022, $scope.YEAR_2023, $scope.YEAR_2024],
              backgroundColor: [
                "rgb(132, 202, 255, 0.8)",
                "rgb(171, 179, 222, 0.8)",
                "rgb(75, 192, 192, 0.8)"
              ],
              borderColor: [
                "rgb(132, 202, 255,1)",
                "rgb(171, 179, 222, 1)",
                "rgb(75, 192, 192, 1)"
              ],
              borderWidth: 1
            }
          ]
        };

        var options = {
            responsive: true,
            maintainAspectRatio: false
        };

        var chart1 = new Chart(pie1, {
            type: "pie",
            data: yearly,
            options: options
        });

    }

    $scope.Get_Collection_Today = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'dashboard/collection-today', Global.AjaxConfig()).then(function(response){

            $scope.FORM = response.data.FORM;

            $scope.COLLECT_TODAY = $scope.FORM.COLLECTTODAY;
            $scope.TOTAL_COUNT = $scope.FORM.TOTALCOUNT;
            $scope.SALES_CONTRIBUTE_COUNT = $scope.FORM.SALESCOUNT;
            

            $scope.isLoading = false;
            $scope.Get_Collection_Today_Chart();

        }, function(err){ 
            Global.Alert(err.statusText,'System'); 
            $scope.isLoading = false;
        })
    }

    // counts doughnut
    $scope.Get_Collection_Today_Chart = function(){

        var ctx = document.getElementById("collection-today").getContext('2d');
        var Get_Collection_Today = new Chart(ctx, {
            type: 'doughnut',
            data: {
                datasets: [{    
                    data: [$scope.COLLECT_TODAY],
                  
                    borderColor: ['#3f51b570'],
                    backgroundColor: ['#3f51b570'],
                    borderWidth: 0
                }]},         
            options: {
              responsive: true,
              maintainAspectRatio: false
            }
        });
    }

    $scope.Get_Collection_Monthly = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'dashboard/collection-monthly', Global.AjaxConfig()).then(function(response){

            $scope.FORM = response.data.FORM;

            $scope.C_JAN = 0;
            $scope.C_FEB = 0;
            $scope.C_MAR = 0;
            $scope.C_APRIL = 0;
            $scope.C_MAY = 0;
            $scope.C_JUN = 0;
            $scope.C_JUL = 0;
            $scope.C_AUG = 0;
            $scope.C_SEPT = 0;
            $scope.C_OCT = 0;
            $scope.C_NOV = 0;
            $scope.C_DEC = 0;
            angular.forEach($scope.FORM, function(v,k){

                if(v.MONTH == 1){
                    $scope.C_JAN = v.COLLECTMONTHLY;
                }   
                else if(v.MONTH == 2){
                    $scope.C_FEB = v.COLLECTMONTHLY;
                }
                else if(v.MONTH == 3){
                    $scope.C_MAR = v.COLLECTMONTHLY;
                }
                else if(v.MONTH == 4){
                    $scope.C_APRIL = v.COLLECTMONTHLY;
                }
                else if(v.MONTH == 5){
                    $scope.C_MAY = v.COLLECTMONTHLY;
                }
                else if(v.MONTH == 6){
                    $scope.C_JUN = v.COLLECTMONTHLY;
                }
                else if(v.MONTH == 7){
                    $scope.C_JUL = v.COLLECTMONTHLY;
                }
                else if(v.MONTH == 8){
                    $scope.C_AUG = v.COLLECTMONTHLY;
                }
                else if(v.MONTH == 9){
                    $scope.C_SEPT = v.COLLECTMONTHLY;
                }
                else if(v.MONTH == 10){
                    $scope.C_OCT = v.COLLECTMONTHLY;
                }
                else if(v.NOV == 11){
                    $scope.C_APRIL == v.COLLECTMONTHLY;
                }
                else if(v.DEC == 12){
                    $scope.C_APRIL = v.COLLECTMONTHLY;
                }
                
            })

            $scope.isLoading = false;
            $scope.Get_Collections_Monthly_Chart();

        }, function(err){ 
            Global.Alert(err.statusText,'System'); 
            $scope.isLoading = false;
        })
    }

    $scope.Get_Collections_Monthly_Chart = function(){

        // collection
        var ctx = $("#line-chart");
        var lineChart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            datasets: [
              {
                label: "Per Collect Tally",
                data: [$scope.C_JAN, $scope.C_FEB, $scope.C_MAR, $scope.C_APRIL, $scope.C_MAY, $scope.C_JUN, $scope.C_JUL, $scope.C_AUG, $scope.C_SEPT, $scope.C_OCT, $scope.C_NOV, $scope.C_DEC],
                backgroundColor: [
                  "rgb(132, 202, 255,.6)",
                  "rgb(171, 179, 222,.6)",
                  "rgb(105, 193, 185,.6)",
                  "rgb(203, 244, 126,.6)",
                  "rgb(132, 202, 255,.6)",
                  "rgb(171, 179, 222,.6)",
                  "rgb(105, 193, 185,.6)",
                  "rgb(203, 244, 126,.6)",
                  "rgb(132, 202, 255,.6)",
                  "rgb(171, 179, 222,.6)",
                  "rgb(105, 193, 185,.6)",
                  "rgb(203, 244, 126,.6)"
                ],
                borderColor: [
                  "rgb(132, 202, 255,1)",
                  "rgb(171, 179, 222,1)",
                  "rgb(105, 193, 185,1)",
                  "rgb(203, 244, 126,1)",
                  "rgb(132, 202, 255,1)",
                  "rgb(171, 179, 222,1)",
                  "rgb(105, 193, 185,1)",
                  "rgb(203, 244, 126,1)",
                  "rgb(132, 202, 255,1)",
                  "rgb(171, 179, 222,1)",
                  "rgb(105, 193, 185,1)",
                  "rgb(203, 244, 126,1)"
                ],
                borderWidth: 1
              }
            ]
          },
          options: {
            animation: {
              x: {
                duration: 5000,
                from: 0
              },
              y: {
                duration: 3000,
                from: 500
              }
            },
            responsive: true
          }
        });

    }

    $scope.Get_Collection_Yearly = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'dashboard/collection-yearly', Global.AjaxConfig()).then(function(response){

            $scope.FORM = response.data.FORM;

            $scope.YEAR2022 = $scope.FORM.YEAR2022;
            $scope.YEAR2023 = $scope.FORM.YEAR2023;
            $scope.YEAR2024 = $scope.FORM.YEAR2024;
            $scope.YEAR2025 = $scope.FORM.YEAR2025;

            $scope.isLoading = false;
            $scope.Get_Collection_Yearly_Chart();

        }, function(err){ 
            Global.Alert(err.statusText,'System'); 
            $scope.isLoading = false;
        })
    }

    $scope.Get_Collection_Yearly_Chart = function(){

        var ctx = document.getElementById('collectyearly').getContext('2d');
        var myChart = new Chart(ctx, {
            type: 'polarArea',
            data: {
                labels: ['2021','2022','2023'],
                datasets: [{
                    label: 'Yearly',
                    data: [0,$scope.YEAR2022, $scope.YEAR2023],
                    backgroundColor: [ '#69c1b9','#85c5f8','#abb3de'],            
                }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false
            }
        });
    }

    // announcement
    $scope.Submit_Announcement = function(){
        
        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'dashboard/submit-announcement',$scope.FORM, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM.isSubmit = false;

            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY SAVE');
            }           

        }, function(err){

            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }

    $scope.Get_Announcement = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'dashboard/set-announcement', Global.AjaxConfig()).then(function(response){

            $scope.FORM = response.data.FORM;

            $scope.FORM.UPDATEDDATETIME = $filter('date')($scope.FORM.UPDATEDDATETIME, 'yyyy-MM-dd');

            $scope.FORM.isSubmit = false;  
            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System'); 
            $scope.isLoading = false;
        })
    } 
   
    $scope.Init = function(){

        $scope.Get_Counts();
        $scope.Get_Invoice_Today();
        $scope.Get_Invoice_Monthly();
        $scope.Get_Invoice_Yearly();
        $scope.Get_Collection_Today();
        $scope.Get_Collection_Monthly();
        $scope.Get_Collection_Yearly();
        $scope.Get_Announcement();
        $scope.Identify_User_Category();
    } 
      
})