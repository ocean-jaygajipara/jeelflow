<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $headers = getallheaders();

    $eId = trim($_POST['id']);
    $login_id = trim($_POST['login_id']);
    $company_id = trim($_POST['company_id']);
    $customer_id = trim($_POST['customer_id']);
    $inquiry_id = trim($_POST['inquiry_id']);
    $followup_reminder_date = trim($_POST['followup_reminder_date']);
    $followup_through = trim($_POST['followup_through']);
    $status = trim($_POST['status']);
    $remark = trim($_POST['remark']);
    $followup_response = trim($_POST['response']);
    $response_datetime = trim($_POST['response_datetime']);
    $followup_action = trim($_POST['followup_action']);


    if (empty($eId)) {
        $response['message'] = 'Follow Up ID is required';
        goto gotoExit;
    }
    if (empty($login_id)) {
        $response['message'] = 'Login id is required';
        goto gotoExit;
    }

    if (empty($company_id)) {
        $response['message'] = 'Company ID is required';
        goto gotoExit;
    }
    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    if ((empty($customer_id) && empty($inquiry_id)) || (!empty($customer_id) && !empty($inquiry_id))) {
        $response['message'] = 'Either Customer ID or Inquiry ID must be filled, not both.';
        goto gotoExit;
    }

    if (empty($followup_reminder_date)) {
        $response['message'] = 'Followup reminder date is required';
        goto gotoExit;
    }

    if (!empty($customer_id)) {
        $customerExist = $ai_db->aiGetQueryObj("SELECT id FROM customer WHERE id = $customer_id LIMIT 1");
        if (empty($customerExist) || !$customerExist[0]->id) {
            $response['message'] = 'This customer does not exist.';
            goto gotoExit;
        }
    }

    if (!empty($inquiry_id)) {
        $inquiryExist = $ai_db->aiGetQueryObj("SELECT id FROM inquiry WHERE id = $inquiry_id LIMIT 1");
        if (empty($inquiryExist) || !$inquiryExist[0]->id) {
            $response['message'] = 'This inquiry does not exist.';
            goto gotoExit;
        }
    }

    $updated_at = $created_at;


    $query = "UPDATE followup SET ";
    $query .= " id = '" . $eId . "'";
    (isset($company_id)) ?  $query .= ", company_id = '" . $company_id . "'" : null;
    (isset($customer_id)) ?  $query .= ", customer_id = '" . $customer_id . "'" : null;
    (isset($inquiry_id)) ?  $query .= ", inquiry_id = '" . $inquiry_id . "'" : null;
    (isset($followup_reminder_date)) ?  $query .= ", followup_reminder_date = '" . $followup_reminder_date . "'" : null;
    (isset($followup_through)) ?  $query .= ", followup_through = '" . $followup_through . "'" : null;
    (isset($status)) ?  $query .= ", status = '" . $status . "'" : null;
    (isset($remark)) ?  $query .= ", remark = '" . $remark . "'" : null;
    (isset($response)) ?  $query .= ", response = '" . $response . "'" : null;
    (isset($response_datetime)) ?  $query .= ", response_datetime = '" . $response_datetime . "'" : null;
    (isset($followup_action)) ?  $query .= ", followup_action = '" . $followup_action . "'" : null;
    (isset($updated_at)) ?  $query .= ", updated_at = '" . $updated_at . "'" : null;
    $query .= " WHERE id = '" . $eId . "'";

    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Followup record update successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
