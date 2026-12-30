<?php
include('../root/config.php');
include('apifunctions.php');
include('../helpers/Helper.php');
$response = array();
$response['statusCode'] = '400';
try {

    $company_id = trim($_POST['company_id']);
    $login_id = trim($_POST['login_id']);
    // $team_id = trim($_POST['team_id']);
    $latitude = trim($_POST['latitude']);
    $longitude = trim($_POST['longitude']);
    $address = trim($_POST['address']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);

    if (empty($login_id)) {
        $response['message'] = 'Login id is required';
        goto gotoExit;
    }

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($latitude)) {
        $response['message'] = 'Latitude is required';
        goto gotoExit;
    }

    if (empty($longitude)) {
        $response['message'] = 'Longitude is required';
        goto gotoExit;
    }

    if (empty($address)) {
        $response['message'] = 'Address is required';
        goto gotoExit;
    }

    if (empty($date)) {
        $response['message'] = 'Date is required';
        goto gotoExit;
    }

    if (empty($time)) {
        $response['message'] = 'Time is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/attendance/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $imageName = uploadImage($uploadDir, $_FILES, $path);
    } else {
        $response['message'] = 'Image is required';
        goto gotoExit;
    }

    $sqlTeam = "Select * from team_person where id = '" . $login_id . "' LIMIT 1";
    $rowTeam = $ai_db->aiGetQueryObj($sqlTeam);

    if (count($rowTeam) == 0) {
        $response['message'] = 'Team id is invalid';
        goto gotoExit;
    } else {
        $min_working_start_time = $rowTeam[0]->min_working_start_time;
        $max_working_start_time = $rowTeam[0]->max_working_start_time;

        if ($time < $min_working_start_time || $time > $max_working_start_time) {
            $response['message'] = "Invalid time. Please ensure the time is within working hours ({$min_working_start_time} to {$max_working_start_time}).";
            echo json_encode($response);
            exit;
        }
    }

    $query = "INSERT INTO attendance SET 
                company_id = '" . $company_id . "',
                team_id = '" . $login_id . "',
                latitude = '" . $latitude . "',
                longitude = '" . $longitude . "',
                address = '" . $address . "',
                date = '" . $date . "',
                time = '" . $time . "',
                created_by = '" . $login_id . "',
                inout_status = 'In',
                is_deleted = 'No',
                created_by_type = 'hr-team',
                created_date = '" . date('Y-m-d H:i:s') . "',
                image_path = '" . $imageName . "'
    ";
    $ai_db->aiQuery($query);

    $last_id = $ai_db->aiLastInsert();

    $current_datetime = (isset($_POST['current_datetime']) && !empty($_POST['current_datetime'])) ? $_POST['current_datetime'] : null;

    $add_sale_tracking_array = [
        'type' => '3',
        'type_reference_id' => $last_id,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'app_address' => $address,
        'current_datetime' => $current_datetime,
        'created_by_id' => $login_id,
        'created_by_type' => 'TEAM',
        'created_at' => date('Y-m-d H:i:s')
    ];

    $helper = new Helper();
    $helper->add_sale_executive_tracking($ai_db, $add_sale_tracking_array);

    $response['statusCode'] = "200";
    $response['message'] = "Record added successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
