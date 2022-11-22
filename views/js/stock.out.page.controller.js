app.controller('PageStockOutController',function ($scope, $filter, $http, $mdDialog, Global){

    Global.pagetitle = 'Stock Out'; 
    $scope.FORM.H_STOCKOUT = true;

    $scope.isLoading = false;
    $scope.dataSource = []; 

    $scope.FORM = {
        DATEFROM: new Date('2020-01-01'),
        DATETO:   new Date() 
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

    // display table icon
    $scope.Table_Display_Default = function(){
        $scope.DISPLAYGRID = 'on-hide';
    
        $scope.XSHIDE      = 'xs-show';
        $scope.XSSHOW      = 'xs-hide';
    }
 
    $scope.Table_Display_List = function(){
        $scope.DISPLAYLIST = 'on-hide';
        $scope.DISPLAYGRID = 'on-show';

        $scope.XSHIDE      = 'xs-hide';
        $scope.XSSHOW      = 'xs-show';
    }

    $scope.Table_Display_Grid = function(){
        $scope.DISPLAYLIST = 'on-show';
        $scope.DISPLAYGRID = 'on-hide';

        $scope.XSHIDE      = 'xs-show';
        $scope.XSSHOW      = 'xs-hide';
    }  

    $scope.Get_Stockout = function(){

        $scope.search.DATE_FROM = $filter('date')($scope.search.datefrom, 'yyyy-MM-dd');
        $scope.search.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd');

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'stockout/stockout-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST; 

            $scope.FORM.COUNT = 0;
            $scope.FORM.TOTALAMOUNT = 0;
            angular.forEach($scope.dataSource, function(v,k){
                v.ACTIVE          = v.ACTIVE == 1? true: false;
                v.POSTED          = v.POSTED == 1? true: false;
                v.PROCESSSTOCKOUT = parseInt(v.PROCESSSTOCKOUT);
                v.STOCKOUTDATE    = $filter('date')(v.STOCKOUTDATE, 'MM/dd/yyyy');
                v.ORDERID         = JSON.parse(v.ORDERID);
                v.TOTALAMOUNT     = parseFloat(v.TOTALAMOUNT);

                $scope.FORM.COUNT = $scope.dataSource.length;
                $scope.FORM.TOTALAMOUNT += parseFloat(v.TOTALAMOUNT); 

                angular.forEach(v,function(value,key,obj){
                    if(key == 'ORDERID'){
                        var i = 0;
                        angular.forEach(value,function(item){
                            if(i == 0){
                                obj['ORDERID'] = item.toString();
                            }else{
                                obj['ORDERID'] = obj['ORDERID'] + ', ' + item.toString();
                            }
                            i++; 
                        });
                    }

                })

            })

            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    } 

    $scope.Cancel_Stockout = function(key, CANCEL){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to cancel Stockout ID #<strong>'+ CANCEL.ID +'</strong>?')
        .ariaLabel('Cancel Item') 
        .ok('Yes')
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            CANCEL.isDeleting = true;
            $http.post( Global.BaseUrl() + 'stockout/cancel-stockout',{ID: CANCEL.ID}, Global.AjaxConfig()).then(function(response){
                
                CANCEL.isDeleting = false;
                Global.Toast('CANCEL SUCCESSFULLY');

                location.reload();

            }, function(err){
                Global.Alert(err.statusText,'System');
                CANCEL.isDeleting = false;
            })

        }, 
        function(){ 
            
        });
    }
    
    $scope.Init = function(){
        $scope.Get_Stockout();
        $scope.Table_Display_Default();
    }  

})