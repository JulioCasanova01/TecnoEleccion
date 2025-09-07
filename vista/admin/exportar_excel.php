<?php
require '../../vendor/autoload.php';
include("../../conexion.php");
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
$encabezados = ['ID Pregunta', 'Pregunta', 'Tipo', 'Respuesta', 'Comentario', 'Fecha Respuesta'];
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
        'color' => ['rgb' => 'D45F06'] // naranja/rojo
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER
    ]
]);

// Obtener datos de respuestas con sus preguntas
$sql = "SELECT r.id_pregunta, p.texto_pregunta, p.tipo, 
               r.respuesta_texto, r.comentario, r.fecha_respuesta
        FROM respuestas r
        INNER JOIN preguntas p ON r.id_pregunta = p.id
        ORDER BY p.id, r.fecha_respuesta";

$result = $conn->query($sql);

$fila = 2;
while ($row = $result->fetch_assoc()) {
    $sheet->setCellValue('A'.$fila, $row['id_pregunta']);
    $sheet->setCellValue('B'.$fila, $row['texto_pregunta']);
    $sheet->setCellValue('C'.$fila, ucfirst($row['tipo']));
    $sheet->setCellValue('D'.$fila, $row['respuesta_texto']);
    $sheet->setCellValue('E'.$fila, $row['comentario']);
    $sheet->setCellValue('F'.$fila, $row['fecha_respuesta']);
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
$filename = "Resultados_Encuesta .xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment;filename=\"$filename\"");
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit;
?>
