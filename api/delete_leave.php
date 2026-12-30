<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {

    $id = trim($_POST['id']);


    if (empty($id)) {
        $response['message'] = 'id is required';
        goto gotoExit;
    }

    $query = "UPDATE leave_application SET 
    is_deleted = 'Yes',
    last_update = '" . date('Y-m-d H:i:s') . "'
    WHERE id = '" . $id . "'";

    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Record Delete successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
