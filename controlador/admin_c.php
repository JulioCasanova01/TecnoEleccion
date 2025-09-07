<?php
include '../conexion.php';
include '../modelo/admin_m.php'; 
$accion= isset($_GET['accion']) ? $_GET['accion'] : '';
if ($accion == 'salir') {
    session_start();
    session_unset();
    session_destroy();
    header("Location: ../vista/index.php");
    exit();
}else if ($accion == 'registrar'){
    registrar($conn, $_POST);
}else if ($accion == 'ingresar'){
    ingresar($conn, $_POST);
}else if ('crear_usuario'){
    crear_usuario($conn, $_POST);

}
?>