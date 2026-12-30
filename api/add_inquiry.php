<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $currentDate = date("Y-m-d h:i:s");
    $login_id = trim($_POST['login_id']);
    $company_id = trim($_POST['company_id']);
    $customer_type_id = trim($_POST['customer_type_id']);
    $inquiry_number = 'INQ' . date("YmdHis");
    $customer_name = trim($_POST['customer_name']);
    $contact_person_name = trim($_POST['contact_person_name']);
    $mobile_no = trim($_POST['mobile_no']);
    $email = trim($_POST['email']);
    $source_of_inquiry_id = trim($_POST['source_of_inquiry_id']);
    $first_followup_status_id = trim($_POST['first_followup_status_id']);
    $requirement_description = trim($_POST['requirement_description']);
    $customer_address = trim($_POST['customer_address']);
    $country_id = trim($_POST['country_id']);
    $state_id = trim($_POST['state_id']);
    $city_id = trim($_POST['city_id']);
    $route_id = trim($_POST['route_id']);
    $inquiry_created_by_id = trim($_POST['inquiry_created_by_id']);
    $inquiry_assigned_to_id = trim($_POST['inquiry_assigned_to_id']);
    $industry_type_id = trim($_POST['industry_type_id']);
    $type = trim($_POST['type']);
    $created_from = trim($_POST['created_from']);


    if (empty($login_id)) {
        $response['message'] = 'Login ID is required';
        goto gotoExit;
    }

    if (empty($company_id)) {
        $response['message'] = 'Company ID is required';
        goto gotoExit;
    }

    if (empty($customer_name)) {
        $response['message'] = 'Customer Name is required';
        goto gotoExit;
    }

    if (empty($contact_person_name)) {
        $response['message'] = 'Contact Person Name is required';
        goto gotoExit;
    }

    if (empty($mobile_no)) {
        $response['message'] = 'Mobile Number is required';
        goto gotoExit;
    }
    // validation


    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }
    $country = $ai_db->aiGetQueryObj("SELECT * FROM country WHERE id = $country_id LIMIT 1");
    if (!$country[0]->id) {
        $response['message'] = 'This country does not exist.';
        goto gotoExit;
    }

    $state = $ai_db->aiGetQueryObj("SELECT * FROM state WHERE id = $state_id LIMIT 1");
    if (!$state[0]->id) {
        $response['message'] = 'This state does not exist.';
        goto gotoExit;
    }

    $city = $ai_db->aiGetQueryObj("SELECT * FROM city WHERE id = $city_id LIMIT 1");
    if (!$city[0]->id) {
        $response['message'] = 'This city does not exist.';
        goto gotoExit;
    }

    $route = $ai_db->aiGetQueryObj("SELECT * FROM route WHERE id = $route_id LIMIT 1");
    if (!$route[0]->id) {
        $response['message'] = 'This route does not exist.';
        goto gotoExit;
    }

    $sourceOfInquiryExist = $ai_db->aiGetQueryObj("SELECT * FROM lead_source WHERE id = $source_of_inquiry_id LIMIT 1");
    if (!$sourceOfInquiryExist[0]->id) {
        $response['message'] = 'This source of inquiry does not exist.';
        goto gotoExit;
    }

    // Upload image if exists

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/Inquiry/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $imageName = uploadImage($uploadDir, $_FILES, $path);
    }


    $query = "INSERT INTO inquiry SET
    company_id = '" . $company_id . "',
    customer_type_id = '" . trim($_POST['customer_type_id']) . "',
    inquiry_number = '" . $inquiry_number . "', 
    customer_name = '" . $customer_name . "',
    person_name = '" . $contact_person_name . "',
    mobile = '" . $mobile_no . "',
    email = '" . trim($_POST['email']) . "',
    source_of_inquiry_id = '" . $source_of_inquiry_id . "',
    first_followup_status_id = '" . $first_followup_status_id . "',
    requirement_details = '" . $requirement_description . "',
    image = '" . $imageName . "',
    customer_address = '" . trim($_POST['customer_address']) . "',
    country_id = '" . trim($_POST['country_id']) . "',
    state_id = '" . trim($_POST['state_id']) . "',
    city_id = '" . trim($_POST['city_id']) . "',
    route_id = '" . trim($_POST['route_id']) . "',
    inquiry_created_by_id = '" . trim($_POST['inquiry_created_by_id']) . "',
    inquiry_assigned_to_id = '" . trim($_POST['inquiry_assigned_to_id']) . "',
    inquiry_status_id = '" . $ai_core->aiGetValue("followup_status", "id", "followup_status_name", "Generate") . "',
    type = '" . trim($_POST['type']) . "',
    created_from = '" . trim($_POST['created_from']) . "',
    latitude = '" . trim($_POST['latitude']) . "',
    longitude = '" . trim($_POST['longitude']) . "',
    inquiry_assigned_date = '" . $currentDate . "'
    ";

    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Inquiry added successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
