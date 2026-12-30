<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

try {
    $headers = getallheaders();

    $company_id = trim($_POST['company_id']);
    $hr_id = trim($_POST['hr_id']);
    $formdate = $_POST['formdate'];
    $todate = $_POST['todate'];
    $requestleaveforhalfday = trim($_POST['requestleaveforhalfday']);
    $leavetype = trim($_POST['leavetype']);

    $reason = trim($_POST['reason']);


    $select_type = trim($_POST['select_type']);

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

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");
    // validation
    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $hrExist = $ai_db->aiGetQueryObj("SELECT * FROM team_person WHERE id = $hr_id LIMIT 1");
    if (!$hrExist[0]->id) {
        $response['message'] = 'This HR person does not exist.';
        goto gotoExit;
    }

    // validation End

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/leave/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $imageName = uploadImage($uploadDir, $_FILES, $path);
    }

    $duplicateCheckQuery = "SELECT * FROM leave_application 
    WHERE company_id = '$company_id' 
    AND  hr_id = '$hr_id'
    AND (('$formdate' BETWEEN formdate AND todate) 
            OR ('$todate' BETWEEN formdate AND todate) 
            OR (formdate BETWEEN '$formdate' AND '$todate') 
            OR (todate BETWEEN '$formdate' AND '$todate'))";
    $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

    if (count($duplicateResult) > 0) {
        $response['statusCode'] = "400";
        $response['message'] = "This salesperson already has an entry within the selected date range!";
    } else {
        $query = "INSERT INTO leave_application SET
                company_id = '" . $company_id . "',
                hr_id = '" . $hr_id . "',
                formdate = '" . $formdate . "',
                todate = '" . $todate . "',
                requestleaveforhalfday = '" . $requestleaveforhalfday . "',
                leavetype = '" . $leavetype . "',
                reason = '" . $reason . "',
                image = '" . $imageName . "',
                last_update = '" . date('Y-m-d H:i:s') . "'
                ";
        $ai_db->aiQuery($query);
        $response['statusCode'] = "200";
        $response['message'] = "Record added successfully";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
