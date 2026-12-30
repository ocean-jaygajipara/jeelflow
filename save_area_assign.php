<?php
include('root/config.php'); // Database connection

$response = ['status' => false, 'message' => 'Something went wrong!'];

$mode = isset($_POST['mode']) ? $_POST['mode'] : '';
$emp_id = isset($_POST['id']) ? $_POST['id'] : '';
$country_id = isset($_POST['country_id']) ? $_POST['country_id'] : '';

$state_ids = isset($_POST['state_id']) ? $_POST['state_id'] : [];
$city_ids = isset($_POST['city_id']) ? $_POST['city_id'] : [];
$route_ids = isset($_POST['route_id']) ? $_POST['route_id'] : [];

if ($mode === "add") {
    if (count($route_ids) > 0) {
        // print_r($_REQUEST);
        // print_r($route_ids);
        foreach ($route_ids as $route_id) {
            $routes = explode('-', $route_id);
            $routes = array_reverse($routes);
            $route_last = end($routes); // Get last element (actual route ID)

            // Check if the route already exists for the given employee
            $check_query = "SELECT id FROM area_assign WHERE emp_id = $emp_id AND route_id = $route_last";
            $exists = $ai_db->aiGetQueryObj($check_query);

            if (empty($exists)) {
                $query = "INSERT INTO area_assign (emp_id, country_id, state_id, city_id, route_id) 
                          VALUES ($emp_id, " . implode(",", $routes) . ")";
                $result = $ai_db->aiQuery($query);
            }
        }

        if (isset($result) && $result) {
            $response = ['status' => true, 'message' => 'Data added successfully!'];
        } else {
            $response['message'] = 'Route already exists or database insertion failed!';
        }
    } else if (count($city_ids) > 0 && count($route_ids) == 0) {
        $city_query = "SELECT * FROM city WHERE id IN (" . implode(',', $city_ids) . ")";
        $city_result = $ai_db->aiGetQuery($city_query);

        if (!empty($city_result)) {
            foreach ($city_result as $row) {
                $city_id = $row['id'];
                $state_id = $row['state_id'];
                $country_id = $row['country_id'];

                // Check if a route is already assigned for this city
                $check_route_query = "SELECT id FROM area_assign WHERE emp_id = $emp_id AND city_id = $city_id AND route_id IS NOT NULL";
                $route_exists = $ai_db->aiGetQueryObj($check_route_query);

                if (!empty($route_exists)) {
                    // If a route exists for this city, delete it
                    $delete_route_query = "DELETE FROM area_assign WHERE emp_id = $emp_id AND city_id = $city_id AND route_id IS NOT NULL";
                    $ai_db->aiQuery($delete_route_query);
                }

                // Check if this city is already assigned to the employee (without a route)
                $check_city_query = "SELECT id FROM area_assign WHERE emp_id = $emp_id AND city_id = $city_id AND route_id IS NULL";
                $city_exists = $ai_db->aiGetQueryObj($check_city_query);

                if (empty($city_exists)) {
                    // Insert new city assignment
                    $query = "INSERT INTO area_assign (emp_id, country_id, state_id, city_id) 
                          VALUES ($emp_id, $country_id, $state_id, $city_id)";
                    $result = $ai_db->aiQuery($query);
                }
            }

            if (isset($result) && $result) {
                $response = ['status' => true, 'message' => 'Data added successfully!'];
            } else {
                $response['message'] = 'City already assigned or database insertion failed!';
            }
        } else {
            $response['message'] = 'Database insertion failed!';
        }
    } else if (count($state_ids) > 0 && count($city_ids) == 0) {
        $state_query = "SELECT * FROM state WHERE id IN (" . implode(',', $state_ids) . ")";
        $state_result = $ai_db->aiGetQuery($state_query);

        if (!empty($state_result)) {
            foreach ($state_result as $row) {
                $state_id = $row['id'];
                $country_id = $row['country_id'];

                // Check if any cities are assigned in this state (without a route)
                $check_city_query = "SELECT id FROM area_assign WHERE emp_id = $emp_id AND state_id = $state_id AND city_id IS NOT NULL AND route_id IS NULL";
                $city_exists = $ai_db->aiGetQueryObj($check_city_query);

                if (!empty($city_exists)) {
                    // Delete all city assignments in this state (without a route)
                    $delete_city_query = "DELETE FROM area_assign WHERE emp_id = $emp_id AND state_id = $state_id AND city_id IS NOT NULL AND route_id IS NULL";
                    $ai_db->aiQuery($delete_city_query);
                }

                // Check if this state is already assigned to the employee (without cities)
                $check_state_query = "SELECT id FROM area_assign WHERE emp_id = $emp_id AND state_id = $state_id AND city_id IS NULL";
                $state_exists = $ai_db->aiGetQueryObj($check_state_query);

                if (empty($state_exists)) {
                    // Insert new state assignment
                    $query = "INSERT INTO area_assign (emp_id, country_id, state_id) VALUES ($emp_id, $country_id, $state_id)";
                    $result = $ai_db->aiQuery($query);
                }
            }

            if (isset($result) && $result) {
                $response = ['status' => true, 'message' => 'Data added successfully!'];
            } else {
                $response['message'] = 'State already assigned or database insertion failed!';
            }
        } else {
            $response['message'] = 'Database insertion failed!';
        }
    }
}
echo json_encode($response);
exit();
