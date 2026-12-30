<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    
    $followup_status = $ai_db->aiGetQuery("SELECT id, followup_status_name, followup_status_color, display_record FROM followup_status WHERE is_deleted = 'No' AND status = 'Active' ORDER BY display_record ASC");

    $response['statusCode'] = "200";
    $response['data'] = $followup_status;
    $response['message'] = "Get Follow up status list.";

} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

echo json_encode($response);
