<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

try {
    // Get company_id from POST
    $company_id = trim($_POST['company_id']);

    if (empty($company_id)) {

        $response['message'] = 'Company ID is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    // Query with company_id and is_deleted = 'No'
    $query = "SELECT *   FROM `team_person` WHERE is_deleted = 'No' AND company_id = '" . $company_id . "' ORDER BY id DESC";

    $rows = $ai_db->aiGetQuery($query);

    $team_person_data = [];

    if (count($rows) > 0) {
        foreach ($rows as $row) {
            $team_person_data[] = array(
                'id' => $row['id'],
                'company_id' => $row['company_id'],
                'team_person_type_name' => $row['team_person_type_name'],
                'parent_type' => $row['parent_type'],
                'mobile_no' => $row['mobile_no'],
                'employee_code' => $row['employee_code'],
                'username' => $row['username'],
                'password' => $row['password'],
                'min_working_start_time' => $row['min_working_start_time'],
                'max_working_start_time' => $row['max_working_start_time'],
                'working_end_time' => $row['working_end_time'],
                'address' => $row['address'],
                'country_id' => $row['country_id'],
                'state_id' => $row['state_id'],
                'city_id' => $row['city_id'],
                'route_id' => $row['route_id'],
                'email' => $row['email'],
                'birth_date' => date("d-m-Y", strtotime($row['birth_date'])),
                'designation_id' => $row['designation_id'],
                'role_id' => $row['role_id'],
                'app_version' => $row['app_version'],
                'status' => $row['status'],
                'is_deleted' => $row['is_deleted'],
                'created_at' => date("d-m-Y g:i A", strtotime($row['created_at'])),
                'updated_at' => date("d-m-Y g:i A", strtotime($row['updated_at'])),
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $team_person_data;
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
