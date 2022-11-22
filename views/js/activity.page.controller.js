app.controller('PageActivityController',function ($scope, $filter, $http, $mdDialog, Global){

    Global.pagetitle = 'DAR';
    $scope.FORM.H_ACTIVITY = true;
 
    $scope.isLoading = false;
    $scope.dataSource = [];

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

    // dialog pop up
    $scope.View_User = function (ev, VIEW) { 

        $mdDialog.show({ 

            templateUrl: 'views/dialog_view_user.html',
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

    $scope.Get_Activity = function(){ 

        $scope.search.DATE_FROM = $filter('date')($scope.search.datefrom, 'yyyy-MM-dd');
        $scope.search.DATE_TO   = $filter('date')($scope.search.dateto, 'yyyy-MM-dd');

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'activity/activity-list', $scope.search, Global.AjaxConfig()).then(function(response){

            $scope.dataSource = response.data.LIST;

            $scope.FORM.DAR = 0;
            $scope.FORM.SALESCOLLECTION = 0;
            $scope.FORM.CLIENTVISIT = 0;
            $scope.FORM.ASSESSMENT = 0;
            $scope.FORM.PROPOSAL = 0;
            $scope.FORM.MAINTENANCE = 0;
            angular.forEach($scope.dataSource, function(v,k){
                v.CREATEDDATETIME = new Date(v.CREATEDDATETIME); 
                v.REVIEW          = v.REVIEW == 1? true: false;
                v.POSTED          = v.POSTED == 1? true: false;
                v.isDeleting      = false;

                if(v.HOSPITAL != null){
                    v.HOSPITALNAME = v.HOSPITAL;
                }
                else{
                    v.HOSPITALNAME = v.MARKETINGHOSPITAL;
                }

                if(v.ACTIVITYVISITID != null){
                    v.VISIT = v.TYPEOFVISIT;
                }
                else{
                    v.VISIT = v.CLASSIFICATION;
                }
                
                // count on footer
                $scope.FORM.DAR = $scope.dataSource.length;

                if(v.ACTIVITYVISITID == 1 || v.CLASSIFICATIONID == 3){ 
                    $scope.FORM.SALESCOLLECTION += 1;
                }
                else if(v.ACTIVITYVISITID == 2){
                    $scope.FORM.CLIENTVISIT += 1;
                }
                else if(v.ACTIVITYVISITID == 3){
                    $scope.FORM.ASSESSMENT += 1;
                }
                else if(v.ACTIVITYVISITID == 4){
                    $scope.FORM.PROPOSAL += 1;
                }
                else if(v.ACTIVITYVISITID == 5){
                    $scope.FORM.MAINTENANCE += 1;
                }

            })

            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false;
        })
    }

    $scope.Delete_Users = function(key, USERS){

        var confirm = $mdDialog.confirm()
        .title('Confirmation')
        .htmlContent('Are you sure to delete <strong>'+ USERS.USERNAME +'</strong> user?')
        .ariaLabel('Delete Users')
        .ok('Yes')  
        .cancel('No');

        $mdDialog.show(confirm).then(function() {

            USERS.isDeleting = true;
            $http.post( Global.BaseUrl() + 'users/submit-users-cancel',{ID: USERS.ID}, Global.AjaxConfig()).then(function(response){
                
                USERS.isDeleting = false;
                $scope.dataSource.splice(key,1);
                Global.Toast('DELETED');
    
            }, function(err){
                Global.Alert(err.statusText,'System');
                USERS.isDeleting = false;
            })
        }, 
        function(){ 
            
        });
    }

    $scope.Init = function(){
        $scope.Get_Activity();
        $scope.Table_Display_Default();
    }    
    
})