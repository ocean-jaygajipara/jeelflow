<?php
include('root/config.php');

if (isset($_POST['company_id']) && !empty($_POST['company_id'])) {
    $company_id = intval($_POST['company_id']); // Ensure it's an integer

    // Query to fetch team persons related to the selected company
    $query = "SELECT id, team_person_type_name FROM team_person WHERE company_id = '$company_id' ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($query);

    if (!empty($result)) {
        echo '<option value="">Select Person Name</option>';
        foreach ($result as $row) {
            echo '<option value="' . htmlspecialchars($row->id) . '">' . htmlspecialchars($row->team_person_type_name) . '</option>';
        }
    } else {
        echo '<option value="">No Person Found</option>';
    }
} else {
    echo '<option value="">Invalid Request</option>';
}
