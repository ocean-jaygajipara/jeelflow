<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

$response['statusCode'] = '400';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {

    extract($_REQUEST);
    $company_id = trim($_POST['company_id']);
    $login_id = trim($_POST['login_id']);

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }


    if (empty($login_id) && !isset($r_from)) {
        $response['message'] = 'Login id is required';
        goto gotoExit;
    }


    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    // Get company URLs
    $query_company = "SELECT id, app_main_url FROM company WHERE  is_deleted = 'No'";
    $companies = $ai_db->aiGetQuery($query_company);

    $company_map = [];
    foreach ($companies as $comp) {
        $company_map[$comp['id']] = $comp['app_main_url'];
    }

    // Get customer data by company_id
    // $query = "SELECT * FROM customer WHERE flag = 'customer' AND status = '1' AND is_deleted = 'No' AND (team_person_id = '" . $login_id . "') AND company_id = '$company_id' ORDER BY id DESC";
    $query = "SELECT * FROM customer WHERE flag = 'customer' AND status = '1' AND is_deleted = 'No' AND company_id = '$company_id' ";

    if(isset($login_id) && !empty($login_id)){
        $query .= " AND team_person_id = '" . $login_id . "' ";
    }

    if(isset($_REQUEST['filter_by_search']) && !empty($_REQUEST['filter_by_search'])){
        $query .= " AND client_code = '" . $filter_by_search . "' ";
    }
    $query .= "  ORDER BY id DESC";
    
    $rows = $ai_db->aiGetQuery($query);

    $customer_data = [];

    if (count($rows) > 0) {
        foreach ($rows as $row) {
            $img_url = isset($company_map[$company_id]) && !empty($row['image']) ? $company_map[$company_id] . '/uploads/customers/' . $row['image'] : '';

            if ($row['birth_date'] == "0000-00-00") {
                $birth_date = "";
            } else {
                $birth_date = date("d-m-Y", strtotime($row['birth_date']));
            }

            $customer_data[] = array(
                'id' => $row['id'],
                'company_id' => $row['company_id'],
                'customer_type' => $row['customer_type'],
                'customer_name' => $row['customer_name'],
                'contact_person_name' => $row['contact_person_name'],
                'mobile_no' => $row['mobile_no'],
                'whatsapp_no' => $row['whatsapp_no'],
                'address_line1' => $row['address_line1'],
                'country_id' => $row['country_id'],
                'country_name' => $ai_core->aiGetValue("country", "country_name", "id", $row['country_id']),
                'state_id' => $row['state_id'],
                'state_name' => $ai_core->aiGetValue("state", "state_name", "id", $row['state_id']),
                'city_id' => $row['city_id'],
                'city_name' => $ai_core->aiGetValue("city", "city_name", "id", $row['city_id']),
                'route_id' => $row['route_id'],
                'route_name' => $ai_core->aiGetValue("route", "route_name", "id", $row['route_id']),
                'shipping_address' => $row['shipping_address'],
                'billing_address' => $row['billing_address'],
                'zone_id' => $row['zone_id'],
                'pincode' => $row['pincode'],
                'email' => $row['email'],
                'cc_email' => $row['cc_email'],
                'gst_number' => $row['gst_number'],
                'pricelist_id' => $row['pricelist_id'],
                'pricelist_name' =>  $ai_core->aiGetValue("pricelist", "price_list_name", "id", val: $row['pricelist_id']),
                'type_of_industry_id' => $row['type_of_industry_id'],
                'type_of_industry_name' => $ai_core->aiGetValue("industry_type", "industry_name", "id", $row['type_of_industry_id']),
                'company_type_id' => $row['company_type_id'],
                'company_type_name' => $ai_core->aiGetValue("company_type_mst", "company_type_name", "id", $row['company_type_id']),
                'team_person_id' => $row['team_person_id'],
                'team_person_name' => $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $row['team_person_id']),
                'pan_number' => $row['pan_number'],
                'cash_discount' => $row['cash_discount'],
                'additional_discount' => $row['additional_discount'],
                'birth_date' => $birth_date,
                'other' => $row['other'],
                'latitude' => $row['latitude'],
                'longitude' => $row['longitude'],
                'image_url' => $img_url
            );
        }

        $response['statusCode'] = "200";
        $response['data'] = $customer_data;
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
