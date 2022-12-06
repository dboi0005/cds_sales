
app.factory('MasterList',function ($http, Global){
	let machines = [];
	return{
		Load_Machines:function(){
			if(machines.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'items/get-form-dropdown-machine-info', ).then(function(response){
    
	            machines = response.data.MACHINES;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		Machine_List:function(){
			return machines;
		}	
	};  
})  


app.factory('UnitMasterList',function ($http, Global){

	let unit = [];
	return{
		Load_Unit:function(){
			if(unit.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'items/get-form-dropdown-unit-info', ).then(function(response){
    
	            unit = response.data.UNIT;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		Unit_List:function(){
			return unit; 
		} 
	};  
  
})       

app.factory('UnitItemsList',function ($http, Global){ 

	let unititems = []; 
	return{
		Load_Unit_Items:function(ITEMID){

    		$http.post( Global.BaseUrl() + 'price/get-form-dropdown-unit-items', Global.AjaxConfig()).then(function(response){
	            
	            unititems = response.data.UNIT;
                angular.forEach(unititems,function(value,key,obj){ 
                    value.UNITID = parseInt(value.ID);
                });

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        }) 
		},
		List:function(){
			return unititems;
		}
	}; 
})

app.factory('UnitOnItemsList',function ($http, Global){ 

	let unititems = [];
	return{
		Load_Unit_Items:function(ITEMID){

    		$http.post( Global.BaseUrl() + 'price/get-form-dropdown-unit-on-items', {ITEMID:ITEMID}, Global.AjaxConfig()).then(function(response){
	            
	            unititems = response.data.UNIT_ITEM;
                angular.forEach(unititems,function(value,key,obj){ 
                    value.UNITID = parseInt(value.ID);
                });
	          
	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return unititems;
		}
	};
})

app.factory('CustomerPurchaseOrderList',function ($http, Global){

	let po = [];
	return{
		Load_Customer_Purchase_Order:function(CUSTOMERID){

    		$http.post( Global.BaseUrl() + 'orders/get-form-dropdown-customer-purchase-order', {CUSTOMERID:CUSTOMERID}, Global.AjaxConfig()).then(function(response){
	            
	            po = response.data.CUSTOMER_PURCHASE_ORDER;          

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return po;
		}
	};
})
// ----STOCKOUT---------
app.factory('InvoicingStockOutNoList',function ($http, Global){

	let so = [];
	return{
		Load_Invoicing_Stock_Out_No:function(FORM){

    		$http.post( Global.BaseUrl() + 'invoicing/get-form-dropdown-invoicing-stock-out-no', {FORM:FORM}, Global.AjaxConfig()).then(function(response){
	            
	            so = response.data.INVOICING_STOCK_OUT_NO;          

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return so;
		}

	}; 
}) 
// ----------ORDER----------
app.factory('InvoicingOrderNoList',function ($http, Global){

	let so = [];
	return{
		Load_Invoicing_Order_No:function(FORM){

    		$http.post( Global.BaseUrl() + 'invoicing/get-form-dropdown-invoicing-order-no', {FORM:FORM}, Global.AjaxConfig()).then(function(response){
	            
	            so = response.data.INVOICING_ORDER_NO;          

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return so;
		}

	}; 
}) 

app.factory('InvoicingPurchaseOrderNoList',function ($http, Global){
	let so = [];

	return{
		Load_Invoicing_Purchase_Order_No:function(STOCKOUTID){

    		$http.post( Global.BaseUrl() + 'invoicing/get-form-dropdown-invoicing-purchase-order-no', {STOCKOUTID:STOCKOUTID}, Global.AjaxConfig()).then(function(response){
	            
	            so = response.data.INVOICING_PURCHASE_ORDER_NO;          

	        }, function(err){
	            Global.Alert(err.statusText,'System');

	        })
		},
		List:function(){
			return so;
		}

	};
})

app.factory('PaidStatusList',function ($http, Global){
	let ps = [];

	return{
		Load_Paid_Status_List:function(){
    		$http.post( Global.BaseUrl() + 'invoicing/paid-status-list', Global.AjaxConfig()).then(function(response){
	            
	            ps = response.data.PAID_STATUS;          

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return ps;
		}

	};
})

app.factory('OrderStatusList',function ($http, Global){
	let os = [];

	return{
		Load_Order_Status_List:function(){

    		$http.post( Global.BaseUrl() + 'orders/order-status-list', Global.AjaxConfig()).then(function(response){
	            
	            os = response.data.STATUS;          

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return os;
		}

	};
}) 

app.factory('OrderIDList',function ($http, Global){
	let stockout = [];

	return{
		Load_Order_ID_List:function(FORM){

    		$http.post( Global.BaseUrl() + 'stockout/get-order-id-list', {FORM:FORM}, Global.AjaxConfig()).then(function(response){
	            
	            stockout = response.data.CUSTOMER_STOCK_OUT_ORDER_ID;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return stockout;
		}
		
	};
}) 

app.factory('OrderIDNoList',function ($http, Global){
	let order = [];

	return{
		Load_Order_ID_No_List:function(FORM){
    		$http.post( Global.BaseUrl() + 'invoicing/get-form-dropdown-invoicing-order-no', {FORM:FORM}, Global.AjaxConfig()).then(function(response){
	            
	            order = response.data.CUSTOMER_ORDER_ID;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return order;
		}
		
	};
}) 

app.factory('InvoiceNoList',function ($http, Global){
	let receipt = [];
 
	return{
		Load_Invoice_No_From_PO_Stock_No:function(FORM){

    		$http.post( Global.BaseUrl() + 'receipt/get-form-dropdown-invoice-no', {FORM:FORM}, Global.AjaxConfig()).then(function(response){
	            
	            receipt = response.data.INVOICEID;   

	            angular.forEach(receipt,function(value,key,obj){ 
                   value.INVOICEID = parseInt(value.INVOICEID);
                });    

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return receipt;
		}

	};
})

app.factory('CustomerOrderItemsList',function ($http, Global){
	let orderitems = []; 

	return{
		Load_CustomerOrderItems:function(CUSTOMERID){

    		$http.post( Global.BaseUrl() + 'orders/get-form-dropdown-customer-order-items', {CUSTOMERID:CUSTOMERID}, Global.AjaxConfig()).then(function(response){
	             
	            orderitems = response.data.CUSTOMER_ITEMS;

				data = [];
				data = response.data;

                angular.forEach(orderitems,function(value,key,obj){ 
                    value.ITEMID = parseInt(value.ITEMID);
                });
	          

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return orderitems;
		}

	};
})

app.factory('CustomerStockOutItemsList',function ($http, Global){
	let orderitems = [];

	return{
		Load_Customer_Stock_Out_Items:function(CUSTOMERID){

    		$http.post( Global.BaseUrl() + 'orders/get-form-dropdown-customer-order-items', {CUSTOMERID:CUSTOMERID}, Global.AjaxConfig()).then(function(response){
	            
	            orderitems = response.data.CUSTOMER_ITEMS;

                angular.forEach(orderitems,function(value,key,obj){ 
                    value.ITEMID = parseInt(value.ITEMID);
                });
	          

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return orderitems;
		}

	};
})


 
app.factory('MachineListRetrieve',function ($http, Global){
	let machines_retrieve = [];

	return{ 
		Load_Machines_Retrieve:function(){
			if(machines_retrieve.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'items/get-form-machine-info-retrieve', ).then(function(response){
    
	            machines_retrieve = response.data.MACHINES_RETRIEVE;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		Machine_List_Retrieve:function(){
			return machines_retrieve;
		}

	};

})

app.factory('StatusList',function ($http, Global){
	let status = [];

	return{
		Load_Status:function(){
			$http.post( Global.BaseUrl() +'orders/get-form-dropdown-status-list', ).then(function(response){
    
	            status = response.data.STATUS;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return status;
		}

	}; 

})

app.factory('CustomersList',function ($http, Global){
	let customers = [];

	return{
		Load_Customers:function(){
			if(customers.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'price/get-form-dropdown-customers-info', ).then(function(response){
    
	            customers = response.data.CUSTOMERS;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		Customers_List:function(){
			return customers;
		}

	};  

})

app.factory('ActivityVisitList',function ($http, Global){
	let type = [];

	return{
		Load_Activity_Visit:function(){
			if(type.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'activity/get-activity-visit-list', ).then(function(response){
    
	            type = response.data.ACTIVITYVISIT;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return type;
		}

	};  

})

app.factory('ClassificationList',function ($http, Global){
	let classify = [];

	return{
		Load_Classification:function(){
			if(classify.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'activity/get-classification-list', ).then(function(response){
    
	            classify = response.data.CLASSIFICATION;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return classify;
		}

	};  

})

app.factory('HospitalList',function ($http, Global){
	let hospital = [];

	return{
		Load_Hospital:function(){
			if(hospital.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'activity/get-hospital-list', ).then(function(response){
    
	            hospital = response.data.HOSPITAL;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return hospital;
		}

	};  

})

app.factory('ItemsList',function ($http, Global){

	let items = [];
	return{
		Load_Items:function(){
			$http.post( Global.BaseUrl() +'price/get-form-dropdown-items-info', ).then(function(response){
    			
	            items = response.data.ITEMS;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		Items_List:function(){
			return items;
		}

	};
})

app.factory('PriceTypeList',function ($http, Global){

	let type = [];
	return{
		Load_Price_Type:function(){
			$http.post( Global.BaseUrl() +'price/price-type', ).then(function(response){
    			
	            type = response.data.PRICETYPE;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		Price_Type_List:function(){
			return type;
		}

	};
})

app.factory('MaintenanceStatusList',function ($http, Global){

	let status = [];
	return{
		Load_Status:function(){
			$http.post( Global.BaseUrl() +'maintenance/get-form-dropdown-status', ).then(function(response){
    			
	            status = response.data.STATUS;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return status;
		}
	};

})

app.factory('OfficialReceiptList',function ($http, Global, $filter){

	let or = [];
	return{
		Load_Receipt:function(FORM){

		    $http.post( Global.BaseUrl() + 'payment/get-form-dropdown-or-no', {FORM:FORM}, Global.AjaxConfig()).then(function(response){
    			
    			or = response.data.RECEIPT;	

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return or;
		}
	}; 

}) 

app.factory('SalesRepresentativeList',function ($http, Global){

	let sales = [];
	return{
		Load_Sales:function(ORNO){
			$http.post( Global.BaseUrl() +'payment/get-form-dropdown-sales', ).then(function(response){
	            
	            sales = response.data.SALES;          

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return sales; 
		}
	};

})

app.factory('ClientList',function ($http, Global){

	let client = [];
	return{
		Load_Client_Type:function(FORM){
			$http.post( Global.BaseUrl() +'customers/client-type', ).then(function(response){
	            
	            client = response.data.CLIENT;         

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return client; 
		}
	};

})

app.factory('BankList',function ($http, Global){

	let bank = [];
	return{
		Load_Bank:function(){
			if(bank.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'payment/get-form-dropdown-bank', ).then(function(response){
    
	            bank = response.data.BANK;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return bank;
		}
	}; 
 
}) 

app.factory('OrderedByList',function ($http, Global){

	let orderby = [];

	return{
		Load_OrderedByUsers:function(ORDEREDBY){
    		$http.post( Global.BaseUrl() + 'orders/get-form-dropdown-ordered-by-users', {ORDEREDBY:ORDEREDBY}, Global.AjaxConfig()).then(function(response){
	            
	            orderby = response.data.ORDERED_BY;

				data = [];
				data = response.data;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},

		List:function(){
			return orderby;
		}
	};

})

app.factory('UsersList',function ($http, Global){

	let users = [];
	return{
		Load_Users:function(){
			if(users.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'orders/get-form-dropdown-users-info', ).then(function(response){
    
	            users = response.data.USERS;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		Users_List:function(){
			return users;
		}
	};

})

app.factory('UserCategoriesList',function ($http, Global){

	let usercategories = [];
	return{
		Load_Userscategories:function(){
			if(usercategories.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'users/get-form-dropdown-usercategories-info', ).then(function(response){
    
	            usercategories = response.data.USERCATEGORIES;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		Usercategories_List:function(){
			return usercategories;
		}
	};

})    

app.factory('PaymentList',function ($http, Global){

	let pay = [];
	return{
		Load_Payment_No:function(FORM){

			$http.post( Global.BaseUrl() +'deposit/payment-no-list',{FORM:FORM} ).then(function(response){
    
	            pay = response.data.PAYMENTNO;
	    
	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return pay;
		}
	}; 
 
})   

app.factory('DepositList',function ($http, Global){

	let dp = [];
	return{
		Load_Users:function(){
			if(dp.length > 0){
				return false;
			}
			$http.post( Global.BaseUrl() +'deposit/get-form-dropdown-users', ).then(function(response){
    
	            dp = response.data.USERS;

	        }, function(err){
	            Global.Alert(err.statusText,'System');
	        })
		},
		List:function(){
			return dp;
		}
	}; 
 
})



