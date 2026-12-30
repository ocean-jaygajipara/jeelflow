<?php
include('root/config.php');
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$filters = $_SESSION['prodact_stock_filters'] ?? [];

if (isset($filters['warehouse_id']) && !empty($filters['warehouse_id'])) {
    $warehouse_id = $filters['warehouse_id'];
    $qrywhere = 'WHERE ps.warehouse_id = ' . $warehouse_id . ' AND ps.is_deleted="No" GROUP BY ps.product_id, ps.product_varian_id, pp.product_code, pp.price';
}

$qry = 'SELECT 
            *,
            ps.product_id AS stock_product_id, 
            ps.product_varian_id, 
            pp.product_code, 
            pp.price, 
            SUM(ps.qty) AS total_qty 
        FROM 
            product_pricing pp 
        JOIN 
            product_stock ps 
        ON 
            pp.product_id = ps.product_id 
        AND 
            pp.variant_id = ps.product_varian_id 
        ' . $qrywhere;

$result = $ai_db->aiGetQueryObj($qry);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$headers = [
    "Sr No.",
    "Product Name",
    "Product Code",
    "Available Product Stock",
    "Daily Production"
];
$columns = range('A', 'E');

$headerStyleArray = [
    'font' => ['bold' => true],
    'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
    'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
];

foreach ($columns as $index => $column) {
    $sheet->setCellValue($column . '1', $headers[$index]);
}
$sheet->getStyle('A1:E1')->applyFromArray($headerStyleArray);

foreach ($columns as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$row = 2;
$sr_no = 1;

foreach ($result as $data) {
    $sheet->setCellValue("A$row", $sr_no);
    $variant_id = $ai_core->aiGetValue("product_pricing", "variant_id", "variant_id", $data->variant_id);
    if (empty($variant_id)) {
        $variant_name = '';
    } else {
        $variant_name = ' - ' . $ai_core->aiGetValue("product_variant", "variant_name", "id", $variant_id);
    }
    $sheet->setCellValue("B$row", $ai_core->aiGetValue("product", "product_name", "id", $data->product_id) . $variant_name);
    $sheet->setCellValue("c$row", $data->product_code);
    $sheet->setCellValue("D$row", $data->total_qty);
    $sheet->setCellValue("E$row", '');
    $row++;
    $sr_no++;
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Product-Stock-' . date('Y-m-d-H-i') . '.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
