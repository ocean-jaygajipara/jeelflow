<?php
include('root/config.php');

if (isset($_POST['city_id'])) {
    $city_id = $_POST['city_id'];
    // $company_id = $_POST['company_id'];

    $qry = "SELECT * FROM route WHERE city_id = '$city_id' ORDER BY route_name ASC";
    $result = $ai_db->aiGetQueryObj($qry);

    echo '<option value="">Select Route</option>';
    foreach ($result as $route) {
        echo '<option value="' . $route->id . '">' . $route->route_name . '</option>';
    }
}
