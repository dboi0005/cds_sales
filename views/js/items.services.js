
app.factory('ItemsServices',function ($http, Global ) {
    
    var searchData = null;
    var data = [];
    var list = [];

    function Format(detail){
        detail.ID  = parseInt(detail.ID);
        detail.MACHINEID  = parseInt(detail.MACHINEID);
        detail.UNITID  = parseInt(detail.UNITID);
        detail.SUPPLIERID  = parseInt(detail.SUPPLIERID);

        detail.COSTING  = detail.COSTING == null ? 0 : parseFloat(detail.COSTING);

        if ( typeof detail.ACTIVE != 'boolean' ){ detail.ACTIVE = detail.ACTIVE == 1 ? true : false; }        

        return detail;
    }

    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;
            
            return $http.post(Global.BaseUrl('settings/items/search'), Global.Form_Date_String_Format(OPTIONS) , Global.AjaxConfig()).then(function(response){      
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
            return $http.get( Global.BaseUrl('settings/items/list'), Global.AjaxConfig()).then(function(response){      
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
            return $http.post(Global.BaseUrl('settings/items/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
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
            
        }
    }
})