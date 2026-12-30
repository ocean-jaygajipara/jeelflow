<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

if($_SERVER['REQUEST_METHOD'] != 'POST') {
    $response['statusCode'] = '400';
    $response['message'] = 'Invalid request method';
    goto gotoExit;
}

try {

    $login_id = trim($_POST['login_id']);
    $id = trim($_POST['id']);

    if (empty($login_id)) {
        $response['message'] = 'Login ID is required';
        goto gotoExit;
    }
    
    if (empty($id)) {
        $response['message'] = 'id is required';
        goto gotoExit;
    }

    $checkRecord = $ai_db->aiGetQueryObj("SELECT * FROM sales_management WHERE id = '$id' AND created_by_id = '$login_id' and created_by_type = 'TEAM'");
    
    if (!$checkRecord[0]->id) {
        $response['message'] = 'This record not exist.';
        goto gotoExit;
    }
    
    $query = "UPDATE sales_management SET 
    is_deleted = 'Yes',
    updated_at = '" . date('Y-m-d H:i:s') . "'
    WHERE id = '" . $id . "' AND created_by_id = '$login_id' and created_by_type = 'TEAM'";
    $ai_db->aiQuery($query);

    $query_item = "UPDATE sales_management_items SET 
    is_deleted = 'Yes',
    updated_at = '" . date('Y-m-d H:i:s') . "'
    WHERE sales_management_id = '" . $id . "'";
    $ai_db->aiQuery($query_item);

    $response['statusCode'] = "200";
    $response['message'] = "Record Delete successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
http_response_code($response['statusCode']);

echo json_encode($response);
exit;
