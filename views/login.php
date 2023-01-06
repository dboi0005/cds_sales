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
        
        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/angularjsmaterial/angular-material.min.css'); ?>">
 
        <script src="<?php echo base_url('assets/jquery-2.0.0.min.js'); ?>"></script>
        <script src="<?php echo base_url('assets/mdl/material.min.js'); ?>"></script>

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


        <!-- PWA -->
        <link rel="manifest" href="<?php echo base_url('manifest.json'); ?>">
        <script src="<?php echo base_url('pwa.js').$v; ?>"></script>  
        <!-- <script src="<?php echo base_url('serviceworker.js').$v; ?>"></script> -->

        <!-- Angularjs Material CSS Framework -->
        <script src="<?php echo base_url('assets/angularjsmaterial/angular-material.min.js'); ?>"></script>

        <!-- Your angularjs script and routes -->
        <script>
            var app = angular.module('app', ['ngMaterial', 'ngMessages', 'ngSanitize', 'ngRoute']); 
        </script>
       
        <script src="<?php echo base_url('views/js/global.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/password.show.hide.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/login.page.controller.js').$v; ?>"></script>
        <script src="<?php echo base_url('views/js/ui.design.js'); ?>"></script>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
        <script type="text/javascript" src="https://www.google.com/recaptcha/api.js?hl=en"></script>

        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

        <!-- material icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/login.css'); ?>">

    </head>
    <body>
        <div class="container" name="fform" ng-submit="Submit_Form_Login()">    
           <div class="row on-up-px">
                <div class="col-md-6" id="title-content">
                    <div>
                        <img src="sms_files/favicon.png">
                        <h1 id="system-title">Sales Management System</h1>
                        <p>You can manage your sales
                        <span class="words words-1">
                            <span>order</span>
                            <span>stock out</span>
                            <span>invoice</span>
                            <span>receipt</span>
                            <span>collections</span>
                            <span>reports</span>
                        </span> 
                        </p>
                    </div>
                </div>
                <div class="col-md-6 form-login">
                    <section ng-controller="FormLoginController" ng-init="Init();" >
                        <form name="fform" ng-submit="Submit_Form_Login()" autocomplete="off">
                             
                            <p class="log-in">SMS</p>

                            <input autocomplete="off" type="text" ng-model="FORM.USERNAME" placeholder="Username" ng-disabled="FORM.isSubmit" required>
                            <div style="margin-top: -10px;">
                                <input autocomplete="off" type="password" name="lg-password" id="lg-password" ng-model="FORM.PASSWORD" placeholder="Password" ng-disabled="FORM.isSubmit" required>
                                <span toggle="#lg-password" class="field-icon toggle-password">
                                    <span class="material-icons">visibility</span>
                                </span>
                            </div>

                            <button class="btn-login" ng-disabled="FORM.isSubmit || fform.$invalid" type="submit">LOG IN</button>
                            <a class="pointer forgot-link" data-toggle="modal" data-target="#myModal">Forgot password?</a>
                        </form>
                    </section>
                </div>     

            </div> 

            <div class="on-down-px">
                <div class="col-md-6 form-login">

                    <section ng-controller="FormLoginController" ng-init="Init();">
                        <div>
                            <form name="fform" ng-submit="Submit_Form_Login()" autocomplete="new-password">

                                <img id="mobile-logo" src="sms_files/favicon.png">
                                 
                                <p class="log-in">SMS</p>

                                <input type="text" ng-model="FORM.USERNAME" placeholder="Username" ng-disabled="FORM.isSubmit" required>
                                <div>
                                    <input type="password" name="xs-password" id="xs-password" ng-model="FORM.PASSWORD" placeholder="Password" ng-disabled="FORM.isSubmit" required>
                                    <span for="#xs-password" class="field-icon toggle-password">
                                        <span class="material-icons">visibility</span>
                                    </span>
                                </div>
                            
                                <button class="btn-login" ng-disabled="FORM.isSubmit || fform.$invalid" type="submit">LOG IN</button>
                                <a class="pointer forgot-link" data-toggle="modal" data-target="#myModal">Forgot password?</a>
                            </form>
                        </div>
                    </section>

                </div> 
            </div>

            <!-- Recovery Your Password -->
            <div ng-controller="FormLoginController" ng-init="Init();" class="modal fade" id="myModal" role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content">
                        <div class="modal-header">
                            <div>
                                <h4 class="modal-title">Recover Your Password</h4>
                                <i class='fa fa-close pointer' data-dismiss="modal"></i>
                            </div> 
                        </div>
                        <div class="modal-body">
                            <p class="recovery-text">Enter your recovery details</p>
                            <input ng-model="FORM.RECOVERUSERNAME" type="text" name="username" placeholder="Username" ng-value="FORM.USERNAME" style="margin-bottom:10px;" required> 

                            <input ng-model="FORM.RECOVERNUMBER" type="number" name="phonenumber" placeholder="Phone number" style="margin-bottom:10px;" required>

                            <div class="g-recaptcha" id="recaptcha" data-sitekey="6LcQt6EgAAAAAJcBCsVQdaNlZOD6YZIFYVony9lu" data-callback="correctCaptcha"></div>
                            <span class="msg-recaptcha" style="font-size: 12px; color: red;"></span>
                            
                        </div>
                        <div class="modal-footer">
                          <button class="forgot btn btn-default" ng-disabled="FORM.RECOVERUSERNAME == null || FORM.RECOVERNUMBER == null" id="btn-validate" ng-click="Submit_Forgot_Password()" style="opacity: unset;">SUBMIT</button>
                        </div>
                    </div>
                  
                </div>
            </div>

        </div>
    </body>

</html>