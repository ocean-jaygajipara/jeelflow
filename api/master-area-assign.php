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
    $city_id = trim($_POST['city_id']);
    $route_id = trim($_POST['route_id']);
    $customer_id = trim($_POST['customer_id']);

    if (empty($country_id)) {
        $response['message'] = 'Country Id is required';
        goto gotoExit;
    }

    if (empty($state_id)) {
        $response['message'] = 'State Id is required';
        goto gotoExit;
    }
    if (empty($city_id)) {
        $response['message'] = 'City Id is required';
        goto gotoExit;
    }

    if (empty($customer_id)) {
        $response['message'] = 'Customer Id is required';
        goto gotoExit;
    }

    $query = "SELECT area_assign.customer_id, customer.customer_name, 
       route.id AS route_id, route.route_name, 
       route.country_id, country.country_name, 
       route.state_id, state.state_name, 
       route.city_id, city.city_name
        FROM `area_assign`
        LEFT JOIN `route` ON area_assign.route_id = route.id
        LEFT JOIN `country` ON route.country_id = country.id
        LEFT JOIN `state` ON route.state_id = state.id
        LEFT JOIN `city` ON route.city_id = city.id
        LEFT JOIN `customer` ON area_assign.customer_id = customer.id
        WHERE route.status = 'Active'
        ORDER BY route.id DESC";
    $row = $ai_db->aiGetQuery($query);

    $area_assign = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $area_assign[] =  array(
                'customer_id' => $mcrow['customer_id'],
                'customer_name' => $mcrow['customer_name'],                
                'country_id' => $mcrow['country_id'],
                'country_name' => $mcrow['country_name'],
                'state_id' => $mcrow['state_id'],
                'state_name' => $mcrow['state_name'],
                'city_id' => $mcrow['city_id'],
                'city_name' => $mcrow['city_name'],
                'route_id' => $mcrow['route_id'],
                'route_name' => $mcrow['route_name']
            );
        }

        $response['statusCode'] = "200";
        $response['data'] = $area_assign;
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
