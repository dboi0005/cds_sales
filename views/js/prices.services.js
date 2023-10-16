
app.factory('PricesServices',function ($http, Global ) {
    
    var searchData = null;
    var data = [];
    var list = [];

    function Format(detail){

        detail.ID  = parseInt(detail.ID);
        detail.CUSTOMERID  = parseInt(detail.CUSTOMERID);
        detail.SALESREPID  = detail.SALESREPID != null ? parseInt(detail.SALESREPID) : null;
        
        detail.ITEMID  = parseInt(detail.ITEMID);
        
        detail.COST  = parseFloat(detail.COST);
        detail.COSTING  = parseFloat(detail.COSTING);
        detail.PERCENTMARKUP  = parseFloat(detail.PERCENTMARKUP);
        detail.PRICE  = parseFloat(detail.PRICE);
        
        detail.PRICETYPEID  = parseInt(detail.PRICETYPEID);
        
        if ( typeof detail.VAT != 'boolean' ){ detail.VAT = detail.VAT == 1 ? true : false; }

        detail.VATVALUE  = detail.VAT && detail.VATVALUE != null ? parseFloat(detail.VATVALUE) : 0;

        detail.AVATAR = Global.Avatar_Check(detail.AVATAR);

        return detail;
    }

    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;
            
            return $http.post(Global.BaseUrl('price/search'), Global.Form_Date_String_Format(OPTIONS) , Global.AjaxConfig()).then(function(response){      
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
            return $http.get( Global.BaseUrl('price/list'), Global.AjaxConfig()).then(function(response){      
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
            return $http.post(Global.BaseUrl('price/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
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
            return $http.post(Global.BaseUrl('price/submit-delete'), {ID: ID} , Global.AjaxConfig()).then(function(response){      
                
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