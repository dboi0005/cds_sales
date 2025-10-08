
app.factory('UsersServices',function ($http, Global ) {
    
    var searchData = null;
    var data = [];
    var list = [];
   


    function Format(detail){
        detail.ID  = parseInt(detail.ID);
        detail.USERCATEGORIESID = parseInt(detail.USERCATEGORIESID);

        if( detail.USERCATEGORIESID == 1 || detail.USERLEVEL == 'SALES' ){ detail.isSales = true;  } else { detail.isSales = false; }
        if( detail.USERCATEGORIESID == 2 || detail.USERLEVEL == 'ACCOUNTING' ){ detail.isAccounting = true;  } else { detail.isAccounting = false; }
        if( detail.USERCATEGORIESID == 3 || detail.USERLEVEL == 'ADMINISTRATOR' ){ detail.isAdmin = true;  } else { detail.isAdmin = false; }
        if( detail.USERCATEGORIESID == 4 ){ detail.isEngineer = true;  } else { detail.isEngineer = false; }
        if( detail.USERCATEGORIESID == 5 ){ detail.isLogistics = true;  } else { detail.isLogistics = false; }
        if( detail.USERCATEGORIESID == 6 || detail.USERLEVEL == 'SALES MANAGER' ){ detail.isSalesManager = true;  } else { detail.isSalesManager = false; }
        

        detail.AVATAR = Global.Avatar_Check(detail.AVATAR);

        if ( typeof detail.ISACTIVE != 'boolean' ){ detail.ISACTIVE = detail.ISACTIVE == 1 ? true : false; }   

        detail.isResetting = false;
        return detail;
    }



    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;

            return $http.post( Global.BaseUrl('users/search'), OPTIONS, Global.AjaxConfig()).then(function(response){
                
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
            return $http.get( Global.BaseUrl('users/list'), Global.AjaxConfig()).then(function(response){      
                list = [];

                response.data.forEach((v)=>{
                    var tt = Format(v);

                    if( !tt.ISACTIVE ){ tt.NAME = tt.NAME + ' (Not active)'; }

                    list.push(tt);
                });
                
                return true;
            }, function(err){
                Global.Alert(err);
                return false;
            })
        },
        Load_Form: function(ID){
            return $http.post(Global.BaseUrl('users/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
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
        List_Userlevel: function(){
            return userLevelList;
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
            
        },
        Reset_Password: function(ID){
            return $http.post(Global.BaseUrl('users/submit-reset-password'), {ID: ID} , Global.AjaxConfig()).then(function(response){      
                
                if( response.data.ERROR != '' ){
                    Global.Alert(response.data.ERROR);
                    return false;
                }
                else{
                    Global.Alert('Password: "12345"', 'Reset Password')
                    return true;
                }

            }, function(err){
                Global.Alert(err);
                return false;
            })
        }
    }
})