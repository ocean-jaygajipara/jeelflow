<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {

    $id = trim($_POST['id']);
    $status_id = trim($_POST['status_id']);

    if (empty($id)) {
        $response['message'] = 'id is required';
        goto gotoExit;
    }

    if (empty($status_id)) {
        $response['message'] = 'Status id is required';
        goto gotoExit;
    }

    $query = "UPDATE sales_management SET
    status = '" . $status_id . "',
    updated_at = '" . date('Y-m-d H:i:s') . "'
    WHERE id = '" . $id . "'";

    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Record Update successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
