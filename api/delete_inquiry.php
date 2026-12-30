<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


try {
    $id = trim($_POST['id']);
    $login_id = trim($_POST['login_id']);
    $company_id = trim($_POST['company_id']);

    if (empty($id)) {
        $response['message'] = 'id is required';
        goto gotoExit;
    }
    if (empty($login_id)) {
        $response['message'] = 'Login ID is required';
        goto gotoExit;
    }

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

    $exists = $ai_core->aiGetValue("inquiry", "id", "id", $id);
    if(!$exists){
        $response['message'] = 'Data not found';
        goto gotoExit;
    }
    
    $query = "UPDATE inquiry SET 
        is_deleted = 'Yes',
        updated_at = '" . date('Y-m-d H:i:s') . "'
        WHERE id = '" . $id . "'";

    $ai_db->aiQuery($query);

    $response['statusCode'] = "200";
    $response['message'] = "Inquiry record deleted successfully";
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
