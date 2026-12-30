<?php 

include('../root/config.php');
$response = array();
$response['statusCode'] = "400";
$response['message'] = "Invalid request";
$response['statusCode'] = "400";

try {
    $company_id = (isset($_REQUEST['company_id']) && !empty($_REQUEST['company_id'])) ? $_REQUEST['company_id'] : null;

    if (!$company_id) {
        $response['message'] = "No company id found";
        goto returnResponse;
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }
    $query = "SELECT *  FROM `team_person` WHERE company_id = '" . $company_id . "' AND status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "' ORDER BY id ASC";
    $fetchTeamPerson = $ai_db->aiGetQuery($query);
    
    $teamPersonData = [];

    if (count($fetchTeamPerson) > 0) {
        foreach ($fetchTeamPerson as $recordTeamPerson) {
            $teamPersonData[] =  array(
                'id' => $recordTeamPerson['id'],
                'company_id' => $recordTeamPerson['company_id'],
                'name' => $recordTeamPerson['team_person_type_name'],
            );
        }
        $response['statusCode'] = "200";
        $response['message'] = "Team person list";
        $response['data'] = $teamPersonData;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No team person found for selected company";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}
gotoExit:
returnResponse:
echo json_encode($response);
exit;
?>