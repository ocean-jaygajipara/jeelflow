<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {

    $company_id = trim($_POST['company_id']);


    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    $query = "SELECT * FROM dispatch_status WHERE is_deleted = 'No' AND company_id = '" . $company_id . "' ORDER BY id DESC";


    $row = $ai_db->aiGetQuery($query);

    $dispatch_order_status = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $dispatch_order_status[] =  array(
                'id' => $mcrow['id'],
                'name' => $mcrow['name'],
                
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $dispatch_order_status;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
gotoExit:
echo json_encode($response);
exit;
