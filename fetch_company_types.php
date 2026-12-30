<?php
include('root/config.php'); // or your connection/init file

$company_id = $_POST['company_id'] ?? '';

$qry = "SELECT id, company_type_name FROM company_type_mst WHERE is_deleted != 'Yes'";
if (!empty($company_id)) {
    $qry .= " AND company_id = '" . $company_id . "'"; // only if company_id is stored in this table
}
$qry .= " ORDER BY id ASC";

$rows = $ai_db->aiGetQueryObj($qry);

echo json_encode($rows);
?>