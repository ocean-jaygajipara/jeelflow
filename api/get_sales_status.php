<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {

    // $company_id = trim($_POST['company_id']);


    // if (empty($company_id)) {
    //     $response['statusCode'] = '400';
    //     $response['message'] = 'Company id is required';
    //     echo json_encode($response);
    //     exit;
    // }

    $query = "SELECT * FROM sales_order_status WHERE is_deleted = 'No' ORDER BY id DESC";


    $row = $ai_db->aiGetQuery($query);

    $sales_order_status_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $sales_order_status_data[] =  array(
                'id' => $mcrow['id'],
                'select_type_flag' => $mcrow['select_type_flag'],
                'order_status_name' => $mcrow['order_status_name'],
                'order_status_color' => $mcrow['order_status_color'],
                'display_record' => $mcrow['display_record'],
                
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
