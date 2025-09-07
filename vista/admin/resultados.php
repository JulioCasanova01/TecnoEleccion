<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit();
}
include '../../conexion.php';
include '../../modelo/respuesta_m.php';

$id_encuesta = $_GET['id'] ?? null;
$resultados = obtenerResultados($conn, $id_encuesta);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resultados Encuesta</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="icon" href="../img/logo_misael.png">
<style>
    body { font-family: 'Inter', sans-serif; background: #f3f4f6; padding: 20px; }
    .card { background: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);}
    h2 { color: #d45f06; margin-bottom: 15px; }
    ul { padding-left: 20px; }
    li { margin-bottom: 8px; }
    .btn-regresar { display: inline-block; margin-top: 20px; padding: 10px 15px; background: #ef4444; color: white; text-decoration: none; border-radius: 6px; }
    .btn-regresar:hover { background: #dc2626; }
    h1 { color: #b91c1c; margin-bottom: 30px; }
    h1 i { margin-right: 10px; }
    .btn { display: inline-block; margin-bottom: 20px; padding: 10px 15px; background: #f7361dff; color: white; text-decoration: none; border-radius: 6px; }
    .btn:hover { background: #ef4444; }

</style>
</head>
<body>

<h1><i class="fa-solid fa-chart-pie"></i> Resultados de la Encuesta</h1>
<a href="exportar_excel.php?id=<?= $id_encuesta; ?>" class="btn">
    <i class="fa-solid fa-file-export"></i> Exportar Resultados
</a>


<?php if (empty($resultados)): ?>
    <p>Esta encuesta no tiene preguntas.</p>
<?php else: ?>
    <?php foreach($resultados as $pregunta): ?>
    <div class="card">
        <?php if (!empty($pregunta['respuestas'])): ?>
            <h2><?= htmlspecialchars($pregunta['pregunta']); ?> (<?= ucfirst($pregunta['tipo']); ?>)</h2>
            <?php if($pregunta['tipo'] === 'texto'): ?>
                <ul>
                <?php foreach($pregunta['respuestas'] as $r): ?>
                    <li><?= htmlspecialchars($r['respuesta_texto']); ?></li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <ul>
                <?php foreach($pregunta['respuestas'] as $r): ?>
                    <li><?= htmlspecialchars($r['respuesta_texto']); ?> → <?= $r['total']; ?> votos</li>
                <?php endforeach; ?>
                </ul>
            <?php endif; ?>


           
        <?php else: ?>
            <h2><?= htmlspecialchars($pregunta['pregunta']); ?> (<?= ucfirst($pregunta['tipo']); ?>)</h2>
            <p>No hay respuestas para esta pregunta.</p>
                
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<a href="vista_admin.php" class="btn-regresar"><i class="fa-solid fa-arrow-left"></i> Regresar</a>

</body>
</html>
