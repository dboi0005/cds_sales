app.controller('DialogOrderAcknowledgeController',function ($scope, $filter, $mdDialog, $http, $routeParams, $location, Global, StatusList){

    $scope.isLoading = false; 
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me(); 
    }

    let setdatefrom = new Date();
    let setdateto = new Date();

    let datefrom = $filter('date')( setdatefrom.setDate(setdatefrom.getDate() + 10), 'MM/dd/yyyy');
    let dateto   = $filter('date')( setdateto.setDate(setdateto.getDate() + 15), 'MM/dd/yyyy');

    let msgdatefrom = $filter('date')( setdatefrom.setDate(setdatefrom.getDate() + 0), 'MMMM dd, yyyy');
    let msgdateto   = $filter('date')( setdateto.setDate(setdateto.getDate() + 0), 'MMMM dd, yyyy');

    $scope.FORM = {
        ID: 0,
        HEADERID: 0,
        DATEFROM: new Date(datefrom),
        DATETO: new Date(dateto),
        MESSAGE: 'Acknowledge your order with thanks. Get your items on ' + msgdatefrom  + ' to ' + msgdateto + '. ',
        ADDITIONALMESSAGE:'',
        isSubmit: false    
    }

    $scope.Update_Message_Date = function(){

        let setdatefrom = new Date($scope.FORM.DATEFROM);
        let setdateto   = new Date($scope.FORM.DATETO);

        let msgdatefrom = $filter('date')( setdatefrom.setDate(setdatefrom.getDate() + 0), 'MMMM dd, yyyy');
        let msgdateto   = $filter('date')( setdateto.setDate(setdateto.getDate() + 0), 'MMMM dd, yyyy');

        $scope.FORM.MESSAGE = 'Acknowledge your order with thanks. Get your items by ' + msgdatefrom  + ' to ' + msgdateto + '.';
    }

    $scope.Submit_Status = function(){

        $scope.FORM.MESSAGE = $scope.FORM.MESSAGE + $scope.FORM.ADDITIONALMESSAGE;
        
        $scope.FORM.isSubmit = true;
        $http.post( Global.BaseUrl() +'orders/submit-order-acknowledge',$scope.FORM, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY ORDER ACKNOWLEDGE');
                location.reload();
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false;
        })
    }

    $scope.Status_List = function(){  
        return StatusList.List();
    } 

    $scope.Init = function(){

        if( $routeParams.PID > 0 ){
        }
        else{
             Global.Edit_Set_Me(0);
        }
        StatusList.Load_Status();

        $scope.FORM.HEADERID = $scope.PASS.ID;
    }
    
})