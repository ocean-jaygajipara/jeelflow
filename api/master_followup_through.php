<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    
    $followup_through = [
        ['call' => "Call"],
        ['sms' => "SMS"],
        ['email' => "EMail"]
    ];

    $response['statusCode'] = "200";
    $response['visit_data'] = $followup_through;
    // $response['visit_data'] = json_encode($followup_through);

} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

echo json_encode($response);
