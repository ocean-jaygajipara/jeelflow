<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {

    $query = "SELECT * FROM zone WHERE is_deleted = 'No' ORDER BY id DESC";

    $row = $ai_db->aiGetQuery($query);

    $zone_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $zone_data[] =  array(
                'id' => $mcrow['id'],
                'zone_name' => $mcrow['zone_name'],
                
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $zone_data;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
echo json_encode($response);
exit();
