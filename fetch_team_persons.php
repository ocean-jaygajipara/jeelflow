<?php
include('root/config.php');  // Include your database connection



$company_id = $_POST['company_id'] ?? '';

$query = "SELECT id, team_person_type_name FROM team_person where company_id = '" . $company_id . "'";

$result = $ai_db->aiGetQueryObj($query);

$teamPersons = [];
// while ($row = mysqli_fetch_assoc($result)) {
//     $teamPersons[] = $row;
// }

foreach ($result as $row) {
    $teamPersons[] = $row;
}

echo json_encode($teamPersons);
?>
