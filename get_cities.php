<?php
include('root/config.php');
if (isset($_GET['state_id']) && $_GET['state_id']) {
    $stateId = $_GET['state_id'];
    // Query to get cities based on state_id
    $query = "SELECT id, city_name FROM city WHERE state_id = '$stateId'";
    // Assuming you have $ai_db object for database interaction
    $result = $ai_db->aiGetQueryObj($query);
    echo json_encode($result);
}
?>
