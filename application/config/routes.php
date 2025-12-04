<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'main';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


// future Controller: Inventory


$route['monitoring/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'monitoring/index/$1/$2/$3/$4/$5';
$route['monitoring/(.*)/(.*)/(.*)/(.*)'] = 'monitoring/index/$1/$2/$3/$4';
$route['monitoring/(.*)/(.*)/(.*)'] = 'monitoring/index/$1/$2/$3';
$route['monitoring/(.*)/(.*)'] = 'monitoring/index/$1/$2';
$route['monitoring/(.*)'] = 'monitoring/index/$1';
$route['monitoring'] = 'monitoring/index';

$route['api/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'api/index/$1/$2/$3/$4/$5';
$route['api/(.*)/(.*)/(.*)/(.*)'] = 'api/index/$1/$2/$3/$4';
$route['api/(.*)/(.*)/(.*)'] = 'api/index/$1/$2/$3';
$route['api/(.*)/(.*)'] = 'api/index/$1/$2';
$route['api/(.*)'] = 'api/index/$1';
$route['api'] = 'api/index';


$route['support/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'support/index/$1/$2/$3/$4/$5';
$route['support/(.*)/(.*)/(.*)/(.*)'] = 'support/index/$1/$2/$3/$4';
$route['support/(.*)/(.*)/(.*)'] = 'support/index/$1/$2/$3';
$route['support/(.*)/(.*)'] = 'support/index/$1/$2';
$route['support/(.*)'] = 'support/index/$1';
$route['support'] = 'support/index';


$route['inventory/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'inventory/index/$1/$2/$3/$4/$5';
$route['inventory/(.*)/(.*)/(.*)/(.*)'] = 'inventory/index/$1/$2/$3/$4';
$route['inventory/(.*)/(.*)/(.*)'] = 'inventory/index/$1/$2/$3';
$route['inventory/(.*)/(.*)'] = 'inventory/index/$1/$2';
$route['inventory/(.*)'] = 'inventory/index/$1';
$route['inventory'] = 'inventory/index';

$route['orders/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'orders/index/$1/$2/$3/$4/$5';
$route['orders/(.*)/(.*)/(.*)/(.*)'] = 'orders/index/$1/$2/$3/$4';
$route['orders/(.*)/(.*)/(.*)'] = 'orders/index/$1/$2/$3';
$route['orders/(.*)/(.*)'] = 'orders/index/$1/$2';
$route['orders/(.*)'] = 'orders/index/$1';
$route['orders'] = 'orders/index';



$route['servicereport/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'servicereport/index/$1/$2/$3/$4/$5';
$route['servicereport/(.*)/(.*)/(.*)/(.*)'] = 'servicereport/index/$1/$2/$3/$4';
$route['servicereport/(.*)/(.*)/(.*)'] = 'servicereport/index/$1/$2/$3';
$route['servicereport/(.*)/(.*)'] = 'servicereport/index/$1/$2';
$route['servicereport/(.*)'] = 'servicereport/index/$1';
$route['servicereport'] = 'servicereport/index';



$route['equipment/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'equipment/index/$1/$2/$3/$4/$5';
$route['equipment/(.*)/(.*)/(.*)/(.*)'] = 'equipment/index/$1/$2/$3/$4';
$route['equipment/(.*)/(.*)/(.*)'] = 'equipment/index/$1/$2/$3';
$route['equipment/(.*)/(.*)'] = 'equipment/index/$1/$2';
$route['equipment/(.*)'] = 'equipment/index/$1';
$route['equipment'] = 'equipment/index';


$route['equipment-classification/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'equipmentclassification/index/$1/$2/$3/$4/$5';
$route['equipment-classification/(.*)/(.*)/(.*)/(.*)'] = 'equipmentclassification/index/$1/$2/$3/$4';
$route['equipment-classification/(.*)/(.*)/(.*)'] = 'equipmentclassification/index/$1/$2/$3';
$route['equipment-classification/(.*)/(.*)'] = 'equipmentclassification/index/$1/$2';
$route['equipment-classification/(.*)'] = 'equipmentclassification/index/$1';
$route['equipment-classification'] = 'equipmentclassification/index';




$route['spareparts/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'spareparts/index/$1/$2/$3/$4/$5';
$route['spareparts/(.*)/(.*)/(.*)/(.*)'] = 'spareparts/index/$1/$2/$3/$4';
$route['spareparts/(.*)/(.*)/(.*)'] = 'spareparts/index/$1/$2/$3';
$route['spareparts/(.*)/(.*)'] = 'spareparts/index/$1/$2';
$route['spareparts/(.*)'] = 'spareparts/index/$1';
$route['spareparts'] = 'spareparts/index';


$route['spareparts-classification/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'sparepartsclassification/index/$1/$2/$3/$4/$5';
$route['spareparts-classification/(.*)/(.*)/(.*)/(.*)'] = 'sparepartsclassification/index/$1/$2/$3/$4';
$route['spareparts-classification/(.*)/(.*)/(.*)'] = 'sparepartsclassification/index/$1/$2/$3';
$route['spareparts-classification/(.*)/(.*)'] = 'sparepartsclassification/index/$1/$2';
$route['spareparts-classification/(.*)'] = 'sparepartsclassification/index/$1';
$route['spareparts-classification'] = 'sparepartsclassification/index';



$route['supplier/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'supplier/index/$1/$2/$3/$4/$5';
$route['supplier/(.*)/(.*)/(.*)/(.*)'] = 'supplier/index/$1/$2/$3/$4';
$route['supplier/(.*)/(.*)/(.*)'] = 'supplier/index/$1/$2/$3';
$route['supplier/(.*)/(.*)'] = 'supplier/index/$1/$2';
$route['supplier/(.*)'] = 'supplier/index/$1';
$route['supplier'] = 'supplier/index';




// future Controller: Sales
// future Controller: Receivable
// future Controller: Report
// future Controller: Settings

$route['dashboard/(.*)/(.*)/(.*)'] = 'dashboard/index/$1/$2/$3';
$route['dashboard/(.*)/(.*)'] = 'dashboard/index/$1/$2';
$route['dashboard/(.*)'] = 'dashboard/index/$1';
$route['dashboard'] = 'dashboard/index';

$route['maf/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'maf/index/$1/$2/$3/$4/$5';
$route['maf/(.*)/(.*)/(.*)/(.*)'] = 'maf/index/$1/$2/$3/$4';
$route['maf/(.*)/(.*)/(.*)'] = 'maf/index/$1/$2/$3';
$route['maf/(.*)/(.*)'] = 'maf/index/$1/$2';
$route['maf/(.*)'] = 'maf/index/$1';
$route['maf'] = 'maf/index';

$route['machine/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'machine/index/$1/$2/$3/$4/$5';
$route['machine/(.*)/(.*)/(.*)/(.*)'] = 'machine/index/$1/$2/$3/$4';
$route['machine/(.*)/(.*)/(.*)'] = 'machine/index/$1/$2/$3';
$route['machine/(.*)/(.*)'] = 'machine/index/$1/$2';
$route['machine/(.*)'] = 'machine/index/$1';
$route['machine'] = 'machine/index';


$route['customers/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'customers/index/$1/$2/$3/$4/$5';
$route['customers/(.*)/(.*)/(.*)/(.*)'] = 'customers/index/$1/$2/$3/$4';
$route['customers/(.*)/(.*)/(.*)'] = 'customers/index/$1/$2/$3';
$route['customers/(.*)/(.*)'] = 'customers/index/$1/$2';
$route['customers/(.*)'] = 'customers/index/$1';
$route['customers'] = 'customers/index';

$route['price/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'price/index/$1/$2/$3/$4/$5';
$route['price/(.*)/(.*)/(.*)/(.*)'] = 'price/index/$1/$2/$3/$4';
$route['price/(.*)/(.*)/(.*)'] = 'price/index/$1/$2/$3';
$route['price/(.*)/(.*)'] = 'price/index/$1/$2';
$route['price/(.*)'] = 'price/index/$1';
$route['price'] = 'price/index';


$route['invoicing/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'invoicing/index/$1/$2/$3/$4/$5';
$route['invoicing/(.*)/(.*)/(.*)/(.*)'] = 'invoicing/index/$1/$2/$3/$4';
$route['invoicing/(.*)/(.*)/(.*)'] = 'invoicing/index/$1/$2/$3';
$route['invoicing/(.*)/(.*)'] = 'invoicing/index/$1/$2';
$route['invoicing/(.*)'] = 'invoicing/index/$1';
$route['invoicing'] = 'invoicing/index';


$route['billing/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'billing/index/$1/$2/$3/$4/$5';
$route['billing/(.*)/(.*)/(.*)/(.*)'] = 'billing/index/$1/$2/$3/$4';
$route['billing/(.*)/(.*)/(.*)'] = 'billing/index/$1/$2/$3';
$route['billing/(.*)/(.*)'] = 'billing/index/$1/$2';
$route['billing/(.*)'] = 'billing/index/$1';
$route['billing'] = 'billing/index';

$route['receipt/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'receipt/index/$1/$2/$3/$4/$5';
$route['receipt/(.*)/(.*)/(.*)/(.*)'] = 'receipt/index/$1/$2/$3/$4';
$route['receipt/(.*)/(.*)/(.*)'] = 'receipt/index/$1/$2/$3';
$route['receipt/(.*)/(.*)'] = 'receipt/index/$1/$2';
$route['receipt/(.*)'] = 'receipt/index/$1';
$route['receipt'] = 'receipt/index';

$route['payment/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'payment/index/$1/$2/$3/$4/$5';
$route['payment/(.*)/(.*)/(.*)/(.*)'] = 'payment/index/$1/$2/$3/$4';
$route['payment/(.*)/(.*)/(.*)'] = 'payment/index/$1/$2/$3';
$route['payment/(.*)/(.*)'] = 'payment/index/$1/$2';
$route['payment/(.*)'] = 'payment/index/$1';
$route['payment'] = 'payment/index';

$route['deposit/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'deposit/index/$1/$2/$3/$4/$5';
$route['deposit/(.*)/(.*)/(.*)/(.*)'] = 'deposit/index/$1/$2/$3/$4';
$route['deposit/(.*)/(.*)/(.*)'] = 'deposit/index/$1/$2/$3';
$route['deposit/(.*)/(.*)'] = 'deposit/index/$1/$2';
$route['deposit/(.*)'] = 'deposit/index/$1';
$route['deposit'] = 'deposit/index';

$route['maintenance/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'maintenance/index/$1/$2/$3/$4/$5';
$route['maintenance/(.*)/(.*)/(.*)/(.*)'] = 'maintenance/index/$1/$2/$3/$4';
$route['maintenance/(.*)/(.*)/(.*)'] = 'maintenance/index/$1/$2/$3';
$route['maintenance/(.*)/(.*)'] = 'maintenance/index/$1/$2';
$route['maintenance/(.*)'] = 'maintenance/index/$1';
$route['maintenance'] = 'maintenance/index';

$route['activity/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'activity/index/$1/$2/$3/$4/$5';
$route['activity/(.*)/(.*)/(.*)/(.*)'] = 'activity/index/$1/$2/$3/$4';
$route['activity/(.*)/(.*)/(.*)'] = 'activity/index/$1/$2/$3';
$route['activity/(.*)/(.*)'] = 'activity/index/$1/$2';
$route['activity/(.*)'] = 'activity/index/$1';
$route['activity'] = 'activity/index';


$route['summary/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'summary/index/$1/$2/$3/$4/$5';
$route['summary/(.*)/(.*)/(.*)/(.*)'] = 'summary/index/$1/$2/$3/$4';
$route['summary/(.*)/(.*)/(.*)'] = 'summary/index/$1/$2/$3';
$route['summary/(.*)/(.*)'] = 'summary/index/$1/$2';
$route['summary/(.*)'] = 'summary/index/$1';
$route['summary'] = 'summary/index';

$route['salessummary/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'salessummary/index/$1/$2/$3/$4/$5';
$route['salessummary/(.*)/(.*)/(.*)/(.*)'] = 'salessummary/index/$1/$2/$3/$4';
$route['salessummary/(.*)/(.*)/(.*)'] = 'salessummary/index/$1/$2/$3';
$route['salessummary/(.*)/(.*)'] = 'salessummary/index/$1/$2';
$route['salessummary/(.*)'] = 'salessummary/index/$1';
$route['salessummary'] = 'salessummary/index';

$route['sales/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'sales/index/$1/$2/$3/$4/$5';
$route['sales/(.*)/(.*)/(.*)/(.*)'] = 'sales/index/$1/$2/$3/$4';
$route['sales/(.*)/(.*)/(.*)'] = 'sales/index/$1/$2/$3';
$route['sales/(.*)/(.*)'] = 'sales/index/$1/$2';
$route['sales/(.*)'] = 'sales/index/$1';
$route['sales'] = 'sales/index';

$route['activityreport/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'activityreport/index/$1/$2/$3/$4/$5';
$route['activityreport/(.*)/(.*)/(.*)/(.*)'] = 'activityreport/index/$1/$2/$3/$4';
$route['activityreport/(.*)/(.*)/(.*)'] = 'activityreport/index/$1/$2/$3';
$route['activityreport/(.*)/(.*)'] = 'activityreport/index/$1/$2';
$route['activityreport/(.*)'] = 'activityreport/index/$1';
$route['activityreport'] = 'activityreport/index';


$route['users/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'users/index/$1/$2/$3/$4/$5';
$route['users/(.*)/(.*)/(.*)/(.*)'] = 'users/index/$1/$2/$3/$4';
$route['users/(.*)/(.*)/(.*)'] = 'users/index/$1/$2/$3';
$route['users/(.*)/(.*)'] = 'users/index/$1/$2';
$route['users/(.*)'] = 'users/index/$1';
$route['users'] = 'users/index';

$route['unit/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'unit/index/$1/$2/$3/$4/$5';
$route['unit/(.*)/(.*)/(.*)/(.*)'] = 'unit/index/$1/$2/$3/$4';
$route['unit/(.*)/(.*)/(.*)'] = 'unit/index/$1/$2/$3';
$route['unit/(.*)/(.*)'] = 'unit/index/$1/$2';
$route['unit/(.*)'] = 'unit/index/$1';
$route['unit'] = 'unit/index';

$route['bank/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'bank/index/$1/$2/$3/$4/$5';
$route['bank/(.*)/(.*)/(.*)/(.*)'] = 'bank/index/$1/$2/$3/$4';
$route['bank/(.*)/(.*)/(.*)'] = 'bank/index/$1/$2/$3';
$route['bank/(.*)/(.*)'] = 'bank/index/$1/$2';
$route['bank/(.*)'] = 'bank/index/$1';
$route['bank'] = 'bank/index';

$route['account/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'account/index/$1/$2/$3/$4/$5';
$route['account/(.*)/(.*)/(.*)/(.*)'] = 'account/index/$1/$2/$3/$4';
$route['account/(.*)/(.*)/(.*)'] = 'account/index/$1/$2/$3';
$route['account/(.*)/(.*)'] = 'account/index/$1/$2';
$route['account/(.*)'] = 'account/index/$1';
$route['account'] = 'account/index';

$route['settings/(.*)/(.*)/(.*)/(.*)/(.*)'] = 'settings/index/$1/$2/$3/$4/$5';
$route['settings/(.*)/(.*)/(.*)/(.*)'] = 'settings/index/$1/$2/$3/$4';
$route['settings/(.*)/(.*)/(.*)'] = 'settings/index/$1/$2/$3';
$route['settings/(.*)/(.*)'] = 'settings/index/$1/$2';
$route['settings/(.*)'] = 'settings/index/$1';
$route['settings'] = 'settings/index';

$route['firebase/(.*)/(.*)/(.*)'] = 'firebase/index/$1/$2/$3';
$route['firebase/(.*)/(.*)'] = 'firebase/index/$1/$2';
$route['firebase/(.*)'] = 'firebase/index/$1';
$route['firebase'] = 'firebase/index';

$route['(.*)/(.*)/(.*)/(.*)/(.*)'] = 'main/index/$1/$2/$3/$4/$5';
$route['(.*)/(.*)/(.*)/(.*)'] = 'main/index/$1/$2/$3/$4';
$route['(.*)/(.*)/(.*)'] = 'main/index/$1/$2/$3';
$route['(.*)/(.*)'] = 'main/index/$1/$2';
$route['(.*)'] = 'main/index/$1';
 

