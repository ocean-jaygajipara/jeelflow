<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $headers = getallheaders();

    $login_id = trim($_POST['login_id']);
    $company_id = trim($_POST['company_id']);
    $customer_id = trim($_POST['customer_id']);
    $inquiry_id = trim($_POST['inquiry_id']);
    // $followup_reminder_date = date("Y-m-d H:m:s", strtotime($_POST['followup_reminder_date']));
    $followup_reminder_date = $_POST['followup_reminder_date'];
    // echo $followup_reminder_date;
    // exit();
    $followup_through = trim($_POST['followup_through']);
    $status = trim($_POST['status']);
    $remark = trim($_POST['remark']);
    $created_by = trim($_POST['created_by']);
    $created_from = trim($_POST['created_from']);
    $follow_up_type = trim($_POST['follow_up_type']);

    // Basic validation
    if (empty($login_id)) {
        $response['message'] = 'Login ID is required';
        goto gotoExit;
    }
    if (empty($company_id)) {
        $response['message'] = 'Company ID is required';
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


    // validation
    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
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


    // validation

    // Set timestamps
    $created_at = date('Y-m-d H:i:s');
    $updated_at = $created_at;
    $is_deleted = 'No';

    $query = "INSERT INTO followup SET 
                company_id = '" . $company_id . "',
                customer_id = '" . $customer_id . "',
                inquiry_id = '" . $inquiry_id . "',
                assign_to_id = '" . $login_id . "',
                followup_reminder_date = '" . $followup_reminder_date . "',
                followup_through = '" . $followup_through . "',
                status = '" . $status . "',
                follow_up_type = '" . $follow_up_type . "',
                remark = '" . $remark . "',
                is_deleted = '" . $is_deleted . "',
                created_by_id = '" . $login_id . "',
                created_by = '" . $created_by . "',
                created_from = '" . $created_from . "',
                created_at = '" . $created_at . "',
                updated_at = '" . $updated_at . "'";
    $add_followup = $ai_db->aiQuery($query);

    if ($add_followup == true) {
        $query_inquiry = "UPDATE inquiry set
                first_followup_status_id = '" . $status . "'
                WHERE id = '" . $inquiry_id . "'";
        $ai_db->aiQuery($query_inquiry);
    }


    $response['statusCode'] = "200";
    $response['message'] = "Followup record added successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
