<?php $v = '?'.date('YmdHis',time()); ?>

<!DOCTYPE html> 
<html ng-app="my-app"> 
    <head>
        
        <title>Sales Management System</title>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
        <meta http-equiv="pragma" content="no-cache"/>

        <link rel="icon" href="<?php echo base_url(); ?>sms_files/favicon.ico" type="image/gif"> 
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;1,300;1,400;1,500&display=swap" rel="stylesheet">
        
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Round" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Sharp" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Two+Tone" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css" rel="stylesheet">

        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/mdl/material.min.css'); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/angularjsmaterial/angular-material.min.css'); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/angularjsmaterial/material_icons/mi_style.css'); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/dropzone/min/dropzone.min.css'); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/style.css'); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/dashboard.css'); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/reports.css'); ?>">

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

        <script src="<?php echo base_url('assets/dropzone/filereader.js'); ?>"></script>
        <script src="<?php echo base_url('assets/dropzone/min/dropzone.min.js'); ?>"></script>

        <script src="<?php echo base_url('assets/mdl/material.min.js'); ?>"></script> 
        
        <script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/signature_pad/1.3.4/signature_pad.js" integrity="sha512-j36pYCzm3upwGd6JGq6xpdthtxcUtSf5yQJSsgnqjAsXtFT84WH8NQy9vqkv4qTV9hK782TwuHUTSwo2hRF+/A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
          <!-- Firebase -->
        <script src="https://www.gstatic.com/firebasejs/7.14.6/firebase-app.js"></script>
        <script src="https://www.gstatic.com/firebasejs/7.14.6/firebase-messaging.js"></script>
        <script src="<?php echo base_url('views/js/firebase.js').$v; ?>"></script>
        <!-- firebase-messaging-sw.js file located at https://sales.cerebrodiagnostics.com/firebase-messaging-sw.js and not call to another file -->
        <!-- Chartjs -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@3.0.0-beta/dist/chart.min.js"></script>


        <!-- MAIN URL -->
        <script>
            var GLOBAL_BASEURL         = '<?php echo base_url(); ?>';
            var GLOBAL_USER_ID         = '<?php echo $this->session->ID;?>';
            var GLOBAL_NAME            = '<?php echo $this->session->NAME;?>';
            var GLOBAL_USER_NAME       = '<?php echo $this->session->USER_NAME;?>'; 
            var GLOBAL_USER_CATEGORIES = '<?php echo $this->session->USER_CATEGORIES;?>';
            var GLOBAL_Is_Sales        = '<?php echo $this->session->isSales;?>'; 
            var GLOBAL_Is_Accounting   = '<?php echo $this->session->isAccounting;?>'; 
            var GLOBAL_Is_Admin        = '<?php echo $this->session->isAdmin;?>'; 
            var GLOBAL_Is_Engineer     = '<?php echo $this->session->isEngineer;?>'; 

            var GLOBAL_FIREBASE_TOKEN  = ''; 
        </script> 

        <!-- Angularjs --> 
        <script src="<?php echo base_url('assets/angularjs/angular.min.js'); ?>"></script> 
        <script src="<?php echo base_url('assets/angularjs/angular-animate.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/angularjs/angular-aria.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/angularjs/angular-messages.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/angularjs/angular-sanitize.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/angularjs/angular-route.min.js'); ?>"></script>

        
        <!-- Angularjs Material CSS Framework -->
        <script src="<?php echo base_url('assets/angularjsmaterial/angular-material.min.js'); ?>"></script>
        <!-- dropzone -->
        <script src="<?php echo base_url('assets/dropzone/angularjs/ng-dropzone.min.js'); ?>"></script>

        <!-- Your angularjs script and routes -->
        <script src="<?php echo base_url('views/js/app.main.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/global.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/file.services.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/masterlist.services.js').$v; ?>"></script>
        
        <script src="<?php echo base_url('views/js/login.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/dashboard.page.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/machines.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/machines.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/items.services.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/items.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/items.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/customers.services.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/customers.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/customers.form.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/assessment.dialog.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/prices.services.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/prices.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/prices.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/orders.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/orders.form.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/status.dialog.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/order.acknowledge.dialog.controller.js').$v; ?>"></script>   

        <script src="<?php echo base_url('views/js/stock.out.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/stock.out.form.controller.js').$v; ?>"></script> 

        <script src="<?php echo base_url('views/js/invoicing.services.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/invoicing.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/invoicing.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/direct.invoicing.form.controller.js').$v; ?>"></script> 

        <script src="<?php echo base_url('views/js/billing.page.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/receipt.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/receipt.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/payment.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/payment.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/deposit.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/deposit.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/maintenance.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/maintenance.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/activity.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/activity.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/inventory.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/summary.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/sales.summary.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/activity.report.page.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/account.page.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/usercategories.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/usercategories.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/users.services.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/users.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/users.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/unit.services.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/unit.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/unit.form.controller.js').$v; ?>"></script>

        <script src="<?php echo base_url('views/js/bank.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/bank.form.controller.js').$v; ?>"></script>

        <!-- menu dropdown -->
        <script src="<?php echo base_url('views/js/ui.design.js'); ?>"></script>

        <!-- for print -->  
        <link rel="stylesheet" href="https://cdn.rawgit.com/gilf/ngPrint/master/ngPrint.min.css"/>
        <script src="https://rawgit.com/gilf/ngPrint/master/ngPrint.min.js"></script>

        <script>
            function openNav() {
              document.getElementById("myNav").style.display = "block";
            }

            function closeNav() {
              document.getElementById("myNav").style.display = "none";
            }
        </script>

    </head>

    <body class="main" ng-controller="NavigationController" ng-init="Init();">

        <div class="mdl-layout mdl-js-layout mdl-layout--fixed-drawer mdl-layout--fixed-header">

            <header class="mdl-layout__header">
                <div class="mdl-layout__header-row">
                    <div class="mdl-layout-spacer">
                        <span class="material-icons-outlined hide-tab-mobile">double_arrow</span> 
                        <div class="hide-tab-mobile page-title">{{PageTitle()}}</div>
                        <span class="logo-tab-mobile">{{PageTitle()}}</span> 
                    </div>
                    <div class="mdl-textfield mdl-js-textfield mdl-textfield--expandable mdl-textfield--floating-label mdl-textfield--align-right">
                        <a class="set-my-acct" ng-click="My_Account()" href="#!/account/<?php echo $this->session->ID;?>">
                            <div class="my-acct-content"> 
                                <span class="material-icons-outlined">contact_page</span>
                                <span class="hide-tab-mobile account-name">
                                    <?php echo $this->session->NAME;?>
                                </span> 
                            </div>
                        </a>
                    </div>
                </div>
            </header>

            <div class="mdl-layout__drawer">

                <div class="logo-sidebar">
                    <img class="logo" src="sms_files/main-logo.svg">
                    <h3 class="logo-text">SMS</h3>             
                </div>
 
                <nav class="mdl-navigation">    
                    <a href="#!/" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_DASHBOARD}" ng-model="FORM.H_DASHBOARD" ng-click="Dashboard()">
                        <span class="material-icons-outlined set-icon">dashboard</span>Dashboard 
                    </a>               
                    <a href="#!/price" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_PRICE}" ng-model="FORM.H_PRICE" ng-click="Price()">
                        <span class="material-icons-outlined set-icon">credit_score</span>Prices
                    </a>
                    <a href="#!/orders" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_ORDERS}" ng-model="FORM.H_ORDERS" ng-click="Orders()">
                        <span class="material-icons-outlined set-icon">assignment</span>Sales Order
                    </a>
                    <a href="#!/stockout" ng-if="CATEGORYVALUE ==1" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_STOCKOUT}" ng-model="FORM.H_STOCKOUT" ng-click="Stockout()">
                        <span class="material-icons-outlined set-icon">inventory_2</span>Stock Out
                    </a>
                    <a href="#!/invoicing" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_INVOICING}" ng-model="FORM.H_INVOICING" ng-click="Invoicing()">
                        <span class="material-icons-outlined set-icon">production_quantity_limits</span>Invoicing
                    </a>
                    <a href="#!/billing" ng-if="CATEGORYVALUE ==1" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_BILLING}" ng-model="FORM.H_BILLING" ng-click="Billing()">
                        <span class="material-icons-outlined set-icon">receipt_long</span>Billing 
                    </a>
                    <a href="#!/receipt" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_RECEIPT}" ng-model="FORM.H_RECEIPT" ng-click="Receipt()">
                        <span class="material-icons-outlined set-icon">receipt</span>Official Receipt
                    </a>
                    <a href="#!/payment" ng-if="CATEGORYVALUE ==1" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_PAYMENT}" ng-model="FORM.H_PAYMENT" ng-click="Payment()">
                        <span class="material-icons-outlined set-icon">payment</span>Payment
                    </a>
                    <a href="#!/deposit" ng-if="CATEGORYVALUE ==1" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_DEPOSIT}" ng-model="FORM.H_DEPOSIT" ng-click="Deposit()">
                        <span class="material-icons-outlined set-icon">account_balance</span>Deposit
                    </a>
                    <a href="#!/maintenance" ng-if="CATEGORYVALUE ==1" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_MAINTENANCE}" ng-model="FORM.H_MAINTENANCE" ng-click="Maintenance()">
                        <span class="material-icons-outlined set-icon">handyman</span>Maintenance
                    </a>
                    <a href="#!/activity" class="mdl-navigation__link menu-press" ng-class="{'active' : FORM.H_ACTIVITY}" ng-model="FORM.H_ACTIVITY" ng-click="Activity()">
                        <span class="material-icons-outlined set-icon">fact_check</span>DAR
                    </a>
                    <div class='reports menu-press with-dropdown' ng-if="CATEGORYVALUE ==1">
                        <ul>    
                            <li class='sub-menu-dropdown'>
                                <a>
                                    <span class="material-icons-outlined option-icon" style="margin-right: 10px;">feed</span>
                                    <span class="option">Reports</span>
                                    <div class='fa fa-caret-down right' style="margin-top: 5px;"></div>
                                </a>
                                <ul>
                                    <li>
                                        <a href='#!/inventory' class="menu-press" ng-class="{'active' : FORM.H_INVENTORY}" ng-model="FORM.H_INVENTORY" ng-click="Inventory()">
                                            <span class="material-icons-outlined set-icon">inventory</span>Sales Inventory
                                        </a>
                                    </li>
                                </ul>
                                <ul>
                                    <li>
                                        <a href='#!/summary' class="menu-press" ng-class="{'active' : FORM.H_SUMMARY}" ng-model="FORM.H_SUMMARY" ng-click="Summary()">
                                            <span class="material-icons-outlined set-icon">summarize</span>Sales Register
                                        </a>
                                    </li>
                                </ul>
                                <ul>
                                    <li>
                                        <a href='#!/sales-summary' class="menu-press" ng-class="{'active' : FORM.H_SALESSUMMARY}" ng-model="FORM.H_SALESSUMMARY" ng-click="Salessummary()">
                                            <span class="material-icons-outlined set-icon">event_note</span>Sales Summary
                                        </a>
                                    </li>
                                </ul>
                                <ul>
                                    <li>
                                        <a href='#!/activity-report' class="menu-press" ng-class="{'active' : FORM.H_ACTIVITYREPORT}" ng-model="FORM.H_ACTIVITYREPORT" ng-click="Activityreport()">
                                            <span class="material-icons-outlined set-icon">ballot</span>Daily Activity
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>

                    <div class='settings menu-press with-dropdown'>
                        <ul>    
                            <li class='sub-menu-dropdown'>
                                <a>
                                    <span class="material-icons-outlined option-icon set-icon">settings</span>
                                    <span class="option">Settings</span>
                                    <div class='fa fa-caret-down right' style="margin-top: 5px;"></div>
                                </a>
                                <ul ng-if="CATEGORYVALUE == 1">
                                    <li>
                                        <a href='#!/usercategories' class="menu-press" ng-class="{'active' : FORM.H_USERCATEGORIES}" ng-model="FORM.H_USERCATEGORIES" ng-click="Usercategories()">
                                            <span class="material-icons-outlined set-icon">grid_view</span>User Level
                                        </a>
                                    </li>
                                </ul>
                                <ul ng-if="CATEGORYVALUE == 1">
                                    <li>
                                        <a href='#!/users' class="menu-press" ng-class="{'active' : FORM.H_USERS}" ng-model="FORM.H_USERS" ng-click="Users()">
                                            <span class="material-icons-outlined set-icon">list_alt</span>Users
                                        </a>
                                    </li>
                                </ul>
                                <ul ng-if="CATEGORYVALUE == 1">
                                    <li>
                                        <a href='#!/machine' class="menu-press" ng-class="{'active' : FORM.H_MACHINE}" ng-model="FORM.H_MACHINE" ng-click="Machine()">
                                            <span class="material-icons-outlined set-icon">category</span>Classification 
                                        </a>
                                    </li>
                                </ul>
                                <ul ng-if="CATEGORYVALUE == 1">
                                    <li>
                                        <a href='#!/items' class="menu-press" ng-class="{'active' : FORM.H_ITEMS}" ng-model="FORM.H_ITEMS" ng-click="Items()">
                                            <span class="material-icons-outlined set-icon">toc</span>Items
                                        </a>
                                    </li>
                                </ul>
                                <ul>
                                    <li>
                                        <a href='#!/customers' class="menu-press" ng-class="{'active' : FORM.H_CUSTOMERS}" ng-model="FORM.H_CUSTOMERS" ng-click="Customers()">
                                            <span class="material-icons-outlined set-icon">people_alt</span>Customer
                                        </a>
                                    </li>
                                </ul>
                                <ul ng-if="CATEGORYVALUE == 1">
                                    <li>
                                        <a href='#!/unit' class="menu-press" ng-class="{'active' : FORM.H_UNIT}" ng-model="FORM.H_UNIT" ng-click="Unit()">
                                            <span class="material-icons-outlined set-icon">layers</span>Unit
                                        </a>
                                    </li>
                                </ul>
                                <ul ng-if="CATEGORYVALUE == 1">
                                    <li>
                                        <a href='#!/bank' class="menu-press" ng-class="{'active' : FORM.H_BANK}" ng-model="FORM.H_BANK" ng-click="Bank()">
                                            <span class="material-icons-outlined set-icon">business</span>Bank 
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>

                    <a href="<?php echo base_url('logout')?>" class="mdl-navigation__link menu-press"><span class="material-icons-outlined" style="margin-right: 10px;">logout</span>Logout</a>     

                </nav>
            </div>

            <!-- ng-view for Single Page Application -->
            <main class="mdl-layout__content menu-press" ng-view ></main>

        </div>

    </body>

</html>