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

    <section class="login1">
    <form name="fform" ng-submit="Submit_Form()">        
        <div class="container-md md-padding">
            
            <md-card>
                <md-card-title>
                    <md-card-title-text>
                        <span class="md-title">Marketing Assessment Form</span>
                    </md-card-title-text>
                </md-card-title>
                <md-card-content>

                    <div layout="column" layout-gt-xs="row" layout-align-gt-xs="space-between start">
                        <div flex="100" flex-gt-xs="60">
                            <md-input-container class="md-block">
                                <label>Hospital</label>
                                <textarea ng-model="FORM.REMARKS" ng-disabled="Is_Read_Only()" rows="1"></textarea>
                            </md-input-container>
                        </div>
                        <div flex="100" flex-gt-xs="30">
                            <md-input-container class="md-block">
                                <label>No.</label>
                                <textarea ng-model="FORM.REMARKS" ng-disabled="Is_Read_Only()" rows="1"></textarea>
                            </md-input-container>
                        </div>
                    </div>

                    <div layout="column" layout-gt-xs="row" layout-align-gt-xs="space-between start">
                        <div flex="100" flex-gt-xs="60">
                            <md-input-container class="md-block">
                                <label>Address</label>
                                <textarea ng-model="FORM.REMARKS" ng-disabled="Is_Read_Only()" rows="1"></textarea>
                            </md-input-container>
                        </div>
                        <div flex="100" flex-gt-xs="30">
                            <md-input-container>
                                <label for="">DATE</label>
                                <input ng-model="FORM.STOCKDATE" name="STOCKDATE" type="date" required />
                                <div ng-messages="fform.STOCKDATE.$error" role="alert" md-auto-hide="false">
                                    <div ng-message="required">This is required.</div>
                                </div>
                            </md-input-container>  
                        </div>
                    </div>

                    <div layout="column" layout-gt-xs="row" layout-align-gt-xs="space-between start">
                        <div flex="100" flex-gt-xs="60">

                            <md-input-container class="md-block">
                                <label for="">Sales Representative</label>
                                <md-select ng-model="FORM.SALESREPID" name="SALESREPID" ng-change="Change_SalesRep();"  ng-blur="search_SALESREP='';" ng-disabled="Is_Read_Only()" required>
                                    <md-select-header>
                                        <input ng-model="search_SALESREP" type="search"  ng-keydown="$event.stopPropagation()"  placeholder="Search" class="md-text"  aria-label="Sales Representative"> 
                                      </md-select-header>
                                    <md-option ng-repeat="(key, A) in UsersServices_List() | filter: search_SALESREP" ng-value="A.ID">{{A.NAME}}</md-option>
                                </md-select>
                                <div ng-messages="fform.SALESREPID.$error" role="alert" md-auto-hide="false">
                                    <div ng-message="required">This is required.</div>
                                </div>
                            </md-input-container>
                        </div>
                    </div>
                    
                </md-card-content>

                <md-tabs  md-dynamic-height md-border-bottom class="md-primary md-no-ink-bar-color">
                    <md-tab label="DETAILS">
                        <md-content >
                            <div class="table-responsive scroll">
                                <table class="mdl-data-table inputs">
                                    <thead>
                                        <tr>
                                            <th>Client</th>
                                            <th>SO/PO No</th>
                                            <th>Items</th>
                                            <th>Unit</th>
                                            <th>Req Qty</th>
                                            <th>Qty</th>
                                            <th>Expiry Date</th>
                                            <th class="actions">
                                                <md-button ng-click="Add_Detail()" ng-disabled="Is_Read_Only()" class="md-icon-button md-primary">
                                                    <md-icon class="material-icons">add_circle</md-icon>
                                                </md-button>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="(key,A) in FORM.DETAILS">                                          
                                            <td>{{A.CUSTOMERNAME}}</td>
                                            <td>{{A.SOID}}/{{A.PONO}}</td>
                                            <td>{{A.ITEM_NAME}}</td>
                                            <td>{{A.CODE}}</td>
                                            <td>
                                                <div class="p-2 text-center"> {{A.OUT_QUANTITY}}/{{A.REQ_QUANTITY|number:0}}</div>
                                            </td>
                                            <td style="max-width: 100px;">
                                                <md-input-container>
                                                    <input ng-model="A.QUANTITY" type="number" ng-disabled="Is_Read_Only() || A.CANCELLED"  aria-label="price" min="1" ng-max="{{A.REQ_QUANTITY - A.OUT_QUANTITY}}"  required>
                                                </md-input-container>
                                            </td>                                            
                                            <td>
                                                <md-input-container>
                                                    <input ng-model="A.EXPIRYDATE" type="date" ng-disabled="Is_Read_Only() || A.CANCELLED"  aria-label="Expiray Date" >
                                                </md-input-container>
                                            </td>                                            
                                            <td ng-if="!Is_Read_Only()" class="actions">
                                                <md-button ng-click="Cancel_Item(key, A)" ng-disabled="Is_Read_Only()" class="md-icon-button md-warn md-hue-1">
                                                    <md-icon ng-hide="A.CANCELLED" class="material-icons">delete</md-icon>
                                                    <md-icon ng-show="A.CANCELLED" class="material-icons">replay</md-icon>
                                                </md-button>
                                            </td>
                                        </tr>

                                        <tr ng-if="FORM.DETAILS.length == 0">
                                            <td colspan="20" class="text-center"> No Data</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </md-content>
                    </md-tab>
                </md-tabs>

                <md-card-content>
                    <div layout="column" layout-gt-xs="row" layout-align-gt-xs="space-between start" class="mb-3">
                        <div flex="100" flex-gt-xs="40">

                            <md-input-container class="md-block mb-3">
                                <label>Remarks</label>
                                <textarea ng-model="FORM.REMARKS" ng-disabled="Is_Read_Only()" md-maxlength="1000" rows="1"></textarea>
                            </md-input-container>
                        </div>
                    </div>

                    <div layout="column" layout-gt-xs="row" layout-align-gt-xs="end center">
                        <md-button  ng-disabled="FORM.isSubmit || fform.$invalid || FORM.readOnly" type="submit" class="md-primary md-raised" layout="row" layout-align="center center">
                            <span ng-hide="FORM.isSubmit">Save</span>
                            <md-progress-circular ng-show="FORM.isSubmit" md-mode="indeterminate" md-diameter="20" class="mx-auto"></md-progress-circular>
                        </md-button>
                        <md-button href="#!/stockout" type="button" ng-disabled="FORM.isSubmit">Cancel</md-button>
                    </div>
                </md-card-content>
            </md-card>

        </div>
    </form>
</section>


        
    </body>
</html>
