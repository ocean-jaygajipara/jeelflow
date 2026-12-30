<?php
include("root/config.php");

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if (isset($_POST['company_id'])) {
    $company_id = $_POST['company_id'];

    $sql = "SELECT * FROM warehouse WHERE company_id ='" . $company_id . "' AND status='Active' AND  is_deleted='No'";
    $result = $ai_db->aiGetQueryObj($sql);

    echo '<option value="">Select Warehouse</option>';
    foreach ($result as $row) {
        echo '<option value="' . $row->id . '">' . $row->warehouse_name . '</option>';
    }
}


if (isset($_POST['product_catalogue_company_id'])) {
    $company_id = $_POST['product_catalogue_company_id'];

    $sql = "SELECT * FROM product_category WHERE company_id ='" . $company_id . "' AND status='Active' AND  is_deleted='No'";
    $result = $ai_db->aiGetQueryObj($sql);

    echo '<option value="">Select Product Catalogue</option>';
    foreach ($result as $row) {
        echo '<option value="' . $row->id . '">' . $row->category_name . '</option>';
    }
}


if (isset($_POST['category_id'])) {
    $category_id = $_POST['category_id'];

    $filter_subcategory_id_selacted = $_POST['filter_subcategory_id_selacted'];


    $sql = "SELECT * FROM product_subcategory WHERE category_id ='" . $category_id . "' AND status='Active' AND  is_deleted='No'";
    $result = $ai_db->aiGetQueryObj($sql);

    echo '<option value="">Select Product Sub Catalogue</option>';
    foreach ($result as $row) {
        $selected = ($row->id == $filter_subcategory_id_selacted) ? 'selected' : '';
        echo '<option value="' . $row->id . '" >' . $row->subcategory_name . '</option>';
    }
}


if (isset($_POST['sub_category_id'])) {
    $sub_category_id = $_POST['sub_category_id'];

    $sql = "SELECT * FROM product WHERE subcategory_id ='" . $sub_category_id . "' AND status='Active' AND  is_deleted='No'";
    $result = $ai_db->aiGetQueryObj($sql);

    echo '<option value="">Select Product</option>';
    foreach ($result as $row) {
        echo '<option value="' . $row->id . '">' . $row->product_name . '</option>';
    }
    // }
}



if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    $qry = "SELECT * FROM product_pricing WHERE product_id = '" . $product_id . "' AND  is_deleted='No' ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($qry);

    echo '<option value="" selected disabled>Select Product Variant</option>';
    foreach ($result as $row) {
        $variant_name = $ai_core->aiGetValue("product_variant", "variant_name", "id", $row->variant_id);
        echo '<option value="' . $row->id . '">' . $variant_name . '</option>';
    }
}
