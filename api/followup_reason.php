<?php
include('../root/config.php');
$response = array();
$response['statusCode'] = '400';


try {
    $id = trim($_POST['id']);
    $company_id = trim($_POST['company_id']);
    $login_id = trim($_POST['login_id']);
    $response_remark = trim($_POST['response']);
    $response_datetime = $_POST['response_datetime'];
    $followup_action = trim($_POST['followup_action']);
    $status = trim($_REQUEST['status']);

    if (empty($id)) {
        $response['message'] = 'Inquiry ID is required';
        goto gotoExit;
    }

    if (empty($login_id)) {
        $response['message'] = 'Type is required';
        goto gotoExit;
    }

    if (empty($response_remark)) {
        $response['message'] = 'Response Remark is required';
        goto gotoExit;
    }

    if (empty($response_datetime)) {
        $response['message'] = 'Response Date and Time is required';
        goto gotoExit;
    }

    if (empty($followup_action)) {
        $response['message'] = 'follow up action is required';
        goto gotoExit;
    }

    if (empty($company_id)) {
        $response['message'] = 'Company ID is required';
        goto gotoExit;
    }

    if (empty($status)) {
        $response['message'] = 'status is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $query = "UPDATE followup SET
        status = '" . $status . "',
        response = '" . $response_remark . "',
        response_datetime = '" . $response_datetime . "',
        followup_action = '" . $followup_action . "',
        updated_at = '" . date('Y-m-d H:i:s') . "'
        WHERE id = '" . $id . "'";
    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "follow up reason updated successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
