<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $headers = getallheaders();

    $company_id = trim($_POST['company_id']);
    $person_login_id = trim($_POST['person_login_id']);
    $exp_category = trim($_POST['exp_category']);
    $exp_sub_category = trim($_POST['exp_sub_category']);
    $amount = trim($_POST['amount']);
    $exp_date = date('Y-m-d');
    $remark = trim($_POST['remark']);

    $select_type = trim($_POST['select_type']);

    $start_km = trim($_POST['start_km']);
    $stop_km = trim($_POST['stop_km']);

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($person_login_id)) {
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

    if ($select_type == 'kilometer') {
        if (empty($start_km)) {
            $response['message'] = 'Start Km. is required';
            goto gotoExit;
        }

        if (empty($stop_km)) {
            $response['message'] = 'Stop Km. is required';
            goto gotoExit;
        }
    } elseif ($select_type == 'general') {
        $new_amount = $amount;
    } else {
        $new_amount = $amount;
    }

    if (empty($amount)) {
        $response['message'] = 'Amount is required';
        goto gotoExit;
    }
    // validation
    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $personLoginExist = $ai_db->aiGetQueryObj("SELECT * FROM team_person WHERE id = $person_login_id LIMIT 1");

    if (!$personLoginExist[0]->id) {
        $response['message'] = 'This person login does not exist.';
        goto gotoExit;
    }

    // validation

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/expence/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $imageName = uploadImage($uploadDir, $_FILES, $path);
    } else {
        $response['statusCode'] = '400';
        $response['message'] = 'Image is required';
        echo json_encode($response);
        exit;
    }

    if (empty($select_type)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Expence Type is required';
        echo json_encode($response);
        exit;
    } else {
        $sql = "Select * from expense_sub_category where id = '" . $exp_sub_category . "' LIMIT 1";
        $row = $ai_db->aiGetQueryObj($sql);

        if ($select_type == "general") {
            $min_value = $row[0]->min_value;
            $max_value = $row[0]->max_value;

            if ($min_value <= $amount && $max_value >= $amount) {
                $new_amount = $amount;
            } else {
                $response['statusCode'] = '400';
                $response['message'] = 'Invalid amount. Please enter a value between RS.' . $min_value . ' and RS.' . $max_value . '.';
                echo json_encode($response);
                exit;
            }
        } else if ($select_type == "kilometer") {
            $km_value = $row[0]->km_value;

            $distance = $stop_km - $start_km;

            $new_amount = $distance * $km_value;
        } else {
        }
    }
    $query = "INSERT INTO team_expense SET 
                company_name = '" . $company_id . "',
                sales_person = '" . $person_login_id . "',
                exp_category = '" . $exp_category . "',
                exp_sub_category = '" . $exp_sub_category . "',
                amount = '" . $new_amount . "',
                exp_date = '" . $exp_date . "',
                remark = '" . $remark . "',
                image = '" . $imageName . "',
                last_update = '" . date('Y-m-d H:i:s') . "'";
    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Record added successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
