<?php
include('root/config.php');

// Set response header
header('Content-Type: application/json');

$response = [
    'status' => 'error',
    'message' => 'Something went wrong.'
];

// Validate required fields
if (isset($_POST['state_name'], $_POST['country_id'], $_POST['company_id'])) {

    $state_name = trim($_POST['state_name']);
    $country_id = intval($_POST['country_id']);
    $company_id = intval($_POST['company_id']);

    // Check if required data is provided
    if ($state_name !== '' && $country_id > 0 && $company_id > 0) {

        // Duplicate check query
        $check_query = "
            SELECT id 
            FROM state 
            WHERE company_id = '$company_id' 
                AND country_id = '$country_id' 
                AND state_name = '$state_name'
        ";

        $check_result = $ai_db->aiGetQueryObj($check_query);

        if (!$check_result) {

            // Insert state query with status 'Active'
            $insert_query = "
                INSERT INTO state (company_id, country_id, state_name, status) 
                VALUES ('$company_id', '$country_id', '$state_name', 'Active')
            ";

            $insert_id = $ai_db->aiQuery($insert_query);

            if ($insert_id) {
                $response['status'] = 'success';
                $response['state_id'] = $insert_id;
                $response['state_name'] = $state_name;
                $response['message'] = 'State added successfully!';
            } else {
                $response['message'] = 'Failed to insert into database.';
            }
        } else {
            $response['message'] = 'State already exists.';
        }
    } else {
        $response['message'] = 'All fields are required.';
    }
} else {
    $response['message'] = 'Invalid request.';
}

// Return JSON response
echo json_encode($response);
