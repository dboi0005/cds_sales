<?php $v = '?' . date('YmdHis', time()); ?>

<!DOCTYPE html> 
<html ng-app="my-app"> 
	<head>
		
		<title>Sales Management System</title>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
		<meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
		<meta http-equiv="pragma" content="no-cache"/>

		<link rel="shortcut icon" href="<?php echo base_url('assets/images/favicon.ico'); ?>" type="image/x-icon">
		<link rel="icon" href="<?php echo base_url('assets/images/favicon.ico'); ?>" type="image/x-icon">
		
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link href="https://fonts.googleapis.com/css2?family=Heebo:wght@300;400;500&display=swap" rel="stylesheet">
		
		<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
		<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
		<link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">


		<link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/mdl/material.min.css'); ?>">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/angularjsmaterial/angular-material.min.css'); ?>">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/angularjsmaterial/material_icons/mi_style.css'); ?>">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/dropzone/min/dropzone.min.css'); ?>">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/croppie/croppie.css'); ?>">
		<link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/style.css') . $v; ?>">
		<link href='https://api.mapbox.com/mapbox-gl-js/v3.11.0/mapbox-gl.css' rel='stylesheet' />
		
		<!-- plugins -->
		<script src="<?php echo base_url('assets/jquery-3.6.3.min.js'); ?>"></script>         
		<script src="<?php echo base_url('assets/mdl/material.min.js'); ?>"></script>         
		<script src="<?php echo base_url('assets/dropzone/min/dropzone.min.js'); ?>"></script>
		<script src="<?php echo base_url('assets/dropzone/filereader.js'); ?>"></script>
		<script src="<?php echo base_url('assets/croppie/croppie.js'); ?>"></script>
		<script src="<?php echo base_url('assets/signaturepad/signature_pad.js'); ?>"></script>
		
		<script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0-beta/dist/chart.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.2.1/chart.min.js"></script>

		<!-- firebase -->
		<script src="https://www.gstatic.com/firebasejs/7.18.0/firebase-app.js"></script>
		<script src="https://www.gstatic.com/firebasejs/7.18.0/firebase-messaging.js"></script>
		<script src="<?php echo base_url('views/js/firebase.js') . $v; ?>"></script>

		<!-- geolocation -->
		<script src='https://api.mapbox.com/mapbox-gl-js/v3.11.0/mapbox-gl.js'></script>


		<!-- MAIN URL -->
		<script>
			var GLOBAL_BASEURL         = '<?php echo base_url(); ?>';
			var GLOBAL_USER_ID         = '<?php echo $this->session->ID; ?>';
			var GLOBAL_NAME            = '<?php echo $this->session->NAME; ?>';
			var GLOBAL_DESIGNATION     = '<?php echo $this->session->DESIGNATION; ?>';
			var GLOBAL_AVATAR          = '<?php echo $this->session->AVATAR; ?>';
			var GLOBAL_USER_NAME       = '<?php echo $this->session->USER_NAME; ?>'; 
			var GLOBAL_USER_LEVEL      = '<?php echo $this->session->USER_LEVEL; ?>'; 
			var GLOBAL_FIREBASE_TOKEN  = ''; 
			
			var GLOBAL_Is_Admin        = '<?php echo $this->session->isAdmin; ?>'; 
			var GLOBAL_Is_Accounting   = '<?php echo $this->session->isAccounting; ?>'; 
			var GLOBAL_Is_Purchasing   = '<?php echo $this->session->isPurchasing; ?>'; 
			var GLOBAL_Is_Sales        = '<?php echo $this->session->isSales; ?>'; 
			var GLOBAL_Is_Engineer     = '<?php echo $this->session->isEngineer; ?>'; 
			var GLOBAL_Is_Logistics    = '<?php echo $this->session->isLogistics; ?>'; 
			var GLOBAL_Is_SalesManager = '<?php echo $this->session->isSalesManager; ?>';

			//DEPRECATED
			var GLOBAL_USER_CATEGORIES = null;
			
		</script> 

		<!-- Angularjs --> 
		<script src="<?php echo base_url('assets/angularjs/angular.min.js'); ?>"></script> 
		<script src="<?php echo base_url('assets/angularjs/angular-animate.min.js'); ?>"></script>
		<script src="<?php echo base_url('assets/angularjs/angular-aria.min.js'); ?>"></script>
		<script src="<?php echo base_url('assets/angularjs/angular-messages.min.js'); ?>"></script>
		<script src="<?php echo base_url('assets/angularjs/angular-sanitize.min.js'); ?>"></script>
		<script src="<?php echo base_url('assets/angularjs/angular-route.min.js'); ?>"></script>
		
		<!-- Angularjs Plugin -->
		<script src="<?php echo base_url('assets/angularjsmaterial/angular-material.min.js'); ?>"></script>
		<script src="<?php echo base_url('assets/dropzone/angularjs/ng-dropzone.min.js'); ?>"></script>
		
		<!-- Your angularjs script and routes & services -->
		<script src="<?php echo base_url('views/js/app.main.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/global.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/file.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/logs.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/other.services.js') . $v; ?>"></script>                
		
		<!-- deprecated -->
		<script src="<?php echo base_url('views/js/masterlist.services.js') . $v; ?>"></script>
		
		<!-- ok -->
		<script src="<?php echo base_url('views/js/account.page.controller.js') . $v; ?>"></script>
		
		<!-- pending -->
		<script src="<?php echo base_url('views/js/dashboard.page.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/machines.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/machines.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/machines.form.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/items.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/items.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/items.form.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/customers.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/customers.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/customers.form.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/assessment.dialog.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/prices.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/prices.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/prices.form.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/orders.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/orders.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/orders.form.controller.js') . $v; ?>"></script>

		<!-- pending -->
		<script src="<?php echo base_url('views/js/stock.out.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/stock.out.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/stock.out.form.controller.js') . $v; ?>"></script> 

		<!-- ok but need SO and Stockout config -->
		<script src="<?php echo base_url('views/js/invoicing.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/invoicing.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/invoicing.form.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/billing.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/billing.page.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/receipt.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/receipt.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/receipt.form.controller.js') . $v; ?>"></script>

		<!-- pending -->
		<script src="<?php echo base_url('views/js/payment.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/payment.form.controller.js') . $v; ?>"></script>

		<!-- pending -->
		<script src="<?php echo base_url('views/js/deposit.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/deposit.form.controller.js') . $v; ?>"></script>

		<!-- pending -->
		<script src="<?php echo base_url('views/js/maintenance.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/maintenance.form.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/activity.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/activity.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/activity.form.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/sales.inventory.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/sales.register.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/sales.summary.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/sales.araging.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/activity.report.page.controller.js') . $v; ?>"></script>


        <script src="<?php echo base_url('views/js/servicereport.services.js') . $v; ?>"></script>
        <script src="<?php echo base_url('views/js/service.report.controller.js') . $v; ?>"></script>
        <script src="<?php echo base_url('views/js/service.report.form.controller.js') . $v; ?>"></script>

        <script src="<?php echo base_url('views/js/equipment.services.js') . $v; ?>"></script>      
        <script src="<?php echo base_url('views/js/equipment.page.controller.js') . $v; ?>"></script>
        <script src="<?php echo base_url('views/js/equipment.form.controller.js') . $v; ?>"></script>

        <script src="<?php echo base_url('views/js/equipmentClassification.services.js') . $v; ?>"></script>
        <script src="<?php echo base_url('views/js/equipmentClassification.page.controller.js') . $v; ?>"></script>
        <script src="<?php echo base_url('views/js/equipmentClassification.form.controller.js') . $v; ?>"></script>

        <script src="<?php echo base_url('views/js/spareparts.services.js') . $v; ?>"></script>
        <script src="<?php echo base_url('views/js/spareparts.page.controller.js') . $v; ?>"></script>
        <script src="<?php echo base_url('views/js/spareparts.form.controller.js') . $v; ?>"></script>

        <script src="<?php echo base_url('views/js/sparepartsClassification.services.js') . $v; ?>"></script>
        <script src="<?php echo base_url('views/js/sparepartsClassification.page.controller.js') . $v; ?>"></script>
        <script src="<?php echo base_url('views/js/sparepartsClassification.form.controller.js') . $v; ?>"></script>


        <script src="<?php echo base_url('views/js/supplier.services.js') . $v; ?>"></script>      
        <script src="<?php echo base_url('views/js/supplier.page.controller.js') . $v; ?>"></script>
        <script src="<?php echo base_url('views/js/supplier.form.controller.js') . $v; ?>"></script>




		<!-- ok -->
		<script src="<?php echo base_url('views/js/users.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/users.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/users.form.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/unit.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/unit.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/unit.form.controller.js') . $v; ?>"></script>

		<!-- ok -->
		<script src="<?php echo base_url('views/js/bank.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/bank.form.controller.js') . $v; ?>"></script>
		
		<!-- ok -->
		<script src="<?php echo base_url('views/js/support.ticket.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/support.task.page.controller.js') . $v; ?>"></script>

		<!-- marketing assessment -->
		<script src="<?php echo base_url('views/js/maf.services.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/maf.page.controller.js') . $v; ?>"></script>
		<script src="<?php echo base_url('views/js/maf.form.controller.js') . $v; ?>"></script>

		<!-- geolocation page -->
		<script src="<?php echo base_url('views/js/monitoring.page.controller.js') . $v; ?>"></script>

	</head>
	

	<body class="main" ng-controller="NavigationController" ng-init="Init();">

		<div class="mdl-layout mdl-js-layout mdl-layout--fixed-drawer mdl-layout--fixed-header">

			<header id="mdlHeader" class="mdl-layout__header">
				<md-progress-linear ng-if="Page().isLoading"  md-mode="query"  class="md-warn"></md-progress-linear>
				<div class="mdl-layout__header-row">
					<md-button ng-if="Page().backUrl" ng-href="{{Page().backUrl}}" tabindex="0" role="button" class="btn-back" ><md-icon>arrow_back</md-icon></md-button>
					
					<span class="md-title">{{Page().title}}</span>
					<div class="mdl-layout-spacer"> </div>
					<nav class="mdl-navigation">
						<md-button ng-show="Is_Geo_Status()" ng-click="Toggle_Geolocation()" class="md-icon-button md-primary">
							<span class="material-icons-outlined">location_on</span>
						</md-button>
						<md-button ng-hide="Is_Geo_Status()" ng-click="Toggle_Geolocation()" class="md-icon-button">
							<span class="material-icons-outlined">location_off</span>
						</md-button>
						<md-button ng-show="Is_Noti_Status()" ng-click="Request_Notification()" class="md-icon-button md-primary">
							<span class="material-icons-outlined">notifications_active</span>
						</md-button>
						<md-button ng-hide="Is_Noti_Status()" ng-click="Request_Notification()" class="md-icon-button">
							<span  class="material-icons-outlined">notifications_off</span>
						</md-button>
					</nav>
				</div>
			</header>

			<div class="mdl-layout__drawer">

				<div class="user-panel-wrapper">
					<img ng-src="{{Me().AVATAR}}">
					<div class="user-info">
						<h6>{{Me().NAME}}</h6>
						<label for="">{{Me().DESIGNATION}}</label>
						<div>
							<md-button href="#!/account"  class="md-primary md-hue-3 md-raised">Account</md-button>
						</div>
					</div>
				</div>


				<nav class="mdl-navigation scroll" >    
					<a ng-if="Me().isAdmin || Me().isAccounting || Me().isSales || Me().isSalesManager || Me().isPurchasing" href="#!/dashboard" class="mdl-navigation__link " ng-class="{'active' :  Page().title == 'Dashboard'}" >
						<span class="material-icons-outlined ">dashboard</span>Dashboard 
					</a>               
					<a ng-if="Me().isAdmin || Me().isAccounting || Me().isSales || Me().isSalesManager" href="#!/prices" class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Prices'}" >
						<span class="material-icons-outlined ">credit_score</span>Prices
					</a>
					<a ng-if="Me().isAdmin || Me().isAccounting || Me().isPurchasing || Me().isSales || Me().isSalesManager" href="#!/sales-order" class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Sales Order'}" >
						<span class="material-icons-outlined ">assignment</span>Sales Order
					</a>
					<a ng-if="Me().isAdmin || Me().isAccounting || Me().isPurchasing || Me().isSalesManager" href="#!/stockout"  class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Stock Out'}" >
						<span class="material-icons-outlined ">inventory_2</span>Stock Out
					</a>
					<a ng-if="Me().isAdmin || Me().isAccounting || Me().isSales  || Me().isSalesManager || Me().isPurchasing" href="#!/invoicing" class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Invoicing'}" >
						<span class="material-icons-outlined ">production_quantity_limits</span>Invoicing
					</a>
					<a ng-if="Me().isAdmin || Me().isAccounting" href="#!/billing"  class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Billing'}">
						<span class="material-icons-outlined ">receipt_long</span>Billing 
					</a>
					<a ng-if="Me().isAdmin || Me().isAccounting || Me().isSales || Me().isSalesManager" href="#!/receipt" class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Official Receipt'}" >
						<span class="material-icons-outlined ">receipt</span>Official Receipt
					</a>
					<!-- <a ng-if="Me().isAdmin || Me().isAccounting" href="#!/payment"  class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Payment'}" >
						<span class="material-icons-outlined ">payment</span>Payment
					</a>
					<a ng-if="Me().isAdmin || Me().isAccounting" href="#!/deposit"  class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Deposit'}" >
						<span class="material-icons-outlined ">account_balance</span>Deposit
					</a>
					<a ng-if="Me().isAdmin || Me().isSales" href="#!/maintenance" class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Maintenance'}" >
						<span class="material-icons-outlined ">handyman</span>Maintenance
					</a> -->
					<a ng-if="Me().isAdmin || Me().isSales || Me().isSalesManager || Me().isAccounting" href="#!/daily-activity" class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Daily Activity'}" >
						<span class="material-icons-outlined ">fact_check</span>Daily Activity
					</a>
					<a ng-if="Me().isAdmin || Me().isSales || Me().isSalesManager" href="#!/maform"  class="mdl-navigation__link " ng-class="{'active' : Page().title == 'MAF'}" >
						<span class="material-icons-outlined ">note_alt</span>MAF
					</a>
					<a ng-if="Me().isAdmin" href="#!/monitoring"  class="mdl-navigation__link " ng-class="{'active' : Page().title == 'Monitoring'}" >
						<span class="material-icons-outlined ">visibility</span>Monitoring
					</a>

					<details ng-if="Me().isAdmin || Me().isAccounting || Me().isPurchasing">
						<summary ng-class="{'active' : Report_Is_Active()}">
							<span class="material-icons-outlined">feed</span>
							<span class="label">Report</span>
							<span class="material-icons-outlined toggle">expand_more</span>
						</summary>
						<div>
							<a href='#!/sales-inventory' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Sales Inventory'}" >Sales Inventory</a>
							<a href='#!/sales-register' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Sales Register'}" >Sales Register</a>
							<a ng-if="!Me().isPurchasing" href='#!/sales-summary' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Sales Summary'}" >Sales Summary</a>
							<a ng-if="!Me().isPurchasing" href='#!/sales-ar-aging' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'AR Aging'}" >AR Aging</a>
    
							<!-- <a href='#!/dar' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Daily Activity Report'}" > DAR </a> -->
						</div>
					</details>

					<details>
						<summary ng-class="{'active' : Settings_Is_Active()}">
							<span class="material-icons-outlined">settings</span>
							<span class="label">Settings</span>
							<span class="material-icons-outlined toggle">expand_more</span>
						</summary>
						<div>
							<a ng-if="Me().isAdmin" href='#!/users' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Users'}" > Users </a>
							<a ng-if="Me().isAdmin || Me().isAccounting || Me().isSales || Me().isSalesManager || Me().isPurchasing" href='#!/clients' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Clients'}">Clients</a>
							<a ng-if="Me().isAdmin || Me().isAccounting || Me().isPurchasing" href='#!/classification' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Classification'}" >Classification</a>
							<a ng-if="Me().isAdmin || Me().isAccounting || Me().isPurchasing" href='#!/items' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Items'}" >Items</a>
							<a ng-if="Me().isAdmin || Me().isAccounting || Me().isPurchasing" href='#!/units' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Units'}" >Units</a>
							<!-- <a ng-if="Me().isAdmin || Me().isAccounting" href='#!/bank' class="mdl-navigation__link" ng-class="{'active' : FPage().title == 'Bank'}"> Bank</a> -->
                            <a ng-if="Me().isAdmin || Me().isAccounting || Me().isPurchasing" href='#!/supplier' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Units'}" >Supplier</a>
						</div>
					</details>


                    <details ng-if="Me().isAdmin || Me().isAccounting || Me().isPurchasing || Me().isEngineer">
                        <summary ng-class="{'active' : Engineering_Is_Active()}">
                            <span class="material-icons-outlined">engineering</span>
                            <span class="label">Engineering</span>
                            <span class="material-icons-outlined toggle">expand_more</span>
                        </summary>
                    <div>
                        <a href='#!/service-report' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Service Report'}" >Service Report</a>
                        <a href='#!/equipment' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Equipment'}" >Equipment</a>
                        <a href='#!/equipment-classification' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Equipment Classification'}" >Equipment Classification</a>
                        <a href='#!/spareparts' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Spare Parts'}" >Spare Parts</a>
                        <a href='#!/spareparts-classification' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Spare parts Classification'}" >Spare Parts Classification</a>
                    </div>
                                    </details>

					<details ng-if="Me().isAdmin || Me().isSales || Me().isSalesManager">
						<summary ng-class="{'active' : Support_Is_Active()}">
							<span class="material-icons-outlined">support_agent</span>
							<span class="label">Support</span>
							<span class="material-icons-outlined toggle">expand_more</span>
						</summary>
						<div>
							<a href='#!/support-ticket' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Support Ticket'}" >Ticket</a>
							<a href='#!/support-task' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Support Task'}">Task</a>
							<a href='#!/support-calendar' class="mdl-navigation__link" ng-class="{'active' : Page().title == 'Support Calendar'}" >Calender</a>
						</div>
					</details>

					
					<a href="<?php echo base_url('logout') ?>" class="mdl-navigation__link "><span class="material-icons-outlined">logout</span>Logout</a>     

				</nav>
			</div>

			<!-- ng-view for Single Page Application -->
			<main id="mdlContent" onscroll="Mdl_Content_Scroll()" class="mdl-layout__content scroll" ng-view ></main>

		</div>

	</body>

</html>
