<?php
include('root/config.php');

$response = ['status' => 'error', 'message' => 'Something went wrong.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $city_name  = trim($_POST['city_name']);
    $state_id   = intval($_POST['state_id']);
    $country_id = intval($_POST['country_id']);
    $company_id = intval($_POST['company_id']);

    // Debug POST values
    $response['debug'] = [
        'city_name' => $city_name,
        'state_id' => $state_id,
        'country_id' => $country_id,
        'company_id' => $company_id
    ];

    // Validate input
    if (empty($city_name) || empty($state_id) || empty($country_id) || empty($company_id)) {
        $response['message'] = 'All fields are required.';
    } else {
        $city_name_lower = strtolower($city_name);

        $check_query = "SELECT id FROM city 
                        WHERE LOWER(city_name) = LOWER('$city_name_lower') 
                        AND company_id = '$company_id' 
                        AND country_id = '$country_id' 
                        AND state_id = '$state_id'
                        AND status != 2";

        $check_result = $ai_db->aiGetQueryObj($check_query);
        $response['debug']['check_query'] = $check_query;
        $response['debug']['check_result'] = $check_result;

        if ($check_result) {
            $response['message'] = 'City already exists.';
        } else {
            $insert_query = "INSERT INTO city (company_id, country_id, state_id, city_name, status, created_at) 
                             VALUES ('$company_id', '$country_id', '$state_id', '$city_name', 1, NOW())";

            $response['debug']['insert_query'] = $insert_query;

            $insert_id = $ai_db->aiQuery($insert_query);

            if ($insert_id) {
                $response['status'] = 'success';
                $response['data'] = [
                    'id' => $insert_id,
                    'city_name' => $city_name,
                    'state_id' => $state_id,
                    'country_id' => $country_id,
                    'company_id' => $company_id
                ];
            } else {
                $response['message'] = 'Failed to insert city.';
                
            }
        }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>