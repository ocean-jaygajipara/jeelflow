<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

try {
    $company_id = trim($_POST['company_id']);
    $login_id = trim($_POST['login_id']);

    $customer_type = trim($_POST['customer_type']);
    $customer_name = trim($_POST['customer_name']);
    $contact_person_name = trim($_POST['contact_person_name']);
    $mobile_no = trim($_POST['mobile_no']);
    $whatsapp_no = trim($_POST['whatsapp_no']);
    $address_line1 = trim($_POST['address_line1']);
    $country_id = trim($_POST['country_id']);
    $state_id = trim($_POST['state_id']);
    $city_id = trim($_POST['city_id']);
    $route_id = trim($_POST['route_id']);
    $shipping_address = trim($_POST['shipping_address']);
    $billing_address     = trim($_POST['billing_address']);
    $zone_id = trim($_POST['zone_id']);
    $pincode = trim($_POST['pincode']);
    $email = $_POST['email'];
    $cc_email = $_POST['cc_email'];
    $gst_number = trim($_POST['gst_number']);
    $pricelist_id = trim($_POST['pricelist_id']);
    $type_of_industry_id = trim($_POST['type_of_industry_id']);
    $company_type_id = trim($_POST['company_type_id']);
    $pan_number = trim($_POST['pan_number']);
    $cash_discount = trim($_POST['cash_discount']);
    $additional_discount = trim($_POST['additional_discount']);
    $birth_date = !empty($_POST['birth_date']) ? date("Y-m-d", strtotime($_POST['birth_date'])) : '';
    $other = trim($_POST['other']);

    $latitude = trim($_POST['latitude']);
    $longitude = trim($_POST['longitude']);

    if (empty($login_id)) {
        $response['message'] = 'Login id is required';
        goto gotoExit;
    }

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($customer_name)) {
        $response['message'] = 'Customer Name is required';
        goto gotoExit;
    }


    if (empty($contact_person_name)) {
        $response['message'] = 'Contact Person is required';
        goto gotoExit;
    }

    if (empty($mobile_no)) {
        $response['message'] = 'Mobile Number is required';
        goto gotoExit;
    }

    if (empty($address_line1)) {
        $response['message'] = 'Address is required';
        goto gotoExit;
    }

    // validation start 
    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $teamPerson = $ai_db->aiGetQueryObj("SELECT * FROM team_person WHERE id = $login_id LIMIT 1");
    if (!$teamPerson[0]->id) {
        $response['message'] = 'This login id does not exist.';
        goto gotoExit;
    }

    // validation End 


    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/customers/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $imageName = uploadImage($uploadDir, $_FILES, $path);
    }

    $qry_client = "SELECT client_code FROM customer WHERE client_code IS NOT NULL AND client_code != '' ORDER BY id DESC LIMIT 1";
    $client_rows = $ai_db->aiGetQueryObj($qry_client);

    if (count($client_rows) > 0) {
        $last_code = $client_rows[0]->client_code;
        preg_match('/\d+/', $last_code, $matches);
        $next_number = isset($matches[0]) ? intval($matches[0]) + 1 : 1;
    } else {
        $next_number = 1;
    }

    $generated_client_code = "CL-" . str_pad($next_number, 4, '0', STR_PAD_LEFT);


    $query = "INSERT INTO customer SET
    company_id = '" . $company_id . "',
    customer_type = '" . $customer_type . "',
    customer_name = '" . $customer_name . "',
    client_code = '" . $generated_client_code . "',
    contact_person_name = '" . $contact_person_name . "',
    mobile_no = '" . $mobile_no . "',
    whatsapp_no = '" . $whatsapp_no . "',
    address_line1 = '" . $address_line1 . "',
    country_id = '" . $country_id . "',
    state_id = '" . $state_id . "',
    city_id = '" . $city_id . "',
    route_id = '" . $route_id . "',
    shipping_address = '" . $shipping_address . "',
    billing_address = '" . $billing_address . "',
    zone_id = '" . $zone_id . "',
    pincode = '" . $pincode . "',
    email = '" . $email . "',
    cc_email = '" . $cc_email . "',
    gst_number = '" . $gst_number . "',
    pricelist_id = '" . $pricelist_id . "',
    type_of_industry_id = '" . $type_of_industry_id . "',
    company_type_id = '" . $company_type_id . "',
    team_person_id = '" . $login_id . "',
    pan_number = '" . $pan_number . "',
    cash_discount = '" . $cash_discount . "',
    additional_discount = '" . $additional_discount . "',
    birth_date = '" . $birth_date . "',
    other = '" . $other . "',
    latitude = '" . $latitude . "',
    longitude = '" . $longitude . "',
    image = '" . $imageName . "',
    created_by = '" . $login_id . "',
    updated_at = '" . date('Y-m-d H:i:s') . "'";

    $ai_db->aiQuery($query);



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
