<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {

    $country_id = trim($_POST['country_id']);
    $state_id = trim($_POST['state_id']);
    $city_id = trim($_POST['city_id']);
    $query = "SELECT route.id AS route_id, route.route_name, 
        route.country_id, country.country_name, 
        route.state_id, state.state_name, 
        route.city_id, city.city_name
        FROM `route`
            LEFT JOIN `country` ON route.country_id = country.id
            LEFT JOIN `state` ON route.state_id = state.id
            LEFT JOIN `city` ON route.city_id = city.id
        WHERE route.status = 'Active' 
            AND route.is_deleted = 'No' ";
    if (!empty($country_id)) {
        $query .= " AND route.country_id = '" . $country_id . "'";
    }
    if (!empty($state_id)) {
        $query .= " AND route.state_id = '" . $state_id . "'";
    }
    if (!empty($city_id)) {
        $query .= " AND route.city_id = '" . $city_id . "'";
    }
    $query .= " ORDER BY route.id DESC";
    $row = $ai_db->aiGetQuery($query);

    $city_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $city_data[] =  array(
                'route_id' => $mcrow['route_id'],
                'country_id' => $mcrow['country_id'],
                'country_name' => $mcrow['country_name'],
                'state_id' => $mcrow['state_id'],
                'state_name' => $mcrow['state_name'],
                'city_id' => $mcrow['city_id'],
                'city_name' => $mcrow['city_name'],
                'route_name' => $mcrow['route_name'],
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $city_data;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No route found for selected country, state, city";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
echo json_encode($response);
exit();
