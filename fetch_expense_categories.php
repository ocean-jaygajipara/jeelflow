<?php
include('root/config.php');

if (isset($_POST['company_id'])) {
    $company_id = (int) $_POST['company_id'];

    $query = "SELECT * FROM expence_category WHERE company_id = '$company_id' ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($query);

    echo '<option value="">Select Expense Category</option>';
    foreach ($result as $row) {
        echo '<option value="' . $row->id . '">' . $row->expense_category_name . '</option>';
    }
}
?>
