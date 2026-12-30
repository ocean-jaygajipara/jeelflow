<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

try {
    $headers = getallheaders();

    $id = trim($_POST['id']);
    $stop_km = trim($_POST['stop_km']);
    $stop_date_time = date("Y-m-d H:m:s");
    $status = "Deactive";

    if (empty($id)) {
        $response['message'] = 'Id is required';
        goto gotoExit;
    }

    if (empty($stop_km)) {
        $response['message'] = 'Satart Km. is required';
        goto gotoExit;
    }

    $stop_image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $currentYear = date("Y");
        $currentMonth = strtolower(date("F"));
        $uploadDir = "../uploads/expence/{$currentYear}/{$currentMonth}/";
        $path = "{$currentYear}/{$currentMonth}/";
        $stop_image = uploadImage($uploadDir, $_FILES, $path);
    } else {
        $response['message'] = 'Stop Image is required';
        goto gotoExit;
    }

    $query = "UPDATE expence_travel_bike_and_car SET 
                stop_km = '" . $stop_km . "',
                stop_date_time = '" . $stop_date_time . "',
                stop_image = '" . $stop_image . "',
                status = '" . $status . "'";
    $row_edit = $ai_db->aiQuery($query);

    if ($row_edit == true) {
        $qry = "SELECT * FROM expence_travel_bike_and_car WHERE id='" . $id . "'";
        $row = $ai_db->aiGetQuery($qry);

        $new_exp_sub_category = $row[0]['exp_sub_category'];

        $sql = "Select * from expense_sub_category where id = '" . $new_exp_sub_category  . "'";
        $row_km = $ai_db->aiGetQuery($sql);

        $km_value = $row_km[0]['km_value'];

        $distance = $row[0]['stop_km'] - $row[0]['start_km'];

        $new_amount = $distance * $km_value;

        $add_query = "INSERT INTO team_expense SET 
                company_name = '" . $row[0]['company_id'] . "',
                sales_person = '" . $row[0]['sales_person_id'] . "',
                exp_category = '" . $row[0]['exp_category'] . "',
                exp_sub_category = '" . $row[0]['exp_sub_category'] . "',
                travel_temp_id = '" . $id . "',
                amount = '" . $new_amount . "',
                start_km = '" . $row[0]['start_km'] . "',
                stop_km = '" . $row[0]['stop_km'] . "',
                exp_date = '" . date("Y-m-d") . "',
                last_update = '" . date('Y-m-d H:i:s') . "'";
        $ai_db->aiQuery($add_query);
    }


    $response['statusCode'] = "200";
    $response['message'] = "Record Updated successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
