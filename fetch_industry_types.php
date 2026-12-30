<?php
include('root/config.php');

$company_id = $_POST['company_id'] ?? '';


if (!empty($company_id)) {
    $qry = "SELECT id, industry_name FROM industry_type WHERE is_deleted != 'Yes' AND company_id = '" . $company_id . "' ORDER BY id ASC";
    $rows = $ai_db->aiGetQueryObj($qry);

    foreach ($rows as $row) {
        $result[] = [
            'id' => $row->id,
            'industry_name' => $row->industry_name
        ];
    }
}

echo json_encode($result);
