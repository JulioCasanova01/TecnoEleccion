<?php
include '../conexion.php';
include '../modelo/encuesta_m.php';
include '../modelo/pregunta_m.php';
$accion= isset($_GET['accion']) ? $_GET['accion'] : '';
if ($accion == 'registrar') {
    registrar_encuesta($conn, $_POST);
} else if ($accion == 'crear_pregunta') {
    // Aquí tomamos el id_encuesta desde POST, no GET
    $id_encuesta = $_POST['id_encuesta'] ?? null;

    if (!$id_encuesta) {
        die("Falta el ID de la encuesta.");
    }

    registrar_pregunta($conn, $_POST);
} else if ($accion == 'eliminar_pregunta') {
    $id_pregunta = $_GET['id'];
    $id_encuesta = $_GET['id_encuesta'];
    eliminar_pregunta($conn, $id_pregunta);
    header("Location: ../vista/admin/crear_pregunta.php?id=$id_encuesta");
    exit();
}else if($accion === 'actualizar_pregunta') {
    $id = $_POST['id_pregunta'];
    $texto = $_POST['texto'];
    $tipo = $_POST['tipo'];
    $opciones = $_POST['opciones'] ?? []; // arreglo de opciones si aplica

    // 1. Actualizar pregunta
    $stmt = $conn->prepare("UPDATE preguntas SET texto_pregunta = ?, tipo = ? WHERE id = ?");
    $stmt->bind_param("ssi", $texto, $tipo, $id);
    $stmt->execute();
    $stmt->close();

    // 2. Si es de tipo opción múltiple o booleano, actualizar opciones
    if($tipo === 'opcion_multiple' || $tipo === 'booleano') {
        // Eliminar opciones existentes
        $stmt = $conn->prepare("DELETE FROM opciones_respuesta WHERE id_pregunta = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        // Insertar nuevas opciones
        $stmt = $conn->prepare("INSERT INTO opciones_respuesta (id_pregunta, texto_opcion) VALUES (?, ?)");
        foreach($opciones as $opcion) {
            $stmt->bind_param("is", $id, $opcion);
            $stmt->execute();
        }
        $stmt->close();
    }

    echo json_encode(['success' => true]);
    exit();
}


?>