
app.factory('OrdersServices',function ($http, Global ) {
    
    var searchData = null;
    var data = [];


    function Format(detail){

        detail.ID = parseInt(detail.ID);
        detail.CUSTOMERID = parseInt(detail.CUSTOMERID);
        detail.PONO = parseInt(detail.PONO);
        detail.ORDEREDBY = parseInt(detail.ORDEREDBY);
        detail.TERMS = parseInt(detail.TERMS);

        detail.TOTALVATAMOUNT = parseFloat(detail.TOTALVATAMOUNT);
        detail.TOTALNETOFVAT = parseFloat(detail.TOTALNETOFVAT);
        detail.TOTALAMOUNT = parseFloat(detail.TOTALAMOUNT);

        detail.UPLOAD = detail.UPLOAD ? Global.BaseUrl(detail.UPLOAD) : '';
        
        if(typeof detail.PODATE != 'object'){ detail.PODATE = new Date(detail.PODATE); }
        if(typeof detail.TARGETDELIVERY != 'object'){ detail.TARGETDELIVERY = new Date(detail.TARGETDELIVERY); }        
        
        if ( typeof detail.POSTED != 'boolean' ){ 
            detail.POSTED = detail.POSTED == 1 ? true : false; 
            detail.POSTEDBY = parseInt(detail.POSTEDBY);
        }
        
        if( detail.POSTED && typeof detail.POSTEDDATETIME != 'object'){ detail.POSTEDDATETIME = new Date(detail.POSTEDDATETIME); }
        if( typeof detail.CREATEDDATETIME != 'object'){ detail.CREATEDDATETIME = new Date(detail.CREATEDDATETIME); }
        
        if ( typeof detail.ISCLOSED != 'boolean' ){ detail.ISCLOSED = detail.ISCLOSED == 1 ? true : false;  }

        if( detail.DETAILS ){
            detail.DETAILS.forEach((v)=>{
                v.ID = parseInt(v.ID);
                v.HEADERID = parseInt(v.HEADERID);
                v.ITEMID = parseInt(v.ITEMID);  
                v.QUANTITY = parseInt(v.QUANTITY);
                v.REQUEST_QTY = parseInt(v.REQUEST_QTY);

                v.PRICE = parseFloat(v.PRICE);
                v.AMOUNT = parseFloat(v.AMOUNT);
                v.NETOFVAT = parseFloat(v.NETOFVAT);
                v.VATAMOUNT = parseFloat(v.VATAMOUNT);
                
                if ( typeof v.VAT != 'boolean' ){  v.VAT = v.VAT == 1 ? true : false; }
                if ( typeof v.CANCELLED != 'boolean' ){ v.CANCELLED = v.CANCELLED == 1 ? true : false; }
    
            })
        }

        if( detail.LOGS ){
            detail.LOGS.forEach((v)=>{
                v.ID = parseInt(v.ID);
                v.SOID = parseInt(v.SOID);
                if( typeof v.LOGDATE != 'object'){ v.LOGDATE = new Date(v.LOGDATE); }

                v.AVATAR = Global.Avatar_Check(v.AVATAR);
            })
        }

        detail.AVATAR = Global.Avatar_Check(detail.AVATAR);
        
        detail.isCancelling = false;

        return detail;
    }


    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;

            return $http.post(Global.BaseUrl('orders/search'), Global.Form_Date_String_Format(OPTIONS) , Global.AjaxConfig()).then(function(response){      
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
        Load_Form: function(ID){
            return $http.post(Global.BaseUrl('orders/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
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
            return $http.post(Global.BaseUrl('orders/submit-delete'), {ID: ID} , Global.AjaxConfig()).then(function(response){      
                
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
        Unpost: function(ID){
            return $http.get(Global.BaseUrl('orders/is-available-unpost/'+ ID), Global.AjaxConfig()).then(function(response){      
                
                if( response.data.MSG != '' ){
                    Global.Alert(response.data.MSG);
                    return false;
                }
                else{
                    return true;
                }
            }, function(err){
                Global.Alert(err);
                return false;
            })
        }        
    }
})