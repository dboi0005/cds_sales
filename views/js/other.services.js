
app.factory('OtherServices',function ($http, Global ) {
    
    var listVisitType = [];
  

    return{
        Load_List_Visit_Type: function(){
            return $http.get( Global.BaseUrl('settings/list-visit-types'), Global.AjaxConfig()).then(function(response){      
                listVisitType = [];

                response.data.forEach((v)=>{
                    v.ID = parseInt(v.ID);

                    listVisitType.push(v);
                });
                
                return true;
            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        List_Visit_Type: function(){
            return listVisitType;
        }
    }
})