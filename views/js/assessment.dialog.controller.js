app.controller('AssessmentDialogController',function ($scope, $timeout, $element, $filter, $http, $routeParams, $mdDialog, $location, Global, CustomersList, HospitalList, StatusList, CustomerOrderItemsList, OrderedByList, UsersList){

    $scope.isLoading = false;  
    $scope.Edit_Me = function(){
        return Global.Edit_Get_Me();
    }   
    
    $scope.FORM = {
        ID: 0,
        HOSPITALADMIN:'',
        MEDICALDIRECTOR:'',
        PATHOLOGIST:'',
        BEDCAP:'',
        CATEGORY:'',
        HEMAMACHINE:'',
        HEMASTATUS:'',
        HEMACENSUS:'',
        CHEMMACHINE:'',
        CHEMSTATUS:'',
        CHEMCENSUS:'',
        COAGMACHINE:'',
        COAGSTATUS:'',
        COAGCENSUS:'',
        BGMACHINE:'',
        BGSTATUS:'',
        BGCENSUS:'',
        HBAMACHINE:'',
        HBASTATUS:'',
        HBACENSUS:'',
        OTHERSMACHINE:'',
        OTHERSSTATUS:'',
        OTHERSCENSUS:'',
        HISNAME:'',
        HISPROVIDER:'',
        HISCOST:'',
        LISNAME:'',
        LISPROVIDER:'',
        LISCOST:'',
        ECLAIMSNAME:'',
        ECLAIMSPROVIDER:'',
        ECLAIMSCOST:'',
        MEDTECH:'',
        MEDTECHNO:'',
        MEDTECHEMAIL:'',
        CONTACTPERSON:'',
        CONTACTPERSONNO:'',
        CONTACTPERSONEMAIL:'',
        EVALUATION:'',
        REMARKS:'',
        PERSONINCHARGE:'',
        CANCELLED: false,
        REMOVEHEMATOLOGY:[],
        REMOVECHEMISTRY:[],
        REMOVEELYTES:[],
        REMOVECOAG:[],
        REMOVEBG:[],
        REMOVEHBA:[],
        REMOVEOTHERS:[],
        REMOVEHIS:[],
        REMOVELIS:[],
        REMOVEECLAIMS:[],
        isSubmit: false     
    }

    $scope.Hospital_List = function(){         
        return HospitalList.List();
    } 

    $scope.Add_Hematology = function () {
        if($scope.FORM.HEMATOLOGY == undefined){
            $scope.FORM.HEMATOLOGY = [];
        }
        $scope.FORM.HEMATOLOGY.push({ 
            ID: 0,
            HEMAMACHINE:'',
            HEMASTATUS: '',
            HEMACENSUS: '',
            CANCELLED:0
        });
    }

    $scope.Add_Chemistry = function () {
        if($scope.FORM.CHEMISTRY == undefined){
            $scope.FORM.CHEMISTRY = [];
        }
        $scope.FORM.CHEMISTRY.push({
            ID: 0,
            CHEMMACHINE:'',
            CHEMSTATUS: '',
            CHEMCENSUS: '',
            CANCELLED:0
        });
    }

    $scope.Add_Elytes = function () {
        if($scope.FORM.ELYTES == undefined){
            $scope.FORM.ELYTES = [];
        }
        $scope.FORM.ELYTES.push({
            ID: 0,
            ELYTESMACHINE:'',
            ELYTESSTATUS: '',
            ELYTESCENSUS: '',
            CANCELLED:0
        });
    }

    $scope.Add_Coagulation = function () {
        if($scope.FORM.COAG == undefined){
            $scope.FORM.COAG = [];
        }
        $scope.FORM.COAG.push({
            ID: 0,
            COAGMACHINE:'',
            COAGSTATUS: '',
            COAGCENSUS: '',
            CANCELLED:0
        });
    }

    $scope.Add_Blood_Gas = function () {
        if($scope.FORM.BG == undefined){
            $scope.FORM.BG = [];
        }
        $scope.FORM.BG.push({
            ID: 0,
            BGMACHINE:'',
            BGSTATUS: '',
            BGCENSUS: '',
            CANCELLED:0
        });
    }

    $scope.Add_HBA = function () {
        if($scope.FORM.HBA == undefined){
            $scope.FORM.HBA = [];
        }
        $scope.FORM.HBA.push({
            ID: 0,
            HBAMACHINE:'',
            HBASTATUS: '',
            HBACENSUS: '',
            CANCELLED:0
        });
    }

    $scope.Add_Others = function () {
        if($scope.FORM.OTHERS == undefined){
            $scope.FORM.OTHERS = [];
        }
        $scope.FORM.OTHERS.push({
            ID: 0,
            OTHERSMACHINE:'',
            OTHERSSTATUS: '',
            OTHERSCENSUS: '',
            CANCELLED:0
        });
    }

    $scope.Add_HIS = function () {
        if($scope.FORM.HIS == undefined){
            $scope.FORM.HIS = [];
        }
        $scope.FORM.HIS.push({
            ID: 0,
            HISNAME:'',
            HISPROVIDER: '',
            HISCOST: '',
            CANCELLED:0
        });
    }

    $scope.Add_LIS = function () {
        if($scope.FORM.LIS == undefined){
            $scope.FORM.LIS = [];
        }
        $scope.FORM.LIS.push({
            ID: 0,
            LISNAME:'',
            LISPROVIDER: '',
            LISCOST: '',
            CANCELLED:0
        });
    }

    $scope.Add_ECLAIMS = function () {
        if($scope.FORM.ECLAIMS == undefined){
            $scope.FORM.ECLAIMS = [];
        }
        $scope.FORM.ECLAIMS.push({
            ID: 0,
            ECLAIMSNAME:'',
            ECLAIMSPROVIDER: '',
            ECLAIMSCOST: '',
            CANCELLED:0
        });
    }
    
    $scope.Remove_Hematology = function(k){

        if($scope.FORM.REMOVEHEMATOLOGY == undefined){
            $scope.FORM.REMOVEHEMATOLOGY = [];
        }
        $scope.FORM.REMOVEHEMATOLOGY.push({
            ID: $scope.FORM.HEMATOLOGY[k].ID
        });

        $scope.FORM.HEMATOLOGY.splice(k,1);
        Global.Toast('REMOVE');
    }

    $scope.Remove_Chemistry = function(k){

        if($scope.FORM.REMOVECHEMISTRY == undefined){
            $scope.FORM.REMOVECHEMISTRY = [];
        }
        $scope.FORM.REMOVECHEMISTRY.push({
            ID: $scope.FORM.CHEMISTRY[k].ID
        });

        $scope.FORM.CHEMISTRY.splice(k,1);
        Global.Toast('REMOVE');
    }

    $scope.Remove_Elytes = function(k){

        if($scope.FORM.REMOVEELYTES == undefined){
            $scope.FORM.REMOVEELYTES = [];
        }
        $scope.FORM.REMOVEELYTES.push({
            ID: $scope.FORM.ELYTES[k].ID
        });

        $scope.FORM.ELYTES.splice(k,1);
        Global.Toast('REMOVE');
    }

    $scope.Remove_Coagulation = function(k){

        if($scope.FORM.REMOVECOAG == undefined){
            $scope.FORM.REMOVECOAG = [];
        }
        $scope.FORM.REMOVECOAG.push({
            ID: $scope.FORM.COAG[k].ID
        });

        $scope.FORM.COAG.splice(k,1);
        Global.Toast('REMOVE');
    }

    $scope.Remove_Blood_Gas = function(k){

        if($scope.FORM.REMOVEBG == undefined){
            $scope.FORM.REMOVEBG = [];
        }
        $scope.FORM.REMOVEBG.push({
            ID: $scope.FORM.BG[k].ID
        });

        $scope.FORM.BG.splice(k,1);
        Global.Toast('REMOVE');
    }

    $scope.Remove_HBA = function(k){

        if($scope.FORM.REMOVEHBA == undefined){
            $scope.FORM.REMOVEHBA = [];
        }
        $scope.FORM.REMOVEHBA.push({
            ID: $scope.FORM.HBA[k].ID
        });

        $scope.FORM.HBA.splice(k,1);
        Global.Toast('REMOVE');
    }

    $scope.Remove_Others = function(k){

        if($scope.FORM.REMOVEOTHERS == undefined){
            $scope.FORM.REMOVEOTHERS = [];
        }
        $scope.FORM.REMOVEOTHERS.push({
            ID: $scope.FORM.OTHERS[k].ID
        });

        $scope.FORM.OTHERS.splice(k,1);
        Global.Toast('REMOVE');
    }

    $scope.Remove_HIS = function(k){

        if($scope.FORM.REMOVEHIS == undefined){
            $scope.FORM.REMOVEHIS = [];
        }
        $scope.FORM.REMOVEHIS.push({
            ID: $scope.FORM.HIS[k].ID
        });

        $scope.FORM.HIS.splice(k,1);
        Global.Toast('REMOVE');
    }

    $scope.Remove_LIS = function(k){

        if($scope.FORM.REMOVELIS == undefined){
            $scope.FORM.REMOVELIS = [];
        }
        $scope.FORM.REMOVELIS.push({
            ID: $scope.FORM.LIS[k].ID
        });

        $scope.FORM.LIS.splice(k,1);
        Global.Toast('REMOVE');
    }

    $scope.Remove_ECLAIMS = function(k){

        if($scope.FORM.REMOVEECLAIMS == undefined){
            $scope.FORM.REMOVEECLAIMS = [];
        }
        $scope.FORM.REMOVEECLAIMS.push({
            ID: $scope.FORM.ECLAIMS[k].ID
        });

        $scope.FORM.ECLAIMS.splice(k,1);
        Global.Toast('REMOVE');
    }

    $scope.Submit_Assessment = function(e){

        if($scope.PASS.HOSPITALID == undefined){

            // from customer
            $scope.ID = $scope.PASS.ID;
        }
        else{

            // from daily activity report
            $scope.ID = $scope.PASS.HOSPITALID;
        }

        e.preventDefault();
        $scope.FORM.isSubmit = true;
        var fd = new FormData();
        if($routeParams.PID > 0 ){
            fd.append('ID',$scope.FORM.ID);
        }
        fd.append('CUSTOMERID',$scope.ID);
        fd.append('HOSPITALADMIN',$scope.FORM.HOSPITALADMIN);
        fd.append('MEDICALDIRECTOR',$scope.FORM.MEDICALDIRECTOR);
        fd.append('PATHOLOGIST',$scope.FORM.PATHOLOGIST);
        fd.append('BEDCAP',$scope.FORM.BEDCAP);
        fd.append('CATEGORY',$scope.FORM.CATEGORY);
        fd.append('MEDTECH',$scope.FORM.MEDTECH);
        fd.append('MEDTECHNO',$scope.FORM.MEDTECHNO);
        fd.append('MEDTECHEMAIL',$scope.FORM.MEDTECHEMAIL);
        fd.append('CONTACTPERSON',$scope.FORM.CONTACTPERSON);
        fd.append('CONTACTPERSONNO',$scope.FORM.CONTACTPERSONNO);
        fd.append('CONTACTPERSONEMAIL',$scope.FORM.CONTACTPERSONEMAIL);
        fd.append('EVALUATION',$scope.FORM.EVALUATION);
        fd.append('REMARKS',$scope.FORM.REMARKS);
        fd.append('PERSONINCHARGE',$scope.FORM.PERSONINCHARGE);
        fd.append('HEMATOLOGY',JSON.stringify($scope.FORM.HEMATOLOGY));
        fd.append('REMOVEHEMATOLOGY',JSON.stringify($scope.FORM.REMOVEHEMATOLOGY));
        fd.append('CHEMISTRY',JSON.stringify($scope.FORM.CHEMISTRY));
        fd.append('REMOVECHEMISTRY',JSON.stringify($scope.FORM.REMOVECHEMISTRY));
        fd.append('ELYTES',JSON.stringify($scope.FORM.ELYTES));
        fd.append('REMOVEELYTES',JSON.stringify($scope.FORM.REMOVEELYTES));
        fd.append('COAG',JSON.stringify($scope.FORM.COAG));
        fd.append('REMOVECOAG',JSON.stringify($scope.FORM.REMOVECOAG));
        fd.append('BG',JSON.stringify($scope.FORM.BG));
        fd.append('REMOVEBG',JSON.stringify($scope.FORM.REMOVEBG));
        fd.append('HBA',JSON.stringify($scope.FORM.HBA));
        fd.append('REMOVEHBA',JSON.stringify($scope.FORM.REMOVEHBA));
        fd.append('OTHERS',JSON.stringify($scope.FORM.OTHERS));
        fd.append('REMOVEOTHERS',JSON.stringify($scope.FORM.REMOVEOTHERS));
        fd.append('HIS',JSON.stringify($scope.FORM.HIS));
        fd.append('REMOVEHIS',JSON.stringify($scope.FORM.REMOVEHIS));
        fd.append('LIS',JSON.stringify($scope.FORM.LIS));
        fd.append('REMOVELIS',JSON.stringify($scope.FORM.REMOVELIS));
        fd.append('ECLAIMS',JSON.stringify($scope.FORM.ECLAIMS));
        fd.append('REMOVEECLAIMS',JSON.stringify($scope.FORM.REMOVEECLAIMS));
        fd.append('CANCELLED',$scope.FORM.CANCELLED);

        $http.post( Global.BaseUrl() +'customers/submit-assessment',fd,{ headers: { 'Content-Type': undefined } }, $scope.FORM, Global.AjaxConfig()).then(function(response){

            $scope.FORM.isSubmit = false;
            if( response.data.ERROR != '' ){
                Global.Alert(response.data.ERROR, 'System');
            }
            else{
                Global.Toast('SUCCESSFULLY DONE');

                $mdDialog.cancel();
            }           

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.FORM.isSubmit = false; 
        })
    }

    $scope.Get_Assessment = function(){

        if($scope.PASS.HOSPITALID == undefined){

            // from customers
            $scope.CUSTOMERID = $scope.PASS.ID;
        }
        else{

            // from daily activity report
            $scope.CUSTOMERID = $scope.PASS.HOSPITALID;
        }

        $scope.isLoading = true;
        $http.post( Global.BaseUrl() +'customers/get-assessment',{CUSTOMERID:$scope.CUSTOMERID}, Global.AjaxConfig()).then(function(response){
    
            $scope.FORM = response.data.FORM;

            if($scope.FORM != undefined){

                angular.forEach($scope.FORM.HIS,function(value,key,obj){
                    value.HISCOST = parseFloat(value.HISCOST);
                });

                angular.forEach($scope.FORM.LIS,function(value,key,obj){
                    value.LISCOST = parseFloat(value.LISCOST);
                });

                angular.forEach($scope.FORM.ECLAIMS,function(value,key,obj){
                    value.ECLAIMSCOST = parseFloat(value.ECLAIMSCOST);
                });

                $scope.FORM.isSubmit = false;
            }

            $scope.isLoading = false;

        }, function(err){
            Global.Alert(err.statusText,'System');
            $scope.isLoading = false; 
        })
    }

    $scope.Reload = function(){
        location.reload();
    } 

    $scope.Init = function(){
        $scope.Get_Assessment();
    }

})