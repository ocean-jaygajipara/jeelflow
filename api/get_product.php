<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();

try {
    $company_id = trim($_POST['company_id']);

    $category_id = $_POST['category_id'];
    $sub_category_id = $_POST['sub_category_id'];

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company ID is required';
        echo json_encode($response);
        exit;
    }

    $companyExist = $ai_db->aiGetQueryObj("SELECT * FROM company WHERE id = $company_id LIMIT 1");

    // $companyExist = $ai_db->aiGetCount("company", "id", "WHERE id = $company_id");
    if (!$companyExist[0]->id) {
        $response['message'] = 'This company not exist.';
        goto gotoExit;
    }

    // Get product list for the company
    $query = "SELECT * FROM `product` WHERE company_id = '" . $company_id . "' ";
    if (!empty($category_id)) {
        $query .= " AND category_id='" . $category_id . "'";
    }
    if (!empty($sub_category_id)) {
        $query .= " AND subcategory_id='" . $sub_category_id . "'";
    }
    $query .= " AND status = 'Active' AND is_deleted = 'No' ORDER BY id DESC";
    $row = $ai_db->aiGetQuery($query);

    $url_company = $ai_core->aiGetValue("company", "app_main_url", "id", $company_id);
    $arr = [];

    if (count($row) > 0) {
        foreach ($row as $product) {

            // Fetch all pricing rows for the product
            $pricing_query = "SELECT * FROM `product_pricing` WHERE product_id = '" . $product['id'] . "' AND is_deleted = 'No' ORDER BY id DESC";


            $pricing_rows = $ai_db->aiGetQuery($pricing_query);

            $pricing_arr = [];
            foreach ($pricing_rows as $pricing) {
                $pricing_arr[] = array(
                    'id' => $pricing['id'],
                    'variant_id' => $pricing['variant_id'],
                    'including_gst' => $pricing['including_gst'],
                    'product_code' => $pricing['product_code'],
                    'product_weight' => $pricing['product_weight'],
                    'price' => $pricing['price'],
                    'bag_qty_inner' => $pricing['bag_qty_inner'],
                    'box_qty_outer' => $pricing['box_qty_outer'],
                    'min_stock' => $pricing['min_stock'],
                    'max_stock' => $pricing['max_stock']
                );
            }

            $image_url = !empty($product['image']) ? $url_company . '/assets/images/products/' . $product['image'] : '';

            $arr[] = array(
                'id' => $product['id'],
                'product_category_name' => $ai_core->aiGetValue("product_category", "category_name", "id", $product['category_id']),
                'product_sub_category_name' => $ai_core->aiGetValue("product_subcategory", "subcategory_name", "id", $product['subcategory_id']),
                'product_name' => $product['product_name'],
                'gst' => $product['gst'],
                'order_unit' => $product['order_unit'],
                'display_unit' => $ai_core->aiGetValue("unit", "unit_name", "id", $product['display_unit']),
                'hsn' => $product['hsn'],
                'image' => $image_url,
                'description' => $product['description'],
                'pricing_list' => $pricing_arr
            );
        }

        $response['statusCode'] = "200";
        $response['product_list'] = $arr;
    } else {
        $response['statusCode'] = "400";
        $response['message'] = "No products available for the given company";
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
header("Content-Type:application/json");
echo json_encode($response);
exit;
