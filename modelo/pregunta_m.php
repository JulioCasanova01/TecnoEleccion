<?php
function registrar_pregunta($conn, $data){
    session_start(); // asegúrate de que la sesión esté iniciada aquí o en un archivo incluido
    $id_encuesta = $data['id_encuesta'] ?? null;
    $texto = $data['texto'] ?? null;
    $tipo = $data['tipo'] ?? null;
    $opciones = $data['opciones'] ?? []; // <-- sin los corchetes
    if (!$id_encuesta || !$texto || !$tipo) {
        throw new Exception("Faltan datos obligatorios para registrar la pregunta.");
    }

    if($tipo ==='opcion_unica' || $tipo === 'opcion_multiple'){
        $stmt = $conn->prepare("INSERT INTO preguntas (id_encuesta, texto_pregunta, tipo) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $id_encuesta, $texto, $tipo);
        $stmt->execute();
        $id_pregunta = $stmt->insert_id;
        $stmt->close();

        foreach ($opciones as $opcion) {
            $stmt = $conn->prepare("INSERT INTO opciones_respuesta (id_pregunta, texto_opcion) VALUES (?, ?)");
            $stmt->bind_param("is", $id_pregunta, $opcion);
            $stmt->execute();
            $stmt->close();
        }
        echo "        <body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: '¡Pregunta creada!',
                    text: 'La pregunta ha sido creada exitosamente.',
                }).then(() => {
                    window.location = '../vista/admin/vista_admin.php';
                });
            </script>
        </body>";

    }
    else{
        $stmt = $conn->prepare("INSERT INTO preguntas (id_encuesta, texto_pregunta, tipo) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $id_encuesta, $texto, $tipo);
        $stmt->execute();
        $id_pregunta = $stmt->insert_id;
        $stmt->close();
        echo "        <body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: '¡Pregunta creada!',
                    text: 'La pregunta ha sido creada exitosamente.',
                }).then(() => {
                    window.location = '../vista/admin/vista_admin.php';
                });
            </script>
        </body>";
    }
    return true;
   
}

function obtener_preguntas($conn, $id_encuesta){
    $stmt = $conn->prepare("SELECT id, texto_pregunta, tipo FROM preguntas WHERE id_encuesta = ? ORDER BY id ASC");
    $stmt->bind_param("i", $id_encuesta);
    $stmt->execute();
    $result = $stmt->get_result();
    $preguntas = [];
    while($row = $result->fetch_assoc()) {
        $row['opciones'] = obtenerOpciones($conn, $row['id']); // Agregar opciones a cada pregunta
        $preguntas[] = $row;
    }
    $stmt->close();
    return $preguntas;
}

function obtenerEncuesta($conn, $id_encuesta){
    $stmt = $conn->prepare("SELECT titulo, descripcion, codigo FROM encuestas WHERE id = ?");
    $stmt->bind_param("i", $id_encuesta);
    $stmt->execute();
    $result = $stmt->get_result();
    $encuesta = $result->fetch_assoc(); // <-- Esto convierte a array
    $stmt->close();
    return $encuesta;
}
function eliminar_pregunta($conn, $id_pregunta) {
    // Eliminar primero las opciones relacionadas
    $stmt = $conn->prepare("DELETE FROM opciones_respuesta WHERE id_pregunta = ?");
    $stmt->bind_param("i", $id_pregunta);
    $stmt->execute();
    $stmt->close();

    // Si tienes otra tabla de respuestas de usuarios, eliminar también
    $stmt = $conn->prepare("DELETE FROM respuestas WHERE id_pregunta = ?");
    $stmt->bind_param("i", $id_pregunta);
    $stmt->execute();
    $stmt->close();

    // Finalmente, eliminar la pregunta
    $stmt = $conn->prepare("DELETE FROM preguntas WHERE id = ?");
    $stmt->bind_param("i", $id_pregunta);
    $stmt->execute();
    $stmt->close();
}
function obtenerOpciones($conn, $id_pregunta) {
    $stmt = $conn->prepare("SELECT texto_opcion FROM opciones_respuesta WHERE id_pregunta = ?");
    $stmt->bind_param("i", $id_pregunta);
    $stmt->execute();
    $result = $stmt->get_result();
    $opciones = [];
    while($row = $result->fetch_assoc()) {
        $opciones[] = $row['texto_opcion'];
    }
    $stmt->close();
    return $opciones;
}



?>