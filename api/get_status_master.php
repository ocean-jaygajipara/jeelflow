<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {

    $company_id = trim($_POST['company_id']);
    $sales_module_type = trim($_POST['sales_module_type']);


    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        echo json_encode($response);
        exit;
    }
    if (empty($sales_module_type)) {
        $response['statusCode'] = '400';
        $response['message'] = 'sales Status Master id is required';
        echo json_encode($response);
        exit;
    }


    $query = "SELECT * FROM status_master WHERE is_deleted = 'No' ORDER BY id DESC";


    $row = $ai_db->aiGetQuery($query);

    $sales_order_status_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $sales_order_status_data[] =  array(
                'id' => $mcrow['id'],
                'status_name' => $mcrow['status_name'],
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $sales_order_status_data;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
echo json_encode($response);
exit();
