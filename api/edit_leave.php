<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    // $headers = getallheaders();

    $id = trim($_POST['id']);
    $company_id = trim($_POST['company_id']);
    $hr_id = trim($_POST['hr_id']);
    $formdate = $_POST['formdate'];
    $todate = $_POST['todate'];
    $requestleaveforhalfday = trim($_POST['requestleaveforhalfday']);
    $leavetype = trim($_POST['leavetype']);

    $reason = trim($_POST['reason']);


    $select_type = trim($_POST['select_type']);

    if (empty($id)) {
        $response['message'] = 'id is required';
        goto gotoExit;
    }

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($hr_id)) {
        $response['message'] = 'Team Person id is required';
        goto gotoExit;
    }
    if (empty($formdate)) {
        $response['message'] = 'From Date id is required';
        goto gotoExit;
    }
    if (empty($todate)) {
        $response['message'] = 'To Date id is required';
        goto gotoExit;
    }
    if (empty($requestleaveforhalfday)) {
        $response['message'] = 'Half day or Full Day is required';
        goto gotoExit;
    }
    if (empty($leavetype)) {
        $response['message'] = 'Leave Type  is required';
        goto gotoExit;
    }
    if (empty($reason)) {
        $response['message'] = 'Reason  is required';
        goto gotoExit;
    }

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/leave/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $imageName = uploadImage($uploadDir, $_FILES, $path);
    }
    /*else {
        $response['message'] = 'Image is required';
        echo json_encode($response);
        exit;
    }*/



    $query = "UPDATE leave_application SET
    company_id = '" . $company_id . "',
    hr_id = '" . $hr_id . "',
    formdate = '" . $formdate . "',
    todate = '" . $todate . "',
    requestleaveforhalfday = '" . $requestleaveforhalfday . "',
    leavetype = '" . $leavetype . "',
    reason = '" . $reason . "'";
    if ($imageName != '') {
        $query .=  ", image = '" . $imageName . "'";
    }
    $query .= ", last_update = '" . date('Y-m-d H:i:s') . "'
    WHERE id = '" . $id . "'";
    
    $updateResponse = $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Record Update successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
