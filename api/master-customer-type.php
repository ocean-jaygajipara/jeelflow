<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {
    $query = "SELECT *  FROM `customer_type` WHERE status = 'Active' AND is_deleted = 'No'  ORDER BY id DESC";
    $row = $ai_db->aiGetQuery($query);

    $customer_type = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $customer_type[] =  array(
                'id' => $mcrow['id'],
                'customer_type' => $mcrow['customer_type'],
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $customer_type;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No company found for selected countries";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
echo json_encode($response);
exit();
