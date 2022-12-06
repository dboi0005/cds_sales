
app.factory('ItemsServices',function ($http, Global ) {
    
    var data = [];
    var list = [];

    function Format(detail){
        detail.ID  = parseInt(detail.ID);
        detail.MACHINEID  = parseInt(detail.MACHINEID);

        if ( typeof detail.ACTIVE != 'boolean' ){ detail.ACTIVE = detail.ACTIVE == 1 ? true : false; }

        return detail;
    }

    return{
        Load: function(OPTION){
            return $http.post( Global.BaseUrl('items/search'), OPTION, Global.AjaxConfig()).then(function(response){
                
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
            return $http.get( Global.BaseUrl('items/list'), Global.AjaxConfig()).then(function(response){      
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