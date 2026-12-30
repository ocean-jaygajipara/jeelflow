<?php
include('../root/config.php');
include('apifunctions.php');
include('../helpers/Helper.php');
$response = array();
$response['statusCode'] = '400';
try {
    $login_id = trim($_POST['login_id']);
    $company_id = trim($_POST['company_id']);
    $person_name    = trim($_POST['person_name']);
    $date_of_visit    =  date("Y-m-d H:i:s");
    $remark = trim($_POST['remark']);
    $customer_id = trim($_POST['customer_id']);
    $latitude = trim($_POST['latitude']);
    $longitude = trim($_POST['longitude']);
    $ip_address = trim($_POST['ip_address']);
    $visit_location = trim($_POST['visit_location']);
    $visit_status = trim($_POST['visit_status']);
    $no_of_per_day_order = trim($_POST['no_of_per_day_order']);
    $payment_collection = trim($_POST['payment_collection']);


    if (empty($customer_id)) {
        $response['message'] = 'Customer id is required';
        goto gotoExit;
    }

    $customerExist = $ai_db->aiGetQueryObj("SELECT * FROM customer WHERE id = $customer_id LIMIT 1");

    if (!$customerExist[0]->id) {
        $response['message'] = 'This customer does not exist.';
        goto gotoExit;
    }

    if (empty($login_id)) {
        $response['message'] = 'Login id is required';
        goto gotoExit;
    }
    $teamExist = $ai_db->aiGetQueryObj("SELECT * FROM team_person WHERE id = $login_id LIMIT 1");

    if (!$teamExist[0]->id) {
        $response['message'] = 'This team does not exist.';
        goto gotoExit;
    }

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($person_name)) {
        $response['message'] = 'Person name is required';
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

    if (empty($ip_address)) {
        $response['message'] = 'IP address is required';
        goto gotoExit;
    }

    if (empty($visit_location)) {
        $response['message'] = 'Visit location is required';
        goto gotoExit;
    }

    if (empty($visit_status)) {
        $response['message'] = 'Visit status is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $visit_no = '';

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/customer_visit/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $imageName = uploadImage($uploadDir, $_FILES, $path);
    } else {
        $response['message'] = 'Image is required';
        goto gotoExit;
    }


    $queryToken = "SELECT visit_no FROM customer_visit ORDER BY id DESC LIMIT 1";
    $rowToken = $ai_db->aiGetQueryObj($queryToken);

    if (count($rowToken) > 0) {
        $lastCode = $rowToken[0]->visit_no;
        $num = intval(substr($lastCode, 5));
        $num++;
    } else {
        $num = 1;
    }
    $visit_no = "VISIT" . str_pad($num, 2, "0", STR_PAD_LEFT);

    $query = "INSERT INTO customer_visit SET 
        company_id = '$company_id',
        team_id = '" . $login_id . "',
        person_name='" . $person_name . "',
        created_from='App',
        remark='" . $remark . "',
        customer_id='" . $customer_id . "',
        image='" . $imageName . "',
        latitude='" . $latitude . "',
        longitude='" . $longitude . "',
        visit_location='" . $visit_location . "',
        date_of_visit='" . $date_of_visit . "',
        visit_status='" . $visit_status . "',
        ip_address='" . $ip_address . "',
        visit_no='" . $visit_no . "',
        no_of_per_day_order='" . $no_of_per_day_order . "',
        payment_collection='" . $payment_collection . "'";

    $ai_db->aiQuery($query);

    $last_id = $ai_db->aiLastInsert();

    $current_datetime = (isset($_POST['current_datetime']) && !empty($_POST['current_datetime'])) ? $_POST['current_datetime'] : null;

    $add_sale_tracking_array = [
        'type' => '9',
        'type_reference_id' => $last_id,
        'latitude' => $latitude,
        'longitude' => $longitude,
        'app_address' => $visit_location,
        'current_datetime' => $current_datetime,
        'created_by_id' => $login_id,
        'created_by_type' => 'TEAM',
        'created_at' => $created_at
    ];

    $helper = new Helper();
    $helper->add_sale_executive_tracking($ai_db, $add_sale_tracking_array);

    $response['statusCode'] = "200";
    $response['message'] = "Customer visit added successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
