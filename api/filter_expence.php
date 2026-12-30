<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    $expense_category_id = trim($_POST['expense_category_id']);
    $expense_sub_category_id = trim($_POST['expense_sub_category_id']);
    $form_date = !empty($_POST['form_date']) ? date("Y-m-d", strtotime($_POST['form_date'])) : '';
    $to_date = !empty($_POST['to_date']) ? date("Y-m-d", strtotime($_POST['to_date'])) : '';

    $whereClauses = [];

    if (!empty($expense_category_id) && !empty($expense_sub_category_id)) {
        $whereClauses[] = "(exp_category = '" . $expense_category_id . "' OR exp_sub_category = '" . $expense_sub_category_id . "')";
    }

    if (!empty($form_date) && !empty($to_date)) {
        $whereClauses[] = "exp_date BETWEEN '" . $form_date . "' AND '" . $to_date . "'";
    }

    $whereClauses[] = "status = 'Active'";
    $whereClauses[] = "is_deleted = 'No'";

    $where = implode(" AND ", $whereClauses);

    $query = "SELECT * FROM team_expense WHERE $where ORDER BY `id` DESC";
    $row = $ai_db->aiGetQuery($query);

    if (count($row) > 0) {
        $arr = [];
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
                "exp_category" => $mcrow['exp_category'],
                "exp_sub_category" => $mcrow['exp_sub_category'],
                "total_km" => $distance,
                "exp_date" => $mcrow['exp_date'],
                "amount" => $mcrow['amount'],
                "pass_amount" => $mcrow['pass_amount'],
                "remark" => $mcrow['remark'],
                "image" => $image_url,
            );
        }
        $response['statusCode'] = "200";
        $response['get_expence_sub_category_type'] = $arr;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No record available";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
echo json_encode($response);
