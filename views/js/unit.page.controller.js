app.controller('PageUnitController',function ($scope, $http, $mdDialog, Global){

    Global.pagetitle = 'Unit';
    $scope.FORM.H_UNIT = true;

    $scope.isLoading = false;
    $scope.dataSource = []; 

    $scope.search = {
        name: '', 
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

    // dialog pop up
    $scope.View_Unit = function (ev, VIEW) { 

        $mdDialog.show({

            templateUrl: 'views/dialog_view_unit.html',
            locals:{dataToPass : VIEW},
            clickOutsideToClose: true,
            fullscreen: true, // Only for -xs, -sm breakpoints.

            controller: function($scope,dataToPass){
                $scope.PASS = dataToPass;

                $scope.cancel = function () {
                  $mdDialog.cancel();
                };
            },

        });

    };

    $scope.Get_Unit = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'unit/unit-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            $scope.FORM.COUNT = 0;
            angular.forEach($scope.dataSource, function(v,k){
                v.ACTIVE     = v.ACTIVE == 1? true: false;
                v.isDeleting = false;

                $scope.FORM.COUNT = $scope.dataSource.length;
            })

            $scope.isLoading = false;

        }, function(err){ 
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        }) 
    }
    
    $scope.Init = function(){
        $scope.Get_Unit();
        $scope.Table_Display_Default();
    }  

})