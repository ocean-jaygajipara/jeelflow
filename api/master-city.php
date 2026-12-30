<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$response['statusCode'] = '400';
try {

    $country_id = trim($_POST['country_id']);
    $state_id = trim($_POST['state_id']);

    if (empty($country_id)) {

        $response['message'] = 'Country Id is required';
        goto gotoExit;
    }

    if (empty($state_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'State Id is required';
        goto gotoExit;
    }
    $query = "SELECT city.id, city.city_name, city.status, 
                 city.state_id, state.state_name, 
                 city.country_id, country.country_name
          FROM `city`
          LEFT JOIN `state` ON city.state_id = state.id
          LEFT JOIN `country` ON city.country_id = country.id
          WHERE city.country_id = '$country_id' 
            AND city.state_id = '$state_id' 
            AND city.is_deleted = 'No' AND city.status = 'Active'
          ORDER BY city.id DESC";
    $row = $ai_db->aiGetQuery($query);

    $city_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $city_data[] =  array(
                'id' => $mcrow['id'],
                'country_id' => $mcrow['country_id'],
                'country_name' => $mcrow['country_name'],
                'state_id' => $mcrow['state_id'],
                'state_name' => $mcrow['state_name'],
                'city_name' => $mcrow['city_name'],
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $city_data;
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
