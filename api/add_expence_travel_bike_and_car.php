<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $headers = getallheaders();

    $company_id = trim($_POST['company_id']);
    $sales_person_id = trim($_POST['sales_person_id']);
    $exp_category = trim($_POST['exp_category']);
    $exp_sub_category = trim($_POST['exp_sub_category']);
    $start_km = trim($_POST['start_km']);
    $start_date_time = date("Y-m-d H:m:s");
    $expence_status = trim($_POST['expence_status']);
    $status = "Active";


    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($sales_person_id)) {
        $response['message'] = 'person Team id is required';
        goto gotoExit;
    }
    

    if (empty($exp_category)) {
        $response['message'] = 'expence category is required';
        goto gotoExit;
    }

    if (empty($exp_sub_category)) {
        $response['message'] = 'expence sub category is required';
        goto gotoExit;
    }

    if (empty($start_km)) {
        $response['message'] = 'Satart Km. is required';
        goto gotoExit;
    }

    if (empty($expence_status)) {
        $response['message'] = 'expence Status is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $salesPersonExist = $ai_db->aiGetQueryObj("SELECT * FROM team_person WHERE id = $sales_person_id LIMIT 1");

    if (!$salesPersonExist[0]->id) {
        $response['message'] = 'This sales person does not exist.';
        goto gotoExit;
    }

    $start_image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/expence/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $start_image = uploadImage($uploadDir, $_FILES, $path);
    } else {
        $response['statusCode'] = '400';
        $response['message'] = 'Start Image is required';
        echo json_encode($response);
        exit;
    }

    $query = "INSERT INTO expence_travel_bike_and_car SET 
                company_id = '" . $company_id . "',
                sales_person_id = '" . $sales_person_id . "',
                exp_category = '" . $exp_category . "',
                exp_sub_category = '" . $exp_sub_category . "',
                start_km = '" . $start_km . "',
                start_date_time = '" . $start_date_time . "',
                start_image = '" . $start_image . "',
                expence_status = '" . $expence_status . "',
                status = '" . $status . "'";
    $ai_db->aiQuery($query);

    $last_id = $ai_db->aiLastInsert();

    $response['statusCode'] = "200";
    $response['Last_add_id'] = $last_id;
    $response['message'] = "Record added successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
