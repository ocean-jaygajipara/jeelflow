<?php

include ('../root/config.php');
$action = $_REQUEST['action'];
$uploadDir = "../assets/images/products/";

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if($action == 'update_product') {
    $company_id        = $_POST['company_id'];
    $category_id       = $_POST['category_id'];
    $sub_category_id   = $_POST['sub_category_id'];
    $name              = $_POST['product_name'];
    $gst_id            = $_POST['gst'];
    $unit_id           = $_POST['unit_id'];
    $display_unit_id   = $_POST['display_unit'];
    $hsn_code          = $_POST['hsn_code'];
    $description       = $_POST['description'];
    $id                = $_POST['id'];
    $status            = "Active";

    // Get the uploaded file info
    $fileName = str_replace(" ", "_", basename($_FILES["cover_image"]["name"]));
    $targetFile = $uploadDir . $fileName;
    
    if (move_uploaded_file($_FILES["cover_image"]["tmp_name"], $targetFile)) {
        $image_path = $fileName;
    } else {
        $image_path = $_POST['old_file_name'];
    }

    // Check Duplicate
    $duplicateCheckQuery = "SELECT * FROM product WHERE 
        product_name = '$name' AND 
        company_id = '$company_id' AND 
        category_id = '$category_id' AND 
        subcategory_id = '$sub_category_id' AND 
        id != '$id'";
    $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

    if (count($duplicateResult) > 0) {
        $response['statusCode'] = 500;
        $response['message'] = "Product already exists!";
        echo json_encode($response);
        exit;
    } 

    $insert_product = "UPDATE product SET 
        company_id = '$company_id',
        category_id = '$category_id',
        subcategory_id = '$sub_category_id',
        product_name = '$name',
        gst = '$gst_id',
        order_unit = '$unit_id',
        display_unit = '$display_unit_id',
        hsn = '$hsn_code',
        description = '$description',
        image = '$image_path' WHERE id = '$id'";
    $ai_db->aiQuery($insert_product);

    // Insert Product Pricing Data 
    $variant_id = $_POST['variant_id'];
    $variantName = $_POST['variantName'];
    $product_code = $_POST['product_code'];
    $product_weight = $_POST['product_weight'];
    $price = $_POST['price'];
    $bag_qty = $_POST['bag_qty'];
    $box_qty = $_POST['box_qty'];
    $min_stock = $_POST['min_stock'];
    $max_stock = $_POST['max_stock'];
    $including_gst  = explode(',', $_POST['including_gst_array']);

    // Delete existing product_pricing data
    $delete_pricing = "DELETE FROM product_pricing WHERE product_id = '$id'";
    $ai_db->aiQuery($delete_pricing);

    // Insert product_pricing row
    foreach ($variant_id as $key => $value) {
        $insert_pricing = "INSERT INTO product_pricing SET
            product_id     = '".$id."',
            variant_id     = '".$value."',
            product_code   = '".$product_code[$key]."',
            product_weight = '".$product_weight[$key]."',
            price          = '".$price[$key]."',
            bag_qty_inner  = '".$bag_qty[$key]."',
            box_qty_outer  = '".$box_qty[$key]."',
            min_stock      = '".$min_stock[$key]."',
            max_stock      = '".$max_stock[$key]."',
            including_gst  = '".$including_gst[$key]."',
            is_deleted     = 'No'
        ";
        $ai_db->aiQuery($insert_pricing);
    }

    $response['statusCode'] = 200;
    $response['message'] = "Product updated successfully!";
    echo json_encode($response);
    exit;
}

if($action == 'save_product') {
    $company_id        = $_POST['company_id'];
    $category_id       = $_POST['category_id'];
    $sub_category_id   = $_POST['sub_category_id'];
    $name              = $_POST['product_name'];
    $gst_id            = $_POST['gst'];
    $unit_id           = $_POST['unit_id'];
    $display_unit_id   = $_POST['display_unit'];
    $hsn_code          = $_POST['hsn_code'];
    $description       = $_POST['description'];
    $status            = "Active";

    // Get the uploaded file info
    $fileName = str_replace(" ", "_", basename($_FILES["cover_image"]["name"]));
    $targetFile = $uploadDir . $fileName;
    
    if (move_uploaded_file($_FILES["cover_image"]["tmp_name"], $targetFile)) {
        $image_path = $fileName;
    } else {
        $image_path = $_POST['old_file_name'];
    }

    // Check Duplicate
    $duplicateCheckQuery = "SELECT * FROM product WHERE 
        product_name = '$name' AND 
        company_id = '$company_id' AND 
        category_id = '$category_id' AND 
        subcategory_id = '$sub_category_id'";

    if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
        $duplicateCheckQuery .= " AND id != '$id'";
    }
    $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

    if (count($duplicateResult) > 0) {
        $response['statusCode'] = 500;
        $response['message'] = "Product already exists!";
        echo json_encode($response);
        exit;
    } 

    $insert_product = "INSERT INTO product SET 
        company_id = '$company_id',
        category_id = '$category_id',
        subcategory_id = '$sub_category_id',
        product_name = '$name',
        gst = '$gst_id',
        order_unit = '$unit_id',
        display_unit = '$display_unit_id',
        hsn = '$hsn_code',
        description = '$description',
        image = '$image_path',
        is_deleted = 'No',
        status = '$status'";
    $ai_db->aiQuery($insert_product);
    $last_product_id = $ai_db->aiLastInsert();

    // Insert Product Pricing Data 
    $variant_id = $_POST['variant_id'];
    $variantName = $_POST['variantName'];
    $product_code = $_POST['product_code'];
    $product_weight = $_POST['product_weight'];
    $price = $_POST['price'];
    $bag_qty = $_POST['bag_qty'];
    $box_qty = $_POST['box_qty'];
    $min_stock = $_POST['min_stock'];
    $max_stock = $_POST['max_stock'];
    $including_gst  = explode(',', $_POST['including_gst_array']);

    // Insert product_pricing row
    foreach ($variant_id as $key => $value) {
        $insert_pricing = "INSERT INTO product_pricing SET
            product_id     = '".$last_product_id."',
            variant_id     = '".$value."',
            product_code   = '".$product_code[$key]."',
            product_weight = '".$product_weight[$key]."',
            price          = '".$price[$key]."',
            bag_qty_inner  = '".$bag_qty[$key]."',
            box_qty_outer  = '".$box_qty[$key]."',
            min_stock      = '".$min_stock[$key]."',
            max_stock      = '".$max_stock[$key]."',
            including_gst  = '".$including_gst[$key]."',
            is_deleted     = 'No'
        ";
        $ai_db->aiQuery($insert_pricing);
    }

    $response['statusCode'] = 200;
    $response['message'] = "Product added successfully!";
    echo json_encode($response);
    exit;
}