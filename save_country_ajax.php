<?php
include('root/config.php');

if (isset($_POST['country_name']) && isset($_POST['company_id'])) {

    $country_name = trim($_POST['country_name']);
    $company_id = intval($_POST['company_id']);

    $response = ['status' => 'error', 'message' => 'Something went wrong.'];

    if (!empty($country_name)) {

        // Check for duplicate country name in the same company
        $check_query = "SELECT id FROM country WHERE company_id = '$company_id' AND country_name = '$country_name'";
        $check_result = $ai_db->aiGetQueryObj($check_query);

        if (!$check_result) {

            // Insert new country
            $insert_query = "INSERT INTO country (company_id, country_name) VALUES ('$company_id', '$country_name')";
            $insert_id = $ai_db->aiQuery($insert_query);

            if ($insert_id) {
                $response['status'] = 'success';
                $response['data'] = [
                    'id' => $insert_id,
                    'country_name' => $country_name
                ];
            } else {
                $response['message'] = 'Database insert failed.';
            }
        } else {
            $response['message'] = 'Country already exists.';
        }
    } else {
        $response['message'] = 'Country name is required.';
    }

    header('Content-Type: application/json');
    echo json_encode($response);
}
