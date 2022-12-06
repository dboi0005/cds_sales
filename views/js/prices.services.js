
app.factory('PricesServices',function ($http, Global ) {
    
    var data = [];
    var list = [];

    function Format(detail){
        detail.ID  = parseInt(detail.ID);
        detail.CUSTOMERID  = parseInt(detail.CUSTOMERID);
        detail.ITEMID  = parseInt(detail.ITEMID);

        detail.COST  = parseFloat(detail.COST);
        detail.PERCENTMARKUP  = parseFloat(detail.PERCENTMARKUP);
        detail.PRICE  = parseFloat(detail.PRICE);
        
        if ( typeof detail.VAT != 'boolean' ){ detail.VAT = detail.VAT == 1 ? true : false; }
        detail.VATVALUE  = parseFloat(detail.VATVALUE);

        return detail;
    }

    return{
        Load: function(OPTION){
            return $http.post( Global.BaseUrl('price/search'), OPTION, Global.AjaxConfig()).then(function(response){
                
                response.data.forEach((v)=>{
                    data.push(Format(v))
                });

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

        },
        Data: function(){
            return data;
        },
        List: function(){
            return list;
        }
    }
})