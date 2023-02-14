
app.factory('BillingServices',function ($http, Global ) {
    
    var searchData = null;
    var data = [];
    var list = [];

    function Format(detail){
        detail.ID  = parseInt(detail.ID);
        detail.CSINO  = parseInt(detail.CSINO);
        detail.TERMS  = parseInt(detail.TERMS);
        detail.TOTALAMOUNT  = parseFloat(detail.TOTALAMOUNT);
        detail.PAIDAMOUNT  = detail.PAIDAMOUNT != null ? parseFloat(detail.PAIDAMOUNT) : 0;

        if(typeof detail.DELIVERYDATE != 'object'){ detail.DELIVERYDATE = new Date(detail.DELIVERYDATE); }
        if(typeof detail.DUEDATE != 'object'){ detail.DUEDATE = new Date(detail.DUEDATE); }

        if (typeof detail.ISPAID != 'boolean' ){ detail.ISPAID = detail.ISPAID == 1 ? true : false; }
        if (typeof detail.ISPARTIAL != 'boolean' ){ detail.ISPARTIAL = detail.ISPARTIAL == 1 ? true : false; }
        if (typeof detail.isDue != 'boolean' ){ detail.isDue = detail.isDue == 1 ? true : false; }

        detail.isSelect = false;
        return detail;
    }

    return{
        Search: function(OPTIONS){
            searchData = OPTIONS;

            return $http.post(Global.BaseUrl('billing/search'), Global.Form_Date_String_Format(OPTIONS) , Global.AjaxConfig()).then(function(response){      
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

        },
        Load_Form: function(ID){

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
    }
})