
app.factory('ActivityServices',function ($http, Global ) {
    
    var searchData = null;
    var data = [];
    var list = [];

    function Format(detail){
        detail.ID  = parseInt(detail.ID);
        detail.HOSPITALID  = parseInt(detail.HOSPITALID);
        detail.SALESREPID  = parseInt(detail.SALESREPID);
        detail.ACTIVITYVISITID  = parseInt(detail.ACTIVITYVISITID);
       
        if(typeof detail.DATECOVERED != 'object'){ detail.DATECOVERED = new Date(detail.DATECOVERED); }


        if ( typeof detail.POSTED != 'boolean' ){ 
            detail.POSTED = detail.POSTED == 1 ? true : false; 
            detail.POSTEDBY = parseInt(detail.POSTEDBY);
        }
        
        if( detail.POSTED  && typeof detail.POSTEDDATETIME != 'object'){ detail.POSTEDDATETIME = new Date(detail.POSTEDDATETIME); }

        detail.UPLOAD = detail.UPLOAD ? Global.BaseUrl(detail.UPLOAD) : '';
        
        detail.AVATAR = Global.Avatar_Check(detail.AVATAR);

        if( detail.FILES ){

            detail.FILES.forEach((v)=>{
                v.UPLOAD = v.UPLOAD ? Global.BaseUrl(v.UPLOAD) : '';

                if ( typeof v.CANCELLED != 'boolean' ){ 
                    v.CANCELLED = v.CANCELLED == 1 ? true : false; 
                }
            })
        }
        return detail;
    }

    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;
            
            return $http.post(Global.BaseUrl('activity/search'), Global.Form_Date_String_Format(OPTIONS) , Global.AjaxConfig()).then(function(response){      
                if( OPTIONS.ROW == 0 ){ data = []; }
                
                if( response.data.length == OPTIONS.LIMIT ){
                    OPTIONS.isMore = true;
                }
                else{
                    OPTIONS.isMore = false;
                }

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
            return $http.get( Global.BaseUrl('activity/list'), Global.AjaxConfig()).then(function(response){      
                list = [];

                response.data.forEach((v)=>{
                    var tt = Format(v);

                    if( !tt.ACTIVE ){ tt.ITEM_NAME = tt.ITEM_NAME + ' (Not active)'; }

                    list.push(tt);
                });
                
                return true;
            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        Load_Form: function(ID){
            return $http.post(Global.BaseUrl('activity/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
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
        Data: function(){
            return data;
        },
        List: function(){
            return list;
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
            return $http.post(Global.BaseUrl('activity/submit-delete'), {ID: ID} , Global.AjaxConfig()).then(function(response){      
                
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
        }
    }
})