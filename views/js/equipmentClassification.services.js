
app.factory('EquipmentClassificationServices',function ($http, Global ) {
    
    var searchData = null;
    var data = [];
    var list = [];

    function Format(detail){

        detail.ID = parseInt(detail.ID);
        detail.CUSTOMERID = parseInt(detail.CUSTOMERID);
     
        
        if ( typeof detail.POSTED != 'boolean' ){ 
            detail.POSTED = detail.POSTED == 1 ? true : false; 
            detail.POSTEDBY = parseInt(detail.POSTEDBY);
        }
        
        if( detail.POSTED && typeof detail.POSTEDDATETIME != 'object'){ detail.POSTEDDATETIME = new Date(detail.POSTEDDATETIME); }
        if( typeof detail.CREATEDDATETIME != 'object'){ detail.CREATEDDATETIME = new Date(detail.CREATEDDATETIME); }
        
        if ( typeof detail.ISCLOSED != 'boolean' ){ detail.ISCLOSED = detail.ISCLOSED == 1 ? true : false;  }


        if( detail.LOGS ){
            detail.LOGS.forEach((v)=>{
                v.ID = parseInt(v.ID);
                v.SOID = parseInt(v.SOID);
                if( typeof v.LOGDATE != 'object'){ v.LOGDATE = new Date(v.LOGDATE); }

                v.AVATAR = Global.Avatar_Check(v.AVATAR);
            })
        }

        detail.AVATAR = Global.Avatar_Check(detail.AVATAR);
        
        detail.isCancelling = false;

        return detail;
    }


    return{
        Search: function(OPTIONS){

            searchData = OPTIONS;

            console.log(OPTIONS)

            return $http.post(Global.BaseUrl('equipment-classification/search'), Global.Form_Date_String_Format(OPTIONS) , Global.AjaxConfig()).then(function(response){      
                data = [];

              

                response.data.forEach((v)=>{
                    data.push(Format(v));
                })

     

                return true;

            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        Load_List: function(){
            return $http.get( Global.BaseUrl('equipment-classification/list'), Global.AjaxConfig()).then(function(response){      
                list = [];

                response.data.forEach((v)=>{
                    list.push(Format(v))
                });
                
                return true;
            }, function(err){
                Global.Alert(err);
                return false;
            })
        },


        Load_Form: function(ID){http://192.168.2.177:8080/sales/#!/stockout
            return $http.post(Global.BaseUrl('equipment-classification/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
                if( response.data.ID ){
                    return Format(response.data);
                }
                else{
                    return false;
                }

            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        List: function(){
            return list;
        },
             Data: function(){
            return data;
        },
        Search_Data: function(){
            return searchData;
        },
        Clear_Data: function(){
            data = [];
        },
        Update_Data: function(temp){

            var isFound = false;

            data.forEach((v, k)=>{
                if( v.ID == temp.ID){
                    let dd = data[k];

                    angular.forEach(v, function (v1, k1) {
                        angular.forEach(temp, function (v2, k2) {
                            if (k1 != 'ID' && k1 == k2) {
                                dd[k2] = v2;
                                isFound = true;
                            }
                        })
                    })           
                }
            })

            if( ! isFound && data.length > 0 ){
                data.push(temp);
            }
        },
        Delete: function(ID){
            return $http.post(Global.BaseUrl('orders/submit-delete'), {ID: ID} , Global.AjaxConfig()).then(function(response){      
                
                if( response.data.ERROR != '' ){
                    Global.Alert(response.data.ERROR);
                    return false;
                }
                else{
                    Global.Toast('Deleted')
                    return true;
                }

            }, function(err){
                Global.Alert(err);
                return false;
            })
        },        
        Unpost: function(ID){
            return $http.get(Global.BaseUrl('orders/is-available-unpost/'+ ID), Global.AjaxConfig()).then(function(response){      
                
                if( response.data.MSG != '' ){
                    Global.Alert(response.data.MSG);
                    return false;
                }
                else{
                    return true;
                }
            }, function(err){
                Global.Alert(err);
                return false;
            })
        }        
    }
})