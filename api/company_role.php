<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = "400";
$response['message'] = "Something want to wrong";
$response['data'] = [];

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {
    $company_id = (isset($_REQUEST['company_id']) && !empty($_REQUEST['company_id'])) ? $_REQUEST['company_id'] : null;

    if (!$company_id) {
        $response['statusCode'] = "400";
        $response['message'] = "No company id found";
        goto returnResponse;
    }

    $parentRoleId = $recordCompanyRole['parent_id'];

    if (!empty($parentRoleId)) {
        $parentRoleExist = $ai_db->aiGetQueryObj("SELECT * FROM company_role WHERE id = $parentRoleId LIMIT 1");
        if (!$parentRoleExist[0]->id) {
            $response['message'] = 'The parent role does not exist.';
            goto gotoExit;
        }
    }

    $query = "SELECT *  FROM `company_role` WHERE company_id = '" . $company_id . "' AND status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "' ORDER BY id DESC";
    $fetchCompany = $ai_db->aiGetQuery($query);


    $companyRoleData = [];

    if (count($fetchCompany) > 0) {
        foreach ($fetchCompany as $recordCompanyRole) {
            $companyRoleData[] =  array(
                'id' => $recordCompanyRole['id'],
                'company_id' => $recordCompanyRole['company_id'],
                'parent_id' => $recordCompanyRole['parent_id'],
                'name' => $recordCompanyRole['name'],
            );
        }
        $response['statusCode'] = "200";
        $response['message'] = "Company wise role list";
        $response['data'] = $companyRoleData;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No company found for selected countries";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
returnResponse:
gotoExit:
echo json_encode($response);
exit();
