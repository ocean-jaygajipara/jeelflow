<?php
include('root/config.php'); // include DB connection

$customer_type_id = isset($_POST['customer_type_id']) ? $_POST['customer_type_id'] : '';

if (!empty($customer_type_id)) {

    $query = "SELECT * FROM customer WHERE is_deleted = 'No' AND customer_type = '$customer_type_id' ORDER BY customer_name ASC";
    $customerRows = $ai_db->aiGetQueryObj($query);

    echo '<option value="">Select Customer</option>';
    if (!empty($customerRows)) {
        foreach ($customerRows as $custRow) {
            echo '<option value="' . $custRow->id . '">' . $custRow->customer_name . '</option>';
        }
    } else {
        echo '<option value="">No Customers Found</option>';
    }
} else {
    echo '<option value="">Select Customer</option>';
}
