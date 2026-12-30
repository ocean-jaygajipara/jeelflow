<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

try {
    $company_id = trim($_POST['company_id']);
    $login_id = trim($_POST['login_id']);

    if (empty($company_id)) {
        $response['message'] = 'Company ID is required';
        goto gotoExit;
    }

    if (empty($login_id)) {
        $response['message'] = 'login ID is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $rols_id = $ai_core->aiGetValue("team_person", "app_role_id", "id", $login_id);

    $rolsExist = $ai_db->aiGetQueryObj("SELECT * FROM company_role WHERE id = $rols_id LIMIT 1");
    if (!$rolsExist[0]->id) {
        $response['message'] = 'This Rols not exist.';
        goto gotoExit;
    }

    // Get inquiry data
    $query = "SELECT * FROM company_role_permission WHERE is_deleted = 'No' AND company_id = '" . $company_id . "' AND company_role_id='" . $rols_id . "' AND status='Active' ORDER BY id DESC";
    $rows = $ai_db->aiGetQuery($query);
    $role_permission_data = [];

    if (!empty($rows)) {
        foreach ($rows as $row) {

            $role_permission_data[] = array(
                'id' => $row['id'],
                'company_id' => $row['company_id'],
                'company_role_id' => $row['company_role_id'],
                'main_menu_id' => $ai_core->aiGetValue("main_menu", "name", "id", $row['main_menu_id']),
                'sub_menu_id' => $ai_core->aiGetValue("sub_menu", "name", "id", $row['sub_menu_id']),
                'view_flag' => $row['view_flag'],
                'insert_flag' => $row['insert_flag'],
                'update_flag' => $row['update_flag'],
                'delete_flag' => $row['delete_flag'],
                'print_flag' => $row['print_flag'],
                'excel_flag' => $row['excel_flag'],
                'approval_flag' => $row['approval_flag'],
                'all_data_flag' => $row['all_data_flag'],
                'personal_data_flag' => $row['personal_data_flag'],
                'chain_wise_flag' => $row['chain_wise_flag'],
            );
        }

        $response['statusCode'] = "200";
        $response['data'] = convertNullToEmptyString($role_permission_data);
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
