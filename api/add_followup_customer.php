<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();


try {
    $headers = getallheaders();

    $company_id = trim($_POST['company_id']);
    $customer_id = trim($_POST['customer_id']);
    $inquiry_id = trim($_POST['inquiry_id']);
    $followup_reminder_date = trim($_POST['followup_reminder_date']);
    $assign_to_id = trim($_POST['assign_to_id']);
    $followup_through = trim($_POST['followup_through']);
    $status = trim($_POST['status']);
    $remark = trim($_POST['remark']);
    $followup_response = trim($_POST['response']);
    $response_datetime = trim($_POST['response_datetime']);
    $followup_action = trim($_POST['followup_action']);
    $created_by_id = trim($_POST['created_by_id']);
    $created_by = trim($_POST['created_by']);
    $created_from = trim($_POST['created_from']);

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company ID is required';
        echo json_encode($response);
        exit;
    }

    if (empty($customer_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Customer ID is required';
        echo json_encode($response);
        exit;
    }

    if (empty($followup_reminder_date)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Followup reminder date is required';
        echo json_encode($response);
        exit;
    }
    if (empty($inquiry_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Inquiry ID is required';
        echo json_encode($response);
        exit;
    }
    if (empty($assign_to_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Assign To ID is required';
        echo json_encode($response);
        exit;
    }
    if (empty($created_by_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Created by id is required';
        echo json_encode($response);
        exit;
    }

    // validation

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }
    $customerExist = $ai_db->aiGetQueryObj("SELECT * FROM customer WHERE id = $customer_id LIMIT 1");
    if (!$customerExist[0]->id) {
        $response['message'] = 'This customer does not exist.';
        goto gotoExit;
    }

    $inquiryExist = $ai_db->aiGetQueryObj("SELECT * FROM inquiry WHERE id = $inquiry_id LIMIT 1");
    if (!$inquiryExist[0]->id) {
        $response['message'] = 'This inquiry does not exist.';
        goto gotoExit;
    }

    $assignToExist = $ai_db->aiGetQueryObj("SELECT * FROM team_person WHERE id = $assign_to_id LIMIT 1");
    if (!$assignToExist[0]->id) {
        $response['message'] = 'The assigned person does not exist.';
        goto gotoExit;
    }

    $createdByExist = $ai_db->aiGetQueryObj("SELECT * FROM team_person WHERE id = $created_by_id LIMIT 1");
    if (!$createdByExist[0]->id) {
        $response['message'] = 'The creator does not exist.';
        goto gotoExit;
    }

    // validation End 

    // Set timestamps
    $created_at = date('Y-m-d H:i:s');
    $updated_at = $created_at;
    $is_deleted = 0;

    $query = "INSERT INTO followup SET 
                company_id = '" . $company_id . "',
                customer_id = '" . $customer_id . "',
                inquiry_id = '" . $inquiry_id . "',
                followup_reminder_date = '" . $followup_reminder_date . "',
                assign_to_id = '" . $assign_to_id . "',
                followup_through = '" . $followup_through . "',
                status = '" . $status . "',
                remark = '" . $remark . "',
                response = '" . $followup_response . "',
                response_datetime = '" . $response_datetime . "',
                followup_action = '" . $followup_action . "',
                is_deleted = '" . $is_deleted . "',
                created_by_id = '" . $created_by_id . "',
                created_by = '" . $created_by . "',
                created_from = '" . $created_from . "',
                created_at = '" . $created_at . "',
                updated_at = '" . $updated_at . "'";

    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Followup record added successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
