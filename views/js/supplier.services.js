
app.factory('SupplierServices',function ($http, Global ) {
    
    var searchData = null;
    var data = [];
    var maxID = null;
    var list = [];


    function Format(detail){

        detail.ID = parseInt(detail.ID);
        

        if( typeof detail.CREATEDDATETIME != 'object'){ detail.CREATEDDATETIME = new Date(detail.CREATEDDATETIME); }
        


        
        detail.isCancelling = false;

        return detail;
    }


    return{
        Search: function(OPTIONS){

            searchData = OPTIONS;

            return $http.post(Global.BaseUrl('supplier/search'), Global.Form_Date_String_Format(OPTIONS) , Global.AjaxConfig()).then(function(response){      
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
        getMax_ID: function() {

            return $http.post(
                Global.BaseUrl('supplier/getMax_ID'),
                {}, // no data required
                Global.AjaxConfig()
            )
            .then(function(response) {

                maxID = response.data;   // store max id in factory
              
                return true;            // return it to component/controller

            }, function(err){

                Global.Alert(err);
                return false;

            });
        },


        Load_Form: function(ID){http://192.168.2.177:8080/sales/#!/stockout
            return $http.post(Global.BaseUrl('supplier/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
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

        Load_List: function(){
            return $http.get(Global.BaseUrl('supplier/list'),Global.AjaxConfig()).then(function(response){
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
        List: function(){

            return list;
        },

        Max_ID: function(){
            return maxID;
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
            return $http.post(Global.BaseUrl('supplier/submit-delete'), {ID: ID} , Global.AjaxConfig()).then(function(response){      
                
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
      
    }
})