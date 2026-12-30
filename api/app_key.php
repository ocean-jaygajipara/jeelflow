<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

try {
    $app_key = trim($_POST['app_key']);

    if (empty($app_key)) {

        $response['message'] = 'App Key is required';
        goto gotoExit;
    }

    $query = "SELECT * FROM `company` where licence_key_app = '" . $app_key . "' ORDER BY `id` DESC";
    $row = $ai_db->aiGetQuery($query);

    if (count($row) > 0) {
        $response['statusCode'] = "200";
        $response['app_main_url'] = $row[0]['app_main_url'];
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No record available";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
