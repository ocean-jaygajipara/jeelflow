<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

try {

    $company_id = trim($_POST['company_id']);
    $complain_category_id = trim($_POST['complain_category_id']);
    $complain_sub_category_id = trim($_POST['complain_sub_category_id']);


    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($complain_category_id)) {
        $response['message'] = 'Complain Category id is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $query = "SELECT complain.id, complain.source_of_complain, 
       complain.complain_category_id, complain_category.complain_category_name, 
       complain.complain_sub_category_id, complain_sub_category.complain_sub_category_name, 
       complain.customer_type_id, complain.company_id, company.company_name, 
       complain.customer_id, customer.customer_name, 
       complain.address, complain.remark, 
       complain.complain_create_by_id, created_by.team_person_type_name AS created_by_name, 
       complain.complain_assign_to_id, assigned_to.team_person_type_name AS assigned_to_name, 
       complain.date_of_complain, complain.image, complain.status, complain.is_deleted
FROM `complain`
LEFT JOIN `company` ON complain.company_id = company.id
LEFT JOIN `complain_category` ON complain.complain_category_id = complain_category.id
LEFT JOIN `complain_sub_category` ON complain.complain_sub_category_id = complain_sub_category.id
LEFT JOIN `customer` ON complain.customer_id = customer.id
LEFT JOIN `team_person` AS created_by ON complain.complain_create_by_id = created_by.id
LEFT JOIN `team_person` AS assigned_to ON complain.complain_assign_to_id = assigned_to.id
WHERE complain.company_id = '$company_id' 
  AND complain.status = 'Active'
  AND complain.is_deleted = 'No'  
ORDER BY complain.id DESC";
    

    $row = $ai_db->aiGetQuery($query);

    $complain_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $complain_data[] =  array(
                'id' => $mcrow['id'],
                'company_id' => $mcrow['company_id'],                
                'company_name' => $mcrow['company_name'],
                'source_of_complain' => $mcrow['source_of_complain'],
                'complain_category_id' => $mcrow['complain_category_id'],
                'complain_category_name' => $mcrow['complain_category_name'],
                'complain_sub_category_id' => $mcrow['complain_sub_category_id'],
                'complain_sub_category_name' => $mcrow['complain_sub_category_name'],                
                'remark' => $mcrow['remark'],
                'created_by_name' => $mcrow['created_by_name'],
                'assigned_to_name' => $mcrow['assigned_to_name'],
            );
        }
        $response['statusCode'] = "200";
        $response['data'] = $complain_data;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No Record Found";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
echo json_encode($response);
exit;
