<?php
include('../root/config.php');
$response = array();
$response['statusCode'] = '400';


try {
    $id = trim($_POST['id']);
    $type = trim($_POST['type']);

    if (empty($id)) {
        $response['message'] = 'Inquiry ID is required';
        goto gotoExit;
    }

    if (empty($type)) {
        $response['message'] = 'Type is required';
        goto gotoExit;
    }

    $query = "UPDATE inquiry SET
        type = '" . $type . "',
        updated_at = '" . date('Y-m-d H:i:s') . "'
        WHERE id = '" . $id . "'";

    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Type updated successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
