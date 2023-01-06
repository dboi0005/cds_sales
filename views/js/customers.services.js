
app.factory('CustomerServices',function ($http, Global ) {
    
    var searchData = null;
    var data = [];
    var list = [];

    function Format(detail){
        detail.ID  = parseInt(detail.ID);
        detail.CLIENTID  = detail.CLIENTID ? parseInt(detail.CLIENTID) : null;
        detail.SALESREPID  = detail.SALESREPID ? parseInt(detail.SALESREPID) : null;

        if(typeof detail.DATEPROPOSAL != 'object'){ detail.DATEPROPOSAL = new Date(detail.DATEPROPOSAL); }
        if(typeof detail.DATEPRESENTATION != 'object'){ detail.DATEPRESENTATION = new Date(detail.DATEPRESENTATION); }

        detail.AVATAR = Global.Avatar_Check(detail.AVATAR);

        return detail;
    }

    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;

            return $http.post(Global.BaseUrl('customers/search'), OPTIONS , Global.AjaxConfig()).then(function(response){      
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
            return $http.get( Global.BaseUrl('customers/list'), Global.AjaxConfig()).then(function(response){      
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
        Load_Form: function(ID){
            return $http.post(Global.BaseUrl('customers/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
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
        Delete: function(){
          
        }
    }
})