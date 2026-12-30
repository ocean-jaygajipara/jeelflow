<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    $id = trim($_POST['id']);

    if (empty($id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'id is required';
        echo json_encode($response);
        exit;
    }

    $query = "UPDATE followup SET 
        is_deleted = 'Yes',
        updated_at = '" . date('Y-m-d H:i:s') . "'
        WHERE id = '" . $id . "'";

    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "followup record deleted successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

echo json_encode($response);
exit;


