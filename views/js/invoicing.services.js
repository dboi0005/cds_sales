
app.factory('InvoicingServices',function ($http, Global ) {
    
    var searchData = null;
    var data = [];


    function Format(detail){

        detail.ID = parseInt(detail.ID);
        detail.CUSTOMERID = parseInt(detail.CUSTOMERID);
        detail.CSINO = parseInt(detail.CSINO);
        detail.SALESREPID = parseInt(detail.SALESREPID);
        detail.TERMS = parseInt(detail.TERMS);

        detail.TOTALVATAMOUNT = parseFloat(detail.TOTALVATAMOUNT);
        detail.TOTALNETOFVAT = parseFloat(detail.TOTALNETOFVAT);
        detail.TOTALAMOUNT = parseFloat(detail.TOTALAMOUNT);

        detail.PAIDAMOUNT = detail.PAIDAMOUNT != null ? parseFloat(detail.PAIDAMOUNT) : 0;

        detail.UPLOAD = detail.UPLOAD ? Global.BaseUrl(detail.UPLOAD) : '';
        
        if(typeof detail.DELIVERYDATE != 'object'){ detail.DELIVERYDATE = new Date(detail.DELIVERYDATE); }

        if(typeof detail.CREATEDDATETIME != 'object'){ detail.CREATEDDATETIME = new Date(detail.CREATEDDATETIME); }        
        
        if ( typeof detail.POSTED != 'boolean' ){ 
            detail.POSTED = detail.POSTED == 1 ? true : false; 
            detail.POSTEDBY = parseInt(detail.POSTEDBY);
        }

        if( detail.POSTED  && typeof detail.POSTEDDATETIME != 'object'){ detail.POSTEDDATETIME = new Date(detail.POSTEDDATETIME); }

        if ( typeof detail.ISPAID != 'boolean' ){ detail.ISPAID = detail.ISPAID == 1 ? true : false; }
        if ( typeof detail.ISPARTIAL != 'boolean' ){ detail.ISPARTIAL = detail.ISPARTIAL == 1 ? true : false; }

        if( detail.DETAILS ){
            detail.DETAILS.forEach((v)=>{
                v.ID = parseInt(v.ID);
                v.INVOICEID = parseInt(v.INVOICEID);
                v.SOID = v.SOID != null ? parseInt(v.SOID) : null;
                v.STOCKOUTID = v.STOCKOUTID != null ? parseInt(v.STOCKOUTID) : null;
                v.PONO =  v.PONO != null ? parseInt(v.PONO) : null;
                v.ITEMID = parseInt(v.ITEMID);
                v.UNITID = v.UNITID != null ? parseInt(v.UNITID) : null;
    
                v.STOCKOUTQUANTITY = v.STOCKOUTQUANTITY != null ? parseInt(v.STOCKOUTQUANTITY) : 0;
                v.INVOICEQUANTITY = v.INVOICEQUANTITY != null ? parseInt(v.INVOICEQUANTITY) : 0;
                v.QUANTITY = parseInt(v.QUANTITY);
    
                v.MAX_QUANTITY = v.STOCKOUTQUANTITY - v.INVOICEQUANTITY;
    
                v.PRICE = parseFloat(v.PRICE);
                v.AMOUNT = parseFloat(v.AMOUNT);
                v.NETOFVAT = parseFloat(v.NETOFVAT);
                v.VATAMOUNT = parseFloat(v.VATAMOUNT);
                
                if ( typeof v.VAT != 'boolean' ){  v.VAT = v.VAT == 1 ? true : false; }
                if ( typeof v.CANCELLED != 'boolean' ){ v.CANCELLED = v.CANCELLED == 1 ? true : false; }
    
                v.SEARCH_ITEM = '';
            })
        }

        detail.AVATAR = Global.Avatar_Check(detail.AVATAR);
        
        detail.isCancelling = false;

        return detail;
    }


    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;

            return $http.post(Global.BaseUrl('invoicing/search'), OPTIONS , Global.AjaxConfig()).then(function(response){      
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
            return $http.post(Global.BaseUrl('invoicing/form/'+ ID), Global.AjaxConfig()).then(function(response){      
                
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
        Load_List_Customer_SO: function(OPTIONS){
            return $http.post(Global.BaseUrl('invoicing/list-customer-so'), OPTIONS , Global.AjaxConfig()).then(function(response){      
                
                response.data.forEach((v)=>{
                    v.ID = parseInt(v.ID);
                    v.HEADERID = parseInt(v.HEADERID);

                    v.PONO = parseInt(v.PONO);
                    v.ITEMID = parseInt(v.ITEMID);
                    v.UNITID = parseFloat(v.UNITID);
                    
                    v.QUANTITY = parseInt(v.QUANTITY);
                    v.INVOICE_QTY = v.INVOICE_QTY != null ? parseInt(v.INVOICE_QTY) : 0;
                    v.PRICE = parseFloat(v.PRICE);
                    
                    if(typeof v.VAT != 'boolean'){  v.VAT = v.VAT == 1 ? true : false; }
                    if(typeof v.PODATE != 'object'){ v.PODATE = new Date(v.PODATE); }
                    if(typeof v.POSTEDDATETIME != 'object'){ v.POSTEDDATETIME = new Date(v.POSTEDDATETIME); }

                    v.isSelect = false;
                })

                return response.data;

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
            return $http.post(Global.BaseUrl('invoicing/submit-delete'), {ID: ID} , Global.AjaxConfig()).then(function(response){      
                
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