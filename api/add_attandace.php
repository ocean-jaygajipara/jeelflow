<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();


try {
    $company_id = trim($_POST['company_id']);
    $team_id = trim($_POST['team_id']);
    $latitude = trim($_POST['latitude']);
    $longitude = trim($_POST['longitude']);
    $address = trim($_POST['address']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);
    $inout_status = trim($_POST['inout_status']);
    $working_time = trim($_POST['working_time']);
    $auto_out_flag = trim($_POST['auto_out_flag']);
    $created_by = trim($_POST['created_by']);
    $created_by_type = trim($_POST['created_by_type']);
    $created_date = date('Y-m-d H:i:s');
    
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/attendance/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $image_path = uploadImage($uploadDir, $_FILES, $path);
    }

    // Basic validation
    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company ID is required';
        echo json_encode($response);
        exit;
    }

    if (empty($team_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Team ID is required';
        echo json_encode($response);
        exit;
    }

    if (empty($date)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Date is required';
        echo json_encode($response);
        exit;
    }

    if (empty($time)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Time is required';
        echo json_encode($response);
        exit;
    }

    if (empty($inout_status)) {
        $response['statusCode'] = '400';
        $response['message'] = 'In/Out status is required';
        echo json_encode($response);
        exit;
    }

    if (empty($created_by)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Created By is required';
        echo json_encode($response);
        exit;
    }

    if (empty($created_by_type)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Created By Type is required';
        echo json_encode($response);
        exit;
    }

    $query = "INSERT INTO attendance SET
        company_id = '$company_id',
        team_id = '$team_id',
        latitude = '$latitude',
        longitude = '$longitude',
        address = '$address',
        date = '$date',
        time = '$time',
        inout_status = '$inout_status',
        working_time = '$working_time',
        auto_out_flag = '$auto_out_flag',
        image_path = '$image_path',
        created_by = '$created_by',
        created_by_type = '$created_by_type',
        created_date = '$created_date'";

    $ai_db->aiQuery($query);

    $response['statusCode'] = '200';
    $response['message'] = 'Attendance recorded successfully';
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

echo json_encode($response);
