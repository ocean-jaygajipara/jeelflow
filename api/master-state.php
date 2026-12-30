<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {

    $country_id = trim($_POST['country_id']);



    if (empty($country_id)) {
        $response['message'] = 'Country Id is required';
        goto gotoExit;
    }
    $query = "SELECT state.id, state.state_name, state.status, state.country_id, country.country_name
          FROM `state`
          LEFT JOIN `country` ON state.country_id = country.id
          WHERE state.country_id = '$country_id' 
            AND state.is_deleted = 'No' AND state.status = 'Active'
          ORDER BY state.id DESC";


    $row = $ai_db->aiGetQuery($query);

    $state_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $state_data[] =  array(
                'id' => $mcrow['id'],
                'country_id' => $mcrow['country_id'],
                'country_name' => $mcrow['country_name'],
                'state_name' => $mcrow['state_name'],
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $state_data;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}


gotoExit:
echo json_encode($response);
exit;
