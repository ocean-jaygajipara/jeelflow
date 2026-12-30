<?php

include('../root/config.php');
$response = array();
$response['statusCode'] = "400";
$response['message'] = "Invalid request";
try {

    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
        $response['message'] = "Invalid request method";
        goto returnResponse;
    }
    $type = (isset($_POST['type']) && !empty($_POST['type'])) ? $_POST['type'] : null;
    $type_reference_id = (isset($_POST['type_reference_id']) && !empty($_POST['type_reference_id'])) ? $_POST['type_reference_id'] : null;
    $sales_executive_id = (isset($_POST['sales_executive_id']) && !empty($_POST['sales_executive_id'])) ? $_POST['sales_executive_id'] : null;
    $latitude = (isset($_POST['latitude']) && !empty($_POST['latitude'])) ? $_POST['latitude'] : null;
    $longitude = (isset($_POST['longitude']) && !empty($_POST['longitude'])) ? $_POST['longitude'] : null;
    $app_address = (isset($_POST['address']) && !empty($_POST['address'])) ? $_POST['address'] : null;
    $current_datetime_app = (isset($data['current_datetime']) && !empty($data['current_datetime'])) ? $data['current_datetime'] : null;

    if (!$type  || !$sales_executive_id || !$latitude || !$longitude || !$app_address) {
        $response['statusCode'] = "400";
        $response['message'] = "Missing required fields";
        goto returnResponse;
    }


    if (!is_null($type_reference_id)) {
        $typeReferenceExist = $ai_db->aiGetQueryObj("SELECT * FROM type_of_industry WHERE id = $type_reference_id LIMIT 1");
        if (!$typeReferenceExist[0]->id) {
            $response['message'] = 'This type of reference does not exist.';
            goto gotoExit;
        }
    }

    if (!is_null($sales_executive_id)) {
        $salesExecutiveExist = $ai_db->aiGetQueryObj("SELECT * FROM team_person WHERE id = $sales_executive_id LIMIT 1");
        if (!$salesExecutiveExist[0]->id) {
            $response['message'] = 'This sales executive does not exist.';
            goto gotoExit;
        }
    }

    $now = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
    $created_at = $now->format('Y-m-d H:i:s');

    $current_datetime = $created_at;
    if (isset($current_datetime_app) && !empty($current_datetime_app)) {
        $current_datetime = date('Y-m-d H:i:s', strtotime($current_datetime_app));
    }

    $query = "INSERT INTO sale_executive_tracking (
        type, 
        type_reference_id, 
        latitude, 
        longitude, 
        app_address,
        current_datetime,
        created_by_id,
        created_by_type,
        created_at
        
        ) 
    VALUES (
        '" . $type . "', 
        '" . $type_reference_id . "',
        '" . $latitude . "', 
        '" . $longitude . "', 
        '" . $app_address . "',
        '" . $current_datetime . "',
        '" . $sales_executive_id . "',
        'TEAM',
        '" . $created_at . "'
        )";

    $result = $ai_db->aiQuery($query);

    if ($result) {
        $response['statusCode'] = "200";
        $response['message'] = "Sale executive tracking added successfully";
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "Failed to add sale executive tracking";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
returnResponse:
gotoExit:

echo json_encode($response);
exit();
