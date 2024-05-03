<?php $v = '?'.date('YmdHis',time()); ?>

<!DOCTYPE html> 
<html ng-app="app"> 
    <head>
        
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
        <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
        <meta http-equiv="pragma" content="no-cache"/>

        <title>Sales Management System</title>
        <link rel="shortcut icon" href="<?php echo base_url('assets/images/favicon.ico'); ?>" type="image/x-icon">
        <link rel="icon" href="<?php echo base_url('assets/images/favicon.ico'); ?>"" type="image/x-icon">
        
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@300;400;500&display=swap" rel="stylesheet">
        
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">


        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/mdl/material.min.css'); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/angularjsmaterial/angular-material.min.css'); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/angularjsmaterial/material_icons/mi_style.css'); ?>">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/style.css'); ?>">
 
        <script src="<?php echo base_url('assets/jquery-3.6.3.min.js'); ?>"></script>      
        <script src="<?php echo base_url('assets/mdl/material.min.js'); ?>"></script>

        <!-- PWA -->
        <link rel="manifest" href="<?php echo base_url('manifest.json'); ?>">
        <script src="<?php echo base_url('pwa.js').$v; ?>"></script>  
        <!-- <script src="<?php echo base_url('serviceworker.js').$v; ?>"></script> -->

        <!-- MAIN URL -->
        <script>
            var GLOBAL_BASEURL = '<?php echo base_url();?>';
            var GLOBAL_FIREBASE_TOKEN  = '';
            var GLOBAL_USER_CATEGORIES = null;
        </script> 
        
        <!-- Angularjs --> 
        <script src="<?php echo base_url('assets/angularjs/angular.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/angularjs/angular-animate.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/angularjs/angular-aria.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/angularjs/angular-messages.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/angularjs/angular-sanitize.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/angularjs/angular-route.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/angularjsmaterial/angular-material.min.js'); ?>"></script>

        <!-- Your angularjs script and routes -->
        <script>
            var app = angular.module('app', ['ngMaterial', 'ngMessages', 'ngSanitize', 'ngRoute']); 
        </script>
       
        <script src="<?php echo base_url('views/js/global.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/login.page.controller.js').$v; ?>"></script>
       

    </head>
    <body ng-controller="FormLoginController" ng-init="Init();">

        <section class="login">
            <div class="pnl-left">
                <div class="logo-wrapper">
                    <img ng-src="{{logoUrl}}" alt="Cerebro Diagnostic System">
                </div>
                <div class="bg-wrapper"></div>
            </div>
            <div class="pnl-right">

                <form name="fform" ng-submit="Submit_Form_Login()" autocomplete="off">
                    <div class="form">
                        <h3><span>S</span>ales <span>M</span>anagement <span>S</span>ystem</h3>
                        <input  ng-model="FORM.USERNAME" type="text" placeholder="Username" ng-disabled="FORM.isSubmit" required>
                        <input  ng-model="FORM.PASSWORD" type="password" placeholder="Password" ng-disabled="FORM.isSubmit" required>
                        <md-button ng-disabled="FORM.isSubmit" type="submit"  class="md-primary md-raised mx-0 mb-3">LOG IN</md-button>

                        <!-- <md-button class="mt-3" disabled>Forgot Password?</md-button> -->
                    </div>
                </form>
            </div>
            <div class="pnl-other">
                <div class="bg-wrapper"></div>
            </div>
        </section>

        
    </body>
</html>
