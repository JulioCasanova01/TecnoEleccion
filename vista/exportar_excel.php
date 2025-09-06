<?php
require '../vendor/autoload.php';
include("../conexion.php");
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit();
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Crear hoja de cálculo
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Resultados");

// Encabezados
$encabezados = ['ID', 'Nombre', 'Celular', 'Programa', 'Comentario', 'Fecha Registro'];
$col = 'A';
foreach ($encabezados as $encabezado) {
    $sheet->setCellValue($col . '1', $encabezado);
    $col++;
}

// Estilo de encabezados
$sheet->getStyle('A1:F1')->applyFromArray([
    'font' => [
        'bold' => true,
        'color' => ['rgb' => 'FFFFFF'],
        'size' => 12
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'color' => ['rgb' => 'EF4444'] // rojo
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER
    ]
]);

// Obtener datos
$sql = "SELECT * FROM encuesta";
$result = $conn->query($sql);

$fila = 2;
while ($row = $result->fetch_assoc()) {
    switch ($row['programa']) {
        case 'programacion': $programa = 'Programación de Software'; break;
        case 'contabilizacion': $programa = 'Contabilización de Operaciones Comerciales y Financieras'; break;
        case 'asesoria': $programa = 'Asesoría Comercial'; break;
        case 'asistencia': $programa = 'Asistencia Administrativa'; break;
        default: $programa = $row['programa'];
    }

    $sheet->setCellValue('A'.$fila, $row['id']);
    $sheet->setCellValue('B'.$fila, $row['nombre']);
    $sheet->setCellValue('C'.$fila, $row['celular']);
    $sheet->setCellValue('D'.$fila, $programa);
    $sheet->setCellValue('E'.$fila, $row['comentario']);
    $sheet->setCellValue('F'.$fila, $row['fecha_registro']);

    $fila++;
}

// Bordes a toda la tabla
$sheet->getStyle('A1:F'.($fila-1))->applyFromArray([
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['rgb' => '000000']
        ]
    ]
]);

// Autoajustar columnas
foreach (range('A', 'F') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Descargar el archivo Excel
$writer = new Xlsx($spreadsheet);
$filename = "Resultados_Eleccion.xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
?>