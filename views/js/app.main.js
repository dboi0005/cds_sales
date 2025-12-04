Object.defineProperty(Number.prototype, "decimal", {
	get: function decimal() {
		var f = Math.pow(10, 2);
		return Math.round(this * f) / f;
	},
});

var app = angular.module("my-app", [
	"ngMaterial",
	"ngMessages",
	"ngSanitize",
	"ngRoute",
	"thatisuday.dropzone",
]);

app.config(function ($mdThemingProvider, $provide) {
	$mdThemingProvider
		.theme("default")
		.primaryPalette("indigo")
		.accentPalette("blue")
		.warnPalette("red")
		.backgroundPalette("grey");
});

app.config(function ($routeProvider, $locationProvider) {
	$routeProvider
		.when("/", {
			templateUrl: "views/page_dashboard.html",
		})
		.when("/dashboard", {
			templateUrl: "views/page_dashboard.html",
		})

		// login
		.when("/login", {
			templateUrl: "views/page_login.html",
		})

		.when("/prices", {
			templateUrl: "views/page_price.html",
		})
		.when("/prices/:PID", {
			templateUrl: "views/form_add_price.html",
		})

		.when("/sales-order", {
			templateUrl: "views/page_orders.html",
		})
		.when("/sales-order/:PID", {
			templateUrl: "views/form_add_orders.html",
		})

		.when("/stockout", {
			templateUrl: "views/page_stock_out.html",
		})
		.when("/stockout/:PID", {
			templateUrl: "views/form_add_stock_out.html",
		})

		.when("/invoicing", {
			templateUrl: "views/page_invoicing.html",
		})
		.when("/invoicing/:PID", {
			templateUrl: "views/form_add_invoicing.html",
		})
		.when("/billing", {
			templateUrl: "views/page_billing.html",
		})
		.when("/receipt", {
			templateUrl: "views/page_receipt.html",
		})
		.when("/receipt/:PID", {
			templateUrl: "views/form_add_receipt.html",
		})

		.when("/maform", {
			templateUrl: "views/page_mark_assessment.html",
		})
		.when("/maform/:PID", {
			templateUrl: "views/form_add_mark_assessment.html",
		})

		.when("/payment", {
			templateUrl: "views/page_payment.html",
		})
		.when("/payment/:PID", {
			templateUrl: "views/form_add_payment.html",
		})

		// deposit
		.when("/deposit", {
			templateUrl: "views/page_deposit.html",
		})
		.when("/deposit/:PID", {
			templateUrl: "views/form_add_deposit.html",
		})

		// maintenance
		.when("/maintenance", {
			templateUrl: "views/page_maintenance.html",
		})
		.when("/maintenance/:PID", {
			templateUrl: "views/form_add_maintenance.html",
		})

		// activity
		.when("/daily-activity", {
			templateUrl: "views/page_activity.html",
		})
		.when("/daily-activity/:PID", {
			templateUrl: "views/form_add_activity.html",
		})

		.when("/sales-inventory", {
			templateUrl: "views/page_sales_inventory.html",
		})
		.when("/sales-register", {
			templateUrl: "views/page_sales_register.html",
		})
		.when("/sales-summary", {
			templateUrl: "views/page_sales_summary.html",
		})
		.when("/sales-ar-aging", {
			templateUrl: "views/page_sales_ar_aging.html",
		})
        .when("/service-report", {
			templateUrl: "views/page_service_report.html",
		})
        .when("/equipment", {
			templateUrl: "views/page_equipment.html",
		})
                .when("/equipment/:PID", {
			templateUrl: "views/form_add_equipment.html",
		})
        .when("/equipment-classification", {
			templateUrl: "views/page_equipment_classification.html",
		})
          .when("/equipment-classification/:PID", {
			templateUrl: "views/form_add_equipment_classification.html",
		})
        .when("/spareparts", {
			templateUrl: "views/page_spareparts.html",
		})
        .when("/spareparts/:PID", {
            templateUrl: "views/form_add_spareparts.html",
        })
        .when("/spareparts-classification", {
			templateUrl: "views/page_spareparts_classification.html",
		})
        .when("/spareparts-classification/:PID", {
			templateUrl: "views/form_add_spareparts_classification.html",
		})

        .when("/supplier", {
			templateUrl: "views/page_supplier.html",
		})
         .when("/supplier/:PID", {
			templateUrl: "views/form_add_supplier.html",
		})



		.when("/dar", {
			templateUrl: "views/page_activity_report.html",
		})

		.when("/account", {
			templateUrl: "views/page_account.html",
		})
		.when("/account/:PID", {
			templateUrl: "views/page_account.html",
		})
		.when("/users", {
			templateUrl: "views/page_users.html",
		})
		.when("/users/:PID", {
			templateUrl: "views/form_add_users.html",
		})
		.when("/classification", {
			templateUrl: "views/page_machine.html",
		})
		.when("/classification/:PID", {
			templateUrl: "views/form_add_machine.html",
		})
		.when("/items", {
			templateUrl: "views/page_items.html",
		})
		.when("/items/:PID", {
			templateUrl: "views/form_add_items.html",
		})
		.when("/clients", {
			templateUrl: "views/page_customers.html",
		})
		.when("/clients/:PID", {
			templateUrl: "views/form_add_customers.html",
		})
		.when("/units", {
			templateUrl: "views/page_unit.html",
		})
		.when("/units/:PID", {
			templateUrl: "views/form_add_unit.html",
		})
		.when("/bank", {
			templateUrl: "views/page_bank.html",
		})
		.when("/bank/:PID", {
			templateUrl: "views/form_add_bank.html",
		})

		// support
		.when("/support-ticket", {
			templateUrl: "views/page_support_ticket.html",
		})
		.when("/support-task", {
			templateUrl: "views/page_support_task.html",
		})

		// marketing assessment
		.when("/maf", {
			templateUrl: "views/page_mark_assessment.html",
		})
		.when("/maf/:PID", {
			templateUrl: "views/form_add_mark_asessment.html",
		})

		//geolocation
		.when("/monitoring", {
			templateUrl: "views/page_monitoring.html",
		})

		.when("/service-report/:ID", {
			templateUrl: "views/form_add_service_report.html",
		})



		// on error
		.when("/error-404", {
			templateUrl: "views/page_error.html",
			controller: function ($scope, Global) {
				Global.Set_Page("Error 404");

				$scope.imagePath = Global.BaseUrl("assets/images/no_access.svg");
			},
		})
		.otherwise("/error-404");
});

app.controller(
	"NavigationController",
	function ($scope, $mdDialog, Global, LogServices) {
		Global.Set_Me();

		$scope.Me = function () {
			return Global.Me();
		};

		$scope.Page = function () {
			return Global.Page();
		};

		$scope.Report_Is_Active = function () {
			if (
				Global.Page().title == "Sales Inventory" ||
				Global.Page().title == "Sales Register" ||
				Global.Page().title == "Sales Summary" ||
				Global.Page().title == "AR Aging" ||
				Global.Page().title == "Daily Activity Report"
			) {
				return true;
			} else {
				return false;
			}
		};

		$scope.Settings_Is_Active = function () {
			if (
				Global.Page().title == "Users" ||
				Global.Page().title == "Clients" ||
				Global.Page().title == "Classification" ||
				Global.Page().title == "Items" ||
				Global.Page().title == "Units"
			) {
				return true;
			} else {
				return false;
			}
		};

		$scope.Support_Is_Active = function () {
			if (
				Global.Page().title == "Support Ticket" ||
				Global.Page().title == "Support Task" ||
				Global.Page().title == "Support Calender"
			) {
				return true;
			} else {
				return false;
			}
		};

		$scope.Is_Noti_Status = function () {
			return LogServices.Is_Noti_Status();
		};

		$scope.Request_Notification = function () {
			LogServices.Request_Notification(true);
		};

		$scope.Toggle_Geolocation = function () {
			LogServices.Toggle_Geolocation();
		};

		$scope.Init = function () {
			LogServices.Request_Notification();
			LogServices.Toggle_Geolocation();
		};
	}
);

function Mdl_Content_Scroll() {
	var positionTop = document.getElementById("mdlContent").scrollTop;
	if (positionTop > 100) {
		$("#mdlHeader").addClass("scrollShadow");
	} else {
		$("#mdlHeader").removeClass("scrollShadow");
	}
}

$(window).on("hashchange", function (e) {
	$("#mdlHeader").removeClass("scrollShadow");
});
