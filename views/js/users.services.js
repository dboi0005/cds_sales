
app.factory('UsersServices',function ($http, Global ) {
    
    var data = [];
    var list = [];

    function Format(detail){
        detail.ID  = parseInt(detail.ID);

        detail.isAdmin = false;
        detail.isSales = false;
        detail.isEngineer = false;
        detail.isAccounting = false;

        if( detail.CATEGORYNAME == 'Admin' ){ detail.isAdmin = true;  }
        else if( detail.CATEGORYNAME == 'Sales' ){ detail.isSales = true;  }
        else if( detail.CATEGORYNAME == 'Accounting' ){ detail.isAccounting = true;  }
        else if( detail.CATEGORYNAME == 'Engineering' ){ detail.isEngineer = true;  }

        return detail;
    }

    return{
        Load: function(OPTION){
            return $http.post( Global.BaseUrl('users/search'), OPTION, Global.AjaxConfig()).then(function(response){
                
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
            return $http.get( Global.BaseUrl('users/list'), Global.AjaxConfig()).then(function(response){      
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