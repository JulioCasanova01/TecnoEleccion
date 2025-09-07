<?php
    include '../conexion.php';
    include '../modelo/votar_m.php';
    $accion = isset($_GET['accion']) ? $_GET['accion'] : '';
    if ($accion ==='ingresar') {
        $codigo = $_POST['codigo'] ?? '';
        ingresar($conn, $codigo);
    } else if ($accion === 'salir') {
        session_start();
        session_unset();
        session_destroy();
        header("Location: ../vista/index.php");
        exit();
    } else if ($accion === 'guardar') {
        $id_encuesta = $_POST['id_encuesta'] ?? 0;
        $respuestas = $_POST['respuesta'] ?? [];
        $comentario = $_POST['comentario'] ?? null;

        guardarRespuestas($conn, $id_encuesta, $respuestas, $comentario);
    } else {
        echo "<body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Acción no válida',
                    text: 'La acción solicitada no es válida.'
                }).then(() => window.location.href = '../vista/index.php');
            </script>
        </body>";
        exit();
    }   
?>