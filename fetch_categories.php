<?php
include('root/config.php');

$company_id = $_GET['company_id'] ?? '';
$category_id = $_GET['category_id'] ?? '';

$response = [];

if (!empty($company_id) && empty($category_id)) {
    // Fetch Categories
    $categoryQuery = "SELECT id, category_name FROM product_category WHERE company_id = " . intval($company_id);
    $categoryResult = $ai_db->aiGetQueryObj($categoryQuery);
    
    $response['categories'] = $categoryResult;
} 

if (!empty($company_id) && !empty($category_id)) {
    // Fetch Subcategories
    $subcategoryQuery = "SELECT id, subcategory_name FROM product_subcategory WHERE company_id = " . intval($company_id) . " AND category_id = " . intval($category_id);
    $subcategoryResult = $ai_db->aiGetQueryObj($subcategoryQuery);
    
    $response['subcategories'] = $subcategoryResult;
}

echo json_encode($response);
?>
