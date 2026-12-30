<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$action = $_REQUEST['action'] ?? '';

// Get customer by company and customer type
if ($action == 'get_customer_by_company_and_customer_type') {

    try {

        $company_id = trim($_POST['company_id']);
        $customer_type = trim($_POST['customer_type']);


        if (empty($company_id)) {
            $response['message'] = 'Company id is required';
            goto gotoExit;
        }

        if (empty($customer_type)) {
            $response['message'] = 'Customer type is required';
            goto gotoExit;
        }

        $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

        // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
        if (!$companyExist[0]->id) {
            $response['message'] = 'This company not exist.';
            goto gotoExit;
        }

        if($customer_type == 'all') {
            $query_customer = "SELECT * FROM customer WHERE is_deleted = '" .IS_DELETED_NO ."' and status = '1' and flag = 'customer' and company_id = '$company_id'";
        } else {
            $query_customer = "SELECT * FROM customer WHERE is_deleted = '" .IS_DELETED_NO ."' and status = '1' and flag = 'customer' and company_id = '$company_id' and customer_type = '$customer_type'";
        }
        
        $customers = $ai_db->aiGetQuery($query_customer);
    
        $final_customer_array = [];
        if (count($customers) > 0) {
            
            foreach ($customers as $customer) {
                $temp_customer_array = [];
                $temp_customer_array['id'] = $customer['id'];
                $temp_customer_array['customer_name'] = $customer['customer_name'];
                $temp_customer_array['contact_person_name'] = $customer['contact_person_name'];
                $temp_customer_array['client_code'] = $customer['client_code'];
                $temp_customer_array['customer_full_name'] = $customer['customer_name'] . '-' . $customer['contact_person_name'] . '- (' . $customer['client_code'] . ')';
                $final_customer_array[] = $temp_customer_array;
            }
            $response['statusCode'] = "200";
            $response['data'] = $final_customer_array;
        } else {
            $response['statusCode'] = "400";
            $response['message'] = "No Record Found";
        }
    } catch (Exception $e) {
        $response['statusCode'] = '500';
        $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    }
}

gotoExit:
echo json_encode($response);
exit;


