<?php
include('root/config.php'); // Include database connection

if (isset($_POST['country_id'])) {
    $country_id = $_POST['country_id'];
    if (isset($_POST['city_id']) && is_array($_POST['city_id'])) {
        // Fetch routes for multiple selected cities
        $city_ids = implode(',', array_map('intval', $_POST['city_id'])); // Ensure safe integer conversion

        $qry = "SELECT * FROM route WHERE city_id IN ($city_ids) ORDER BY route_name ASC";
        $result = $ai_db->aiGetQueryObj($qry);

        $routeOptions = '<option value="">Select Route</option>';
        foreach ($result as $route) {
            $routeUUID = $route->id . '-'.$route?->city_id . '-' . $route?->state_id . '-' . $route?->country_id;
            $routeOptions .= '<option value="' . $routeUUID . '">' . $route->route_name . '</option>';
        }

        echo json_encode(['status' => true, 'routeOptions' => $routeOptions]);
    
} elseif (isset($_POST['state_id']) && is_array($_POST['state_id'])) {
        // Fetch cities for multiple selected states
        $state_ids = implode(',', array_map('intval', $_POST['state_id']));

        $qry = "SELECT * FROM city WHERE country_id = '$country_id' AND state_id IN ($state_ids) ORDER BY city_name ASC";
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
