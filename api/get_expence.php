<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $company_id = trim($_POST['company_id']);

    if (empty($company_id)) {
        $response['message'] = 'Expense Category id is required';
        goto gotoExit;
    }

    $query = "SELECT * FROM `team_expense` where company_name ='" . $company_id . "' AND status = 'Active' AND is_deleted='No' ORDER BY `id` DESC";
    $row = $ai_db->aiGetQuery($query);

    $url_company = $ai_core->aiGetValue("company", "app_main_url", "id", $company_id);
    $arr = [];
    if (count($row) > 0) {
        foreach ($row as $mcrow) {

            $start_km = isset($mcrow['start_km']) ? floatval($mcrow['start_km']) : 0;
            $stop_km = isset($mcrow['stop_km']) ? floatval($mcrow['stop_km']) : 0;

            $distance = $stop_km - $start_km;

            if (!empty($mcrow['image'])) {
                $image_url = $url_company . '/uploads/expence/' . $mcrow['image'];
            } else {
                $image_url = '';
            }

            $arr[] = array(
                'id' => $mcrow['id'],
                'exp_category_name' => $ai_core->aiGetValue("expence_category", "expense_category_name", "id", $mcrow['exp_category']),
                "exp_category" => $mcrow['exp_category'],
                "exp_sub_category" => $mcrow['exp_sub_category'],
                "exp_sub_category_name" => $ai_core->aiGetValue("expense_sub_category", "expense_sub_category_name", "id", $mcrow['exp_sub_category']),
                "total_km" => $distance,
                "exp_date" => date("d-m-Y", strtotime($mcrow['exp_date'])),
                "amount" => $mcrow['amount'],
                "pass_amount" => $mcrow['pass_amount'],
                "remark" => $mcrow['remark'],
                "expense_status" => $mcrow['expense_status'],
                "image" => $image_url,
            );
        }
        $response['statusCode'] = "200";
        $response['get_expence'] = $arr;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No record available";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
