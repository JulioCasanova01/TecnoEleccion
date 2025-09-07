<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login_admin.php");
    exit();
}

include '../../conexion.php';
include '../../modelo/pregunta_m.php';

$id_encuesta = $_GET['id'] ?? null;
if (!$id_encuesta) {
    echo "<body>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'ID de encuesta no proporcionado.'
            }).then(() => window.location.href = 'vista_admin.php');
        </script>
    </body>";
    exit();
}

// Obtener preguntas y encuesta
$preguntas = obtener_preguntas($conn, $id_encuesta);
$encuesta = obtenerEncuesta($conn, $id_encuesta);
if (!$encuesta) {
    echo "<body>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Encuesta no encontrada.'
            }).then(() => window.location.href = 'vista_admin.php');
        </script>
    </body>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ver Encuesta</title>
<link rel="icon" href="../img/logo_misael.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
            min-height: 100vh;
            padding: 20px;
            color: #1e293b;
        }

        header {
            text-align: center;
            margin-bottom: 30px;
        }

        header h1, header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
        }

        header p {
            color: rgba(255,255,255,0.9);
            font-size: 1rem;
        }

        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            padding: 30px;
            margin: auto;
            max-width: 1000px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #d45f06ff;
            color: #fff;
        }

        tr:hover {
            background: #f59b66a8;
        }

        .btn-regresar {
            background: #ef4444;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }
    </style>
</head>
<body>
<header>
    <h1>Encuesta: <?= htmlspecialchars($encuesta['titulo']); ?> </h1>
    <p>Código: <?= $encuesta['codigo']; ?></p>
    <p><?= htmlspecialchars($encuesta['descripcion']); ?></p>
    <a href="vista_admin.php" class="btn-regresar"><i class="fa-solid fa-arrow-left"></i> Regresar al Panel</a>
</header>

<div class="card">
    <h2><i class="fa-solid fa-list"></i> Preguntas</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Pregunta</th>
                <th>Tipo</th>
                <th>Opciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($preguntas) > 0): ?>
                <?php $numero = 1; ?>
                <?php foreach($preguntas as $pregunta): ?>
                    <tr>
                        <td><?= $numero++; ?></td>
                        <td><?= htmlspecialchars($pregunta['texto_pregunta']); ?></td>
                        <td><?= ucfirst(str_replace('_',' ',$pregunta['tipo'])); ?></td>
                        <td>
                            <?php if(!empty($pregunta['opciones'])): ?>
                                <ul>
                                <?php foreach($pregunta['opciones'] as $op): ?>
                                    <li><?= htmlspecialchars($op); ?></li>
                                <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">No hay preguntas creadas para esta encuesta.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
