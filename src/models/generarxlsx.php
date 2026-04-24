<?php

require_once __DIR__.'/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

if (ob_get_length()) {
    ob_end_clean();
}

$input = json_decode(file_get_contents('php://input'), true);

$datos = $input['datos'] ?? [];
 
if (empty($datos)) {
    http_response_code(400);
    exit('No hay datos para generar el archivo Excel');
}

$spreadsheet = new Spreadsheet();

$sheet = $spreadsheet->getActiveSheet();
$headers = ['producto', 'producción en kilogramos'];
$sheet->fromArray($headers, NULL, 'A1');
$sheet->getStyle('A1:B1')->getFont()->setBold(true);
$row = 2;
foreach ($datos as $producto => $produccion) {
    $sheet->setCellValue("A{$row}", $producto);
    $sheet->setCellValue("B{$row}", (float)$produccion);
    $row++;
    }

foreach (range('A', 'B') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="produccion.xlsx"');
header('Cache-Control: max-age=0');

if (ob_get_length()) {
    ob_end_clean();
}

$writer->save('php://output');

exit;
