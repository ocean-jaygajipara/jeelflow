<?php
include('root/config.php'); // Include database connection

if (isset($_POST['country_id'])) {
    $country_id = $_POST['country_id'];

    if (isset($_POST['state_id']) && isset($_POST['city_id'])) {
        // Fetch routes based on city
        $city_id = $_POST['city_id'];

        $qry = "SELECT * FROM route WHERE city_id = '$city_id' ORDER BY route_name ASC";
        $result = $ai_db->aiGetQueryObj($qry);

        $routeOptions = '<option value="">Select Route</option>';
        foreach ($result as $route) {
            $routeOptions .= '<option value="' . $route->id . '">' . $route->route_name . '</option>';
        }

        echo json_encode(['status' => true, 'routeOptions' => $routeOptions]);
    } elseif (isset($_POST['state_id'])) {
        // Fetch cities
        $state_id = $_POST['state_id'];

        $qry = "SELECT * FROM city WHERE country_id = '$country_id' AND state_id = '$state_id' ORDER BY city_name ASC";
        $result = $ai_db->aiGetQueryObj($qry);

        $cityOptions = '<option value="">Select City</option>';
        foreach ($result as $city) {
            $cityOptions .= '<option value="' . $city->id . '">' . $city->city_name . '</option>';
        }

        echo json_encode(['status' => true, 'cityOptions' => $cityOptions]);
    } else {
        // Fetch states
        $qry = "SELECT * FROM state WHERE country_id = '$country_id' ORDER BY state_name ASC";
        $result = $ai_db->aiGetQueryObj($qry);

        $stateOptions = "<option value=''>Select State</option>";
        foreach ($result as $state) {
            $stateOptions .= '<option value="' . $state->id . '">' . $state->state_name . '</option>';
        }

        echo json_encode(['status' => true, 'stateOptions' => $stateOptions]);
    }
}

?>