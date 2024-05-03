app.controller('PageSalesSummaryController',function ($scope, $filter, $q, $http, Global, CustomerServices, MachinesServices){

    Global.Set_Page('Sales Summary');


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
        isView: false
    }

	var summaryClassChart = null;

    var topColors = ['#2196F3','#4CAF50', '#FFEB3B', '#FF5722', '#E91E63', '#673AB7'];

    $scope.data = [];
	$scope.dataCol = [];

    $scope.summary = {
        total_Amt: 0,
		total_class_Amt: 0,
		total_0: 0,
		total_1: 0,
		total_2: 0,
		total_3: 0,
		total_4: 0,
		total_5: 0,
		total_6: 0,
		total_7: 0,
		total_8: 0,
		total_9: 0,
		total_10: 0,
		total_11: 0
    }

    $scope.Search_Form = function(){
   
        Global.Page().isLoading = true;
        
        $http.post( Global.BaseUrl() + 'sales/sales-summary-report', Global.Form_Date_String_Format($scope.search), Global.AjaxConfig()).then(function(response){
            
            $scope.data = [];
			$scope.dataCol = [];


            response.data.group.forEach((v)=>{
                v.AMOUNT = v.AMOUNT != null ? parseFloat(v.AMOUNT).decimal : 0;
                v.AVATAR = Global.Avatar_Check(v.AVATAR);
                
                $scope.data.push(v);
            })


            response.data.detail.forEach((v)=>{
                v.AMOUNT = v.AMOUNT != null ? parseFloat(v.AMOUNT).decimal : 0;
				if(typeof v.DELIVERYDATE != 'object'){ v.DELIVERYDATE = new Date(v.DELIVERYDATE); }
				
				if( $scope.dataCol.filter(v1 => v1.CUSTOMERNAME == v.CUSTOMERNAME).length == 0 ){
					$scope.dataCol.push({
						CUSTOMERNAME: v.CUSTOMERNAME,
						DETAILS:[]
					})					
				}
				
				$scope.dataCol.forEach((v1)=>{

					if( v1.CUSTOMERNAME == v.CUSTOMERNAME ){
						if( v1.DETAILS.filter(v2 => v2.MACHINE_NAME == v.MACHINE_NAME).length == 0 ){
							v1.DETAILS.push({
								MACHINE_NAME: v.MACHINE_NAME,
								COLUMNS: [0,0,0,0,0,0,0,0,0,0,0,0],
								TOTAL: 0
							})
						}


						v1.DETAILS.forEach((v2)=>{
							if( v2.MACHINE_NAME == v.MACHINE_NAME){
								v2.COLUMNS[v.DELIVERYDATE.getMonth()] = v.AMOUNT;
								v2.TOTAL += v.AMOUNT;
							}
						})
					}
				})		
                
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

        $scope.summary.total_Amt = 0;  

        $scope.summary.total_class_Amt = 0;  
        $scope.summary.total_0 = 0;  
        $scope.summary.total_1 = 0;  
        $scope.summary.total_2 = 0;  
        $scope.summary.total_3 = 0;  
        $scope.summary.total_4 = 0;  
        $scope.summary.total_5 = 0;  
        $scope.summary.total_6 = 0;  
        $scope.summary.total_7 = 0;  
        $scope.summary.total_8 = 0;  
        $scope.summary.total_9 = 0;  
        $scope.summary.total_10 = 0;  
        $scope.summary.total_11 = 0;  
        
        
        $scope.data.forEach((v)=>{
            $scope.summary.total_Amt += v.AMOUNT;
        })

		$scope.dataCol.forEach((v)=>{

			v.DETAILS.forEach((v1)=>{
				$scope.summary.total_class_Amt += v1.TOTAL;
				$scope.summary.total_0 += v1.COLUMNS[0];
				$scope.summary.total_1 += v1.COLUMNS[1];
				$scope.summary.total_2 += v1.COLUMNS[2];
				$scope.summary.total_3 += v1.COLUMNS[3];
				$scope.summary.total_4 += v1.COLUMNS[4];
				$scope.summary.total_5 += v1.COLUMNS[5];
				$scope.summary.total_6 += v1.COLUMNS[6];
				$scope.summary.total_7 += v1.COLUMNS[7];
				$scope.summary.total_8 += v1.COLUMNS[8];
				$scope.summary.total_9 += v1.COLUMNS[9];
				$scope.summary.total_10 += v1.COLUMNS[10];
				$scope.summary.total_11 += v1.COLUMNS[11];
			})
		})

		// if(summaryClassChart == null){
		// 	$scope.Init_Chart();
		// }
		// else{
		// 	summaryClassChart.data.datasets[0].data = [
		// 		$scope.summary.total_0,
		// 		$scope.summary.total_1,
		// 		$scope.summary.total_2,
		// 		$scope.summary.total_3,
		// 		$scope.summary.total_4,
		// 		$scope.summary.total_5,
		// 		$scope.summary.total_6,
		// 		$scope.summary.total_7,
		// 		$scope.summary.total_8,
		// 		$scope.summary.total_9,
		// 		$scope.summary.total_10,
		// 		$scope.summary.total_11
		// 	];
		// 	summaryClassChart.update();
		// }
    }

	$scope.Init_Chart = function(){
        
        summaryClassChart = chartTopClient = new Chart(document.getElementById('summaryClassChart'), {
            type: 'bar',
            options: {
                responsive: true,                
                plugins: {
                    legend:  false,
                    title: {
                      display: false,
                      text: 'Top Month'
                    }
                }
            },
            data: {
              	labels: [],
              	datasets: [{
					label: 'Top Month',
					backgroundColor: topColors,
					data: [
						$scope.summary.total_0,
						$scope.summary.total_1,
						$scope.summary.total_2,
						$scope.summary.total_3,
						$scope.summary.total_4,
						$scope.summary.total_5,
						$scope.summary.total_6,
						$scope.summary.total_7,
						$scope.summary.total_8,
						$scope.summary.total_9,
						$scope.summary.total_10,
						$scope.summary.total_11
					]
                }]
            }
        });
    }
    
    $scope.CustomerServices_List = function(){
        return CustomerServices.List();
    }
    
    $scope.MachinesServices_List = function(){
        return MachinesServices.List();
    }

    $scope.Init = function(){
        
        Global.Page().isLoading = true;
        
        $q.all([
            CustomerServices.Load_List(),
            MachinesServices.Load_List()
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
