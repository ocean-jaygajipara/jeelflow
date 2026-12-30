<?php
include('root/config.php'); // your database connection

if (isset($_GET['country_id']) && $_GET['country_id']) {
    $countryId = $_GET['country_id'];
    $query = "SELECT id, state_name FROM state WHERE country_id = '$countryId'";
    $result = $ai_db->aiGetQueryObj($query);
    
    $states = [];
    foreach ($result as $state) {
        $states[] = [
            'id' => $state->id,
            'state_name' => $state->state_name
        ];
    }

    echo json_encode($states);
}
?>
