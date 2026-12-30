<?php
include('root/config.php'); // Ensure the correct database connection file

if (isset($_POST['category_id']) && isset($_POST['company_id'])) {
    $category_id = $_POST['category_id'];
    $company_id = $_POST['company_id'];

    // Fetch subcategories based on category ID and company ID
    $qry = "SELECT * FROM expense_sub_category WHERE company_id = '$company_id' AND expense_category_id = '$category_id' ORDER BY expense_sub_category_name ASC";
    $result = $ai_db->aiGetQueryObj($qry);

    echo '<option value="">Select Expense Sub Category</option>';
    foreach ($result as $row) {
        echo '<option value="' . $row->id . '">' . $row->expense_sub_category_name . '</option>';
    }
}
