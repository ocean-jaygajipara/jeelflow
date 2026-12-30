<?php
define('MAIN_MENU_DASHBOARD', '1');
define('MAIN_MENU_MARKETING', '2');
define('MAIN_MENU_CUSTOMER', '3');
define('MAIN_MENU_SALES_MANAGEMENT', '4');
define('MAIN_MENU_INVENTORY', '5');
define('MAIN_MENU_ACCOUNT', '6');
define('MAIN_MENU_HR_TEAM', '7');
define('MAIN_MENU_PRODUCT_MASTER', '8');
define('MAIN_MENU_MASTERS', '9');
define('MAIN_MENU_SUB_MASTER', '10');
define('MAIN_MENU_PURCHASE', '11');
define('MAIN_MENU_SETTINGS', '12');
define('MAIN_MENU_JEEL_LOYALITY', '13');

define('SYSTEM_USERS_SUB_MENU', '74');
define('WEB_API_SUB_MENU', '75');
define('APPLICATION_DOWNLOAD_SUB_MENU', '76');
define('BLACK_IP_SUB_MENU', '77');
define('REGISTER_COMPANY_SUB_MENU', '78');
define('COMPANY_MASTER_SUB_MENU', '79');
define('PLAN_MASTER_SUB_MENU', '80');
define('SYSTEM_LOG_SUB_MENU', '81');
define('PROFILE_SUB_MENU', '82');

define('DASHBOARD_SUB_MENU', '1');
define('TRACKING_DASHBOARD_SUB_MENU', '2');
define('GENERAL_REPORT_MANAGE_SUB_MENU', '3');

define('INQUIRY_SUB_MENU', '4');
define('LEAD_SUB_MENU', '5');
define('FOLLOW_UP_SUB_MENU', '6');
define('SOURCE_OF_INQUIRY_MST_SUB_MENU', '7');

define('CUSTOMER_SUB_MENU', '9');
define('VISIT_SUB_MENU', '13');
define('COMPLAIN_CATEGORY_SUB_MENU', '14');
define('COMPLAIN_SUB_CATEGORY_SUB_MENU', '15');
define('COMPLAIN_SUB_MENU', '16');

define('VENDOR_SUB_MENU', '69');
define('PURCHASE_ORDER_SUB_MENU', '70');
define('INWARD_SUB_MENU', '71');
define('VENDOR_OUTSTANDING_SUB_MENU', '72');

define('QUOTATIONS_SUB_MENU', '19');
define('ORDERS_SUB_MENU', '20');
define('PRICE_LIST_SUB_MENU', '21');
define('DISPATCH_ORDER_STATUS_MST_SUB_MENU', '22');
define('DISPATCH_ORDERS_SUB_MENU', '23');
define('TERM_AND_CONDITION_MST_SUB_MENU', '24');

define('VIEW_PRODUCT_STOCK_SUB_MENU', '25');
define('ADD_PRODUCT_STOCK_SUB_MENU', '26');
define('IMPORT_PRODUCT_STOCK_SUB_MENU', '27');

define('INVOICES_SUB_MENU', '29');
define('ACCOUNT_LEDGER_SUB_MENU', '30');
define('PAYMENT_RECEIPT_SUB_MENU', '31');
define('OUTSTANDING_REPORT_SUB_MENU', '32');

define('TEAM_PERSON_SUB_MENU', '33');
define('TEAM_ATTENDANCE_SUB_MENU', '34');
define('EXPENSE_CATEGORY_SUB_MENU', '35');
define('EXPENSE_SUB_CATEGORY_SUB_MENU', '36');
define('TEAM_EXPENSE_SUB_MENU', '37');
define('LEAVE_TYPE_SUB_MENU', '38');
define('LEAVE_REQUEST_SUB_MENU', '39');

define('COUNTRY_SUB_MENU', '57');
define('STATE_SUB_MENU', '58');
define('CITY_SUB_MENU', '59');
define('ROUTE_SUB_MENU', '60');
define('ZONE_SUB_MENU', '61');
define('TRANSPORT_BY_SUB_MENU', '62');
define('TRANSPORTER_DETAIL_SUB_MENU', '63');
define('TEAM_PERSON_TYPE_SUB_MENU', '64');
define('CUSTOMER_TYPE_SUB_MENU', '65');
define('FOLLOW_UP_STATUS_SUB_MENU', '66');
define('SALES_STATUS_SUB_MENU', '67');
define('UNIT_SUB_MENU', '68');

define('COMPANY_MST_SUB_MENU', '47');
define('DEPARTMENT_MST_SUB_MENU', '48');
define('DESIGNATION_MST_SUB_MENU', '49');
define('VISIT_PURPOSE_MST_SUB_MENU', '50');
define('NEWS_MST_SUB_MENU', '51');
define('BANNER_MST_SUB_MENU', '52');
define('DOCUMENT_TYPE_MST_SUB_MENU', '53');
define('DOCUMENT_LIST_MST_SUB_MENU', '54');
define('INDUSTRY_MST_SUB_MENU', '55');
define('WAREHOUSE_MST_SUB_MENU', '56');
define('COMPANY_TYPE_MST_SUB_MENU', '73');

define('PRODUCT_CATEGORY_SUB_MENU', '40');
define('PRODUCT_SUB_CATEGORY_SUB_MENU', '41');
define('PRODUCT_VARIANT_SUB_MENU', '42');
define('PRODUCT_SUB_MENU', '43');
define('TAX_SUB_MENU', '44');
define('IMPORT_PRODUCT_SUB_MENU', '45');

/** Start -- Gift Module */
define('SUB_MENU_REDEEM_ROLE', '83');
define('SUB_MENU_REDEEM_GIFT_PRODUCT_MASTER', '84');
define('SUB_MENU_REDEEM_APP_USER', '85');
define('SUB_MENU_REDEEM_APP_BANNER', '86');
define('SUB_MENU_REDEEM_REQUEST_FOR_GIFT', '87');
define('SUB_MENU_REDEEM_SETTINGS', '88');
define('SUB_MENU_REDEEM_SHARE_POINT', '89');
define('SUB_MENU_REDEEM_TRANSFER_POINTS_REPORT', '90');
define('SUB_MENU_REDEEM_FEEDBACK_REVIEW', '91');


$JEEL_FLOW_PARTNER_STATUS = [];
$JEEL_FLOW_PARTNER_STATUS['verify-pending'] = "Verify Pending";
$JEEL_FLOW_PARTNER_STATUS['Active'] = "Active";
$JEEL_FLOW_PARTNER_STATUS['Deactive'] = "Deactive";
define('JEEL_FLOW_PARTNER_STATUS', $JEEL_FLOW_PARTNER_STATUS);

$JEEL_FLOW_GIFT_REQUEST_STATUS = [];
$JEEL_FLOW_GIFT_REQUEST_STATUS['requested'] = "Requested";
$JEEL_FLOW_GIFT_REQUEST_STATUS['dispatch'] = "Dispatch";
$JEEL_FLOW_GIFT_REQUEST_STATUS['cancel'] = "Cancel";
define('JEEL_FLOW_GIFT_REQUEST_STATUS', $JEEL_FLOW_GIFT_REQUEST_STATUS);

$JEEL_FLOW_PARTNR_TRANSACTION_TYPES = [];
$JEEL_FLOW_PARTNR_TRANSACTION_TYPES['credit'] = "Credit";
$JEEL_FLOW_PARTNR_TRANSACTION_TYPES['debit'] = "Debit";
define('JEEL_FLOW_PARTNR_TRANSACTION_TYPES', $JEEL_FLOW_PARTNR_TRANSACTION_TYPES);

/** End -- Gift Module */

/* 
        'Purchase' Menu IDS
        69 - Vendor
        70 - Purchase Order
        71 - Inward
        72 - Vendor Outstanding

        'Dashboard' Menu IDS
        1 - Dashboard
        2 - Tracking Dashboard
        3 - Reports

        'Marketing' Menu IDS
        4 - Inquiry
        5 - Lead
        6 - Follow up
        7 - Source Of Inquiry MST

        'Customer' Menu IDS
        9 - Customer
        13 - Visit
        14 - Complain Category MST
        15 - Complain Sub Category MST
        16 - Complain

        'Sales Management' Menu IDS
        19 - Quotations
        20 - Orders
        21 - Price List
        22 - Dispatch Order Status MST
        23 - Dispatch Orders
        24 - Term and Condition MST

        'Inventory' Menu IDS
        25 - View Product Stock
        26 - Add Product Stock
        27 - Import Product Stock
        28 - Customer Stock

        'Account' Menu IDS
        29 - Invoices
        30 - Account Ledger
        31 - Payment Receipt
        32 - Outstanding Report

        'HR Team' Menu IDS
        33 - Team Person
        34 - Team Attedance
        35 - Expence Category
        36 - Expence Sub Category
        37 - Team Expence
        38 - Leave Type
        39 - Leave Application
                    
        'Product Master' Menu IDS
        40 - Product Category
        41 - Product Sub Category
        42 - Product Variant
        43 - Product
        44 - Tax
        45 - Import Product


        'Master' Menu IDS
        47 - Company MST
        48 - Department MST
        49 - Designation MST
        50 - Visit Purpose MST
        51 - News MST
        52 - Banner MST
        53 - Document Type MST
        54 - Document list MST
        55 - Industry Type MST
        56 - Warehouse MST
        73 - Company Type MST

        'Sub Master' Menu IDS
        57 - Country
        58 - State
        59 - City
        60 - Route
        61 - Zone
        62 - Transport By
        63 - Transporter Detail
        64 - Team Person Type
        65 - Customer Type
        66 - Follow Up Status
        67 - Sales Status
        68 - Unit

        'Main Menu' IDS
        1 - Dashboard
        2 - Marketing
        3 - Customer
        4 - Sales Management
        5 - Inventory
        6 - Account
        7 - HR / Team
        8 - Product Master
        9 - Masters
        10 - Sub Masters
        11 - Purchase
    */

/**
 * Global logging function for API and CRM application logging
 * This function can be used throughout the application for logging
 * 
 * @param string $message Message to log
 * @param string $logFile Optional log file name (default: 'app_log')
 * @param string $logDir Optional log directory (default: 'root/log')
 * @return void
 */

function logMessage($message, $logFile = 'app_log', $logDir = null)
{
    // Set default log directory if not provided (relative to root/config.php location)
    if ($logDir === null) {
        $logDir = __DIR__ . '/../../log';
    }

    // Create log directory if it doesn't exist
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }

    // Create log file path with date
    $logFilePath = $logDir . '/' . $logFile . '_' . date('Y-m-d') . '.log';

    // Create timestamp
    $timestamp = date('Y-m-d H:i:s');

    // Format log message
    $logMessage = "[$timestamp] $message" . PHP_EOL;

    // Write to log file
    file_put_contents($logFilePath, $logMessage, FILE_APPEND);
}
