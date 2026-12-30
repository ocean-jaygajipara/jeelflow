<?php
include('../root/config.php');
include('apifunctions.php');

$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = (object)array();

try {
    extract($_POST);
    if (!$company_id || !$redeem_role_id) {
        $response['statusCode'] = '400';
        $response['message'] = 'Missing fields';
        $response['data'] = (object)array();
        goto gotoExit;
    }

    $query = "SELECT id, name, mobile_no, current_point, redeem_role_id 
        FROM redeem_user 
        WHERE company_id='$company_id' 
            AND redeem_role_id='$redeem_role_id' 
            AND is_deleted='No'
        ORDER BY name ASC";

    $data = $ai_db->aiGetQueryObj($query);
    $response['statusCode'] = '200';
    $response['message'] = 'Users retrieved successfully';
    $response['data'] = $data;
    goto gotoExit;
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    $response['data'] = (object)array();
}

gotoExit:
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;
