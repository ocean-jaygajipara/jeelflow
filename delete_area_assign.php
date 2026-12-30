<?php
include('root/config.php'); // Database connection

$response = ['status' => false, 'message' => 'Something went wrong!'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && !empty($_POST['id'])) {
    $id = intval($_POST['id']); // Convert to integer for safety

    // Check if the record exists before deleting
    $check_query = "SELECT id FROM area_assign WHERE id = $id";
    $exists = $ai_db->aiGetQueryObj($check_query);

    if (!empty($exists)) {
        // Perform delete operation
        $delete_query = "DELETE FROM area_assign WHERE id = $id";
        $result = $ai_db->aiQuery($delete_query);

        if ($result) {
            $response = ['status' => true, 'message' => 'Record deleted successfully!'];
        } else {
            $response['message'] = 'Failed to delete the record!';
        }
    } else {
        $response['message'] = 'Record not found!';
    }
} else {
    $response['message'] = 'Invalid request!';
}

echo json_encode($response);
exit();
