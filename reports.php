<?php
include 'auth.php';
require_role(ROLE_ADMIN, ROLE_STOCK_MANAGER);

require 'vendor/autoload.php'; // loads PhpSpreadsheet

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Column headers
$headers = ['ID', 'Item Name', 'Item Type', 'Quantity', 'Price (₱)', 'Image'];
$sheet->fromArray($headers, NULL, 'A1');

// Get data
$query = "SELECT * FROM inventory";
$result = mysqli_query($conn, $query);

$rowNum = 2;
while ($row = mysqli_fetch_assoc($result)) {
    $sheet->setCellValue("A$rowNum", $row['id']);
    $sheet->setCellValue("B$rowNum", $row['item_name']);
    $sheet->setCellValue("C$rowNum", $row['item_type']);
    $sheet->setCellValue("D$rowNum", $row['quantity']);
    $sheet->setCellValue("E$rowNum", number_format($row['price'], 2));

    // Add image if exists
if (!empty($row['image_path']) && file_exists($row['image_path'])) {
    $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
    $drawing->setName('Item Image');
    $drawing->setDescription('Item Image');
    $drawing->setPath($row['image_path']); // Path to your image file
    $drawing->setHeight(60); // Adjust image height
    $drawing->setCoordinates('F' . $rowNum);
    $drawing->setOffsetX(5); // Optional: small padding from left
    $drawing->setOffsetY(5); // Optional: small padding from top
    $drawing->setWorksheet($spreadsheet->getActiveSheet());

    // Set row height so image fits
    $spreadsheet->getActiveSheet()->getRowDimension($rowNum)->setRowHeight(70);
}

// Set fixed column width for image column to prevent overlap
$spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(20);


    $rowNum++;
}

// Auto-size columns
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Output to browser as downloadable Excel file
$filename = 'inventory_report.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
