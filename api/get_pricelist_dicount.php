<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

try {
    $company_id = trim($_POST['company_id']);
    $login_id = trim($_POST['login_id']);
    $customer_id = trim($_POST['customer_id']);
    $product_pricing_id = trim($_POST['product_pricing_id']);

    if (empty($login_id)) {
        $response['message'] = 'Login id is required';
        goto gotoExit;
    }

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($customer_id)) {
        $response['message'] = 'Customer id is required';
        goto gotoExit;
    }

    if (empty($product_pricing_id)) {
        $response['message'] = 'Product  Pricing id is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $customerExist = $ai_db->aiGetQueryObj("SELECT * FROM customer WHERE id = $customer_id LIMIT 1");
    if (!$customerExist[0]->id) {
        $response['message'] = 'This customer not exist.';
        goto gotoExit;
    }

    $price_list_id = $customerExist[0]->pricelist_id;

    $query = "SELECT * FROM price_list_products 
            WHERE is_deleted = 'No' 
            AND is_active = 'Active' 
            AND company_id = '" . $company_id . "'
            AND price_list_id = '" . $price_list_id . "'
            AND product_pricing_id = '" . $product_pricing_id . "'
            ORDER BY id DESC";
    $row = $ai_db->aiGetQuery($query);
    $price_list_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {
            $price_list_data[] =  array(
                'id' => $mcrow['id'],
                'discounted_selling_price' => $mcrow['discounted_selling_price'],
                'discount_percentage_value' => $mcrow['discount_percentage_value'],
                'discounted_amount' => $mcrow['discounted_amount'],

            );
        }
        $response['statusCode'] = "200";
        $response['data'] = convertNullToEmptyString($price_list_data);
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
