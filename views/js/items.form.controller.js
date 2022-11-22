app.controller('FormItemsController',function ($scope, $http, $element, $filter, $mdDialog, $routeParams, $location, Global, UnitMasterList, MasterList, MachineListRetrieve){

    Global.pagetitle = 'Items | Item Details';
    $scope.FORM.H_ITEMS = true; 

    $scope.isLoading = false;
    $scope.machine_category =[];  
            
    $scope.FORM = {
        ID: 0,
        IMAGE: '',
        ITEM_NAME: '',
        DESCRIPTION: '',
        UNIT: '',
        MACHINEID: '',
        ACTIVE: false,
        isSubmit: false    
    }   

    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();  
    }

    $scope.Unit_List = function(){ 
        return UnitMasterList.Unit_List();
    }
  
    $scope.Machine_List = function(){ 
        return MasterList.Machine_List();
    }
 
    $scope.Machine_List_Retrieve = function(){ 
        return MachineListRetrieve.Machine_List_Retrieve(); 
    }

    $scope.SearchClassification = '';

    $scope.ClearSearchClassification = function(){
        $scope.SearchClassification = '';
    }

    $element.find('input.dpsearch').on('keydown', function (ev) {
        ev.stopPropagation();
    })  

    $scope.SelectFile = function (e) {

        var reader = new FileReader();
        reader.onload = function (e) {
            $scope.PreviewImage = e.target.result;
            $scope.$apply();
        };
        reader.readAsDataURL(e.target.files[0]);
    };

    $scope.Zoom_Item_Image = function (ev, VIEW) { 

        $mdDialog.show({
            templateUrl: 'views/dialog_item_image_attachment.html',
            locals:{dataToPass : VIEW},
            clickOutsideToClose: true,
            fullscreen: true,
            controller: function($scope,dataToPass){

                $scope.PASS = dataToPass;
                $scope.cancel = function () {
                  $mdDialog.cancel();
                }; 
            },
        });

    } 

    $scope.Get_Form_Data_Items = function(ID){
        
        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'items/get-form-items-info',{ID:ID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            // convert Boolean, From database is 1 or 0
            $scope.FORM.ACTIVE = $scope.FORM.ACTIVE == 1? true : false;

            if($scope.FORM.IMAGE == "" ){
                $scope.FORM.readUpload = 0;
            }

            $scope.FORM.isSubmit = false;
            $scope.isLoading = false;

            Global.Edit_Set_Me(ID);
            $scope.Edit_Me();

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false; 
        })
    }

    $scope.Identify_Item_Name = function(){

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() + 'items/identify-item-name', Global.AjaxConfig()).then(function(response){
            $scope.FORM.DETAILS = response.data.LIST;

            angular.forEach($scope.FORM.DETAILS, function(v,k){

                if( $filter('uppercase')($scope.FORM.ITEM_NAME) == $filter('uppercase')(v.ITEM_NAME) ){
                    $scope.Notification();
                    $scope.FORM.ITEM_NAME ='';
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
            .textContent('You entered an existing item name.')
            .ariaLabel('Alert Dialog Demo')
            .ok('Okay!')
            .targetEvent(ev)
        );
    }

    $scope.Submit_Form_Items = function(e){

        e.preventDefault();
        $scope.FORM.isSubmit = true;
        var fd = new FormData();
        if($routeParams.PID > 0 ){
            fd.append('ID',$routeParams.PID);
        }
        fd.append('ITEM_NAME',$scope.FORM.ITEM_NAME);
        fd.append('MACHINEID',$scope.FORM.MACHINEID);
        fd.append('DESCRIPTION',$scope.FORM.DESCRIPTION);
        fd.append('ACTIVE',$scope.FORM.ACTIVE);
        fd.append('CANCELLED',$scope.FORM.CANCELLED);
        fd.append('file',$scope.FORM.IMAGE);

        $http.post( Global.BaseUrl() +'items/submit-items',fd,{ headers: { 'Content-Type': undefined } }).then(function(response){

            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');
                $location.url('/items');
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }
    
    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
            $scope.Get_Form_Data_Items($routeParams.PID);
        }
        else{
            Global.Edit_Set_Me(0);
        }
        UnitMasterList.Load_Unit();
        MasterList.Load_Machines();
        MachineListRetrieve.Machine_List_Retrieve();
    }

})