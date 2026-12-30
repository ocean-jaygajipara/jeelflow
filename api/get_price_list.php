<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {
    $company_id = trim($_POST['company_id']);

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        echo json_encode($response);
        exit;
    }

    $query = "SELECT * FROM pricelist WHERE is_deleted = 'No' AND is_active = 'Active' AND company_id = '".$company_id."' ORDER BY id DESC";
    $row = $ai_db->aiGetQuery($query);
    $price_list_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $price_list_data[] =  array(
                'id' => $mcrow['id'],
                'price_list_name' => $mcrow['price_list_name'],
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $price_list_data;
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
