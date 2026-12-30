<?php
include('root/config.php');

$search = isset($_POST['search']) ? trim($_POST['search']) : '';

$qry = "SELECT id, variant_name FROM product_variant WHERE status = 'Active'";

if (!empty($search)) {
    $qry .= " AND variant_name LIKE '%$search%'";
}

$qry .= " ORDER BY variant_name ASC";

$result = $ai_db->aiGetQueryObj($qry);

$suggestions = [];

if (!empty($result)) {
    foreach ($result as $variant) {
        $suggestions[] = [
            'id' => $variant->id,
            'variant_name' => $variant->variant_name
        ];
    }
}

echo json_encode($suggestions);
