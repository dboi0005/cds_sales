Object.defineProperty(Number.prototype, "decimal", {
    get: function decimal() {
        var f = Math.pow(10, 2);
        return Math.round( this * f ) / f;
    }
});


var app = angular.module('my-app', ['ngMaterial', 'ngMessages', 'ngSanitize', 'ngRoute', 'ngPrint', 'thatisuday.dropzone']); 


// ================ Themes
app.config(function($mdThemingProvider, $provide) {
   
    $mdThemingProvider.theme('default')
    .primaryPalette('indigo')
    .accentPalette('blue')
    .warnPalette('red')
    .backgroundPalette('grey');

}); 


// deprecated
app.directive('forceSelectFocus', function() {
  return {
    restrict: 'A',
    require: ['^^mdSelect', '^ngModel'],
    link: function(scope, element, controller) {
      scope.$watch(function () {
        let foundElement = element;
        while (!foundElement.hasClass('md-select-menu-container')) {
          foundElement = foundElement.parent();
        }
        return foundElement.hasClass('md-active');
      }, function (newVal) {
        if (newVal) {
            element.focus();
        }
      })
    }
  }
});
 
// deprecated
app.directive('fileModel', function ($parse) {
    return {
        restrict: 'A',
        link: function (scope, element, attrs) {
            var model       = $parse(attrs.fileModel);
            var modelSetter = model.assign;

            element.bind('change', function () {
                scope.$apply(function () {
                    modelSetter(scope, element[0].files[0]);
                });  
            });
        } 
    }; 
});

// selection for multiple upload of images
app.directive('ngFile', ['$parse', function ($parse) {
  return {
   restrict: 'A',
   link: function(scope, element, attrs) {
     element.bind('change', function(){

     $parse(attrs.ngFile).assign(scope,element[0].files)
     scope.$apply();
   });
  }
 };
}]);

// deprecated
app.config(function ($routeProvider, $locationProvider) {

	$routeProvider 
    .when("/", {
		templateUrl: "views/page_dashboard.html"
	})

    // login 
    .when("/login", {
        templateUrl: "views/page_login.html" 
    }) 

    // machine
    .when("/machine", {
        templateUrl: "views/page_machine.html"
    })
    .when("/machine/:PID", {
        templateUrl: "views/form_add_machine.html" 
    })

    // items 
    .when("/items", {
        templateUrl: "views/page_items.html"
    })
    .when("/items/:PID", {
        templateUrl: "views/form_add_items.html" 
    })

    // customers
    .when("/customers", {
        templateUrl: "views/page_customers.html"
    })
    .when("/customers/:PID", {
        templateUrl: "views/form_add_customers.html"
    })

    // price
    .when("/price", {
        templateUrl: "views/page_price.html"
    })
    .when("/price/:PID", {
        templateUrl: "views/form_add_price.html"
    })

    // orders       
    .when("/orders", {
        templateUrl: "views/page_orders.html"
    })
    .when("/orders/:PID", {
        templateUrl: "views/form_add_orders.html"
    })

    // stockout       
    .when("/stockout", {
        templateUrl: "views/page_stock_out.html"
    })
    .when("/stockout/:PID", {
        templateUrl: "views/form_add_stock_out.html"
    })

    // invoicing       
    .when("/invoicing", {
        templateUrl: "views/page_invoicing.html"
    })
    .when("/invoicing/:PID", {
        templateUrl: "views/form_add_invoicing.html"
    })
    .when("/directinvoicing/:PID", {
        templateUrl: "views/form_add_direct_invoicing.html"
    })

    // billing
    .when("/billing", {
        templateUrl: "views/page_billing.html"
    })

    // receipt       
    .when("/receipt", {
        templateUrl: "views/page_receipt.html"
    })
    .when("/receipt/:PID", {
        templateUrl: "views/form_add_receipt.html"
    })

    // payment
    .when("/payment", {
        templateUrl: "views/page_payment.html"
    })
    .when("/payment/:PID", {
        templateUrl: "views/form_add_payment.html"
    })

    // deposit
    .when("/deposit", {
        templateUrl: "views/page_deposit.html"
    })
    .when("/deposit/:PID", {
        templateUrl: "views/form_add_deposit.html"
    })

    // maintenance
    .when("/maintenance", {
        templateUrl: "views/page_maintenance.html"
    })
    .when("/maintenance/:PID", {
        templateUrl: "views/form_add_maintenance.html"
    })

    // activity
    .when("/activity", {
        templateUrl: "views/page_activity.html"
    })
    .when("/activity/:PID", {
        templateUrl: "views/form_add_activity.html"
    })

    // usercategories 
    .when("/usercategories", {
        templateUrl: "views/page_user_categories.html"
    })
    .when("/usercategories/:PID", {
        templateUrl: "views/form_add_user_categories.html"
    })

    // users
    .when("/users", {
        templateUrl: "views/page_users.html"
    })
    .when("/users/:PID", {
        templateUrl: "views/form_add_users.html"
    })

    // unit
    .when("/unit", {
        templateUrl: "views/page_unit.html"
    })
    .when("/unit/:PID", {
        templateUrl: "views/form_add_unit.html"
    })

    // bank
    .when("/bank", {
        templateUrl: "views/page_bank.html"
    })
    .when("/bank/:PID", {
        templateUrl: "views/form_add_bank.html"
    })

    // inventory
    .when("/inventory", {
        templateUrl: "views/page_inventory.html"
    })

    // summary
    .when("/summary", {
        templateUrl: "views/page_summary.html"
    })

    // sales summary
    .when("/sales-summary", {
        templateUrl: "views/page_sales_summary.html"
    })

    // activity report
    .when("/activity-report", {
        templateUrl: "views/page_activity_report.html"
    })

    // account
    .when("/account", {
        templateUrl: "views/page_account.html"
    })
    .when("/account/:PID", {
        templateUrl: "views/page_account.html"
    })

    // on error
	.when("/error-404", {
		templateUrl: "views/page_error.html"
	})
	.otherwise("/error-404");

});



app.controller('NavigationController',function ($scope, $mdDialog, Global){


    Global.Set_Me();
    
    $scope.isLoading = false; 



    $scope.FORM = {
        H_DASHBOARD:false,
        H_PRICE:false,
        H_ORDERS:false,
        H_STOCKOUT:false,
        H_INVOICING:false,
        H_BILLING:false,
        H_RECEIPT:false,
        H_PAYMENT:false,
        H_DEPOSIT:false,
        H_MAINTENANCE:false,
        H_ACTIVITY:false,
        H_INVENTORY:false,
        H_SUMMARY:false,
        H_SALESSUMMARY:false,
        H_ACTIVITYREPORT:false,
        H_USERCATEGORIES:false,
        H_USERS:false,
        H_MACHINE:false,
        H_ITEMS:false,
        H_CUSTOMERS:false,
        H_UNIT:false,
        H_BANK:false
    }
    
    $scope.Dashboard = function(){
        
        $scope.FORM.H_DASHBOARD   = true;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Price = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = true;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;
    }

    $scope.Orders = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = true;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Stockout = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = true;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Invoicing = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = true;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Billing = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = true;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Receipt = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = true;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Payment = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = true;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Deposit = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = true;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Maintenance = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = true;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Activity = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = true;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Inventory = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = true;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Summary = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = true;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Salessummary = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = true;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Activityreport = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = true;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Usercategories = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = true;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Users = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = true;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Machine = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = true;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Items = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = true;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Customers = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = true;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Unit = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = true;
        $scope.FORM.H_BANK           = false;

    }

    $scope.Bank = function(){

        $scope.FORM.H_DASHBOARD   = false;
        $scope.FORM.H_PRICE       = false;
        $scope.FORM.H_ORDERS      = false;
        $scope.FORM.H_STOCKOUT    = false;
        $scope.FORM.H_INVOICING   = false;
        $scope.FORM.H_BILLING     = false;
        $scope.FORM.H_RECEIPT     = false;
        $scope.FORM.H_PAYMENT     = false;
        $scope.FORM.H_DEPOSIT     = false;
        $scope.FORM.H_MAINTENANCE = false;
        $scope.FORM.H_ACTIVITY    = false;

        $scope.FORM.H_INVENTORY    = false;
        $scope.FORM.H_SUMMARY      = false;
        $scope.FORM.H_SALESSUMMARY = false;
        $scope.FORM.H_ACTIVITYREPORT = false;

        $scope.FORM.H_USERCATEGORIES = false;
        $scope.FORM.H_USERS          = false;
        $scope.FORM.H_MACHINE        = false;
        $scope.FORM.H_ITEMS          = false;
        $scope.FORM.H_CUSTOMERS      = false;
        $scope.FORM.H_UNIT           = false;
        $scope.FORM.H_BANK           = true;

    }

    $scope.My_Account = function(){    
        $scope.FORM = {
            H_DASHBOARD:false,
            H_PRICE:false,
            H_ORDERS:false,
            H_STOCKOUT:false,
            H_INVOICING:false,
            H_BILLING:false,
            H_RECEIPT:false,
            H_PAYMENT:false,
            H_DEPOSIT:false,
            H_MAINTENANCE:false,
            H_ACTIVITY:false,
            H_INVENTORY:false,
            H_SUMMARY:false,
            H_SALESSUMMARY:false,
            H_ACTIVITYREPORT:false,
            H_USERCATEGORIES:false,
            H_USERS:false,
            H_MACHINE:false,
            H_ITEMS:false,
            H_CUSTOMERS:false,
            H_UNIT:false,
            H_BANK:false
        }
    }

    //user category
    $scope.USERCATEGORIES = GLOBAL_USER_CATEGORIES;

    // 2 accounting, 3 admin
    if($scope.USERCATEGORIES == 2 || $scope.USERCATEGORIES == 3){
        $scope.CATEGORYVALUE = 1;
    }
    else{
        $scope.CATEGORYVALUE = 0;
    }

    $scope.Session_Me = function(){ 
        return Global.Session_Get_Me();
    }

    $scope.Page = function(){  
        return Global.Page();
    }
 
    $scope.Init = function(){  
        Global.Session_Set_Me();
    }

    $scope.PageTitle = function(){
        return Global.pagetitle;
    }

    $scope.status = '';
    $scope.customFullscreen = false;
    $scope.showAlert = function (ev) {
        $mdDialog.show(
          $mdDialog.alert()
            .parent(angular.element(document.querySelector('#popupContainer')))
            .clickOutsideToClose(true)
            .title('Username')
            .textContent(GLOBAL_USER_NAME)
            .ariaLabel('Profile Dialog')
            .ok('Cancel')
            .targetEvent(ev)
        );
    };
    
});


