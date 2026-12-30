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
    $product_id = trim($_POST['product_id']);

    if (empty($login_id)) {
        $response['message'] = 'Login id is required';
        goto gotoExit;
    }

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($product_id)) {
        $response['message'] = 'Product  Pricing id is required';
        goto gotoExit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    $query = "SELECT * FROM product_pricing 
            WHERE is_deleted = 'No' 
            AND product_id = '" . $product_id . "' ORDER BY id DESC";
    $row = $ai_db->aiGetQuery($query);
    $price_list_data = [];

    if (count($row) > 0) {
        foreach ($row as $mcrow) {

            $productName = $ai_core->aiGetValue("product", "product_name", "id",  $product_id);
            $variantName = $ai_core->aiGetValue("product_variant", "variant_name", "id", $mcrow['variant_id']);
            $product_code = $mcrow['product_code'];
            $hsn = $ai_core->aiGetValue("product", "hsn", "id",  $product_id);
            $display_unit_id = $ai_core->aiGetValue("product", "display_unit", "id",  $product_id);
            $unit_name = $ai_core->aiGetValue("unit", "unit_name", "id",  $display_unit_id);
            $price_list_data[] =  array(
                'id' => $mcrow['id'],
                'product_name' =>  $productName,
                'variant_name' =>  $variantName,
                'product_code' => $product_code,
                'price' => $mcrow['price'],
                'gst' => $ai_core->aiGetValue("product", "gst", "id", $mcrow['product_id']),
                'hsn' => $hsn,
                'unit_name' => $unit_name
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
