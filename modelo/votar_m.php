<?php
    function ingresar($conn, $codigo) {
    // Validar el código en la base de datos
    $stmt = $conn->prepare("SELECT id FROM encuestas WHERE codigo = ?");
    $stmt->bind_param("s", $codigo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Código válido → redirigir a la encuesta
        $row = $result->fetch_assoc();
        $id_encuesta = $row['id'];

        echo "<body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Acceso permitido',
                    text: 'Bienvenido a la encuesta.'
                }).then(() => window.location.href = '../vista/general/votar.php?id=$id_encuesta');
            </script>
        </body>";
        exit();
    } else {
        // Código inválido → mostrar error
        echo "<body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Código de encuesta inválido. Inténtalo de nuevo.'
                }).then(() => window.location.href = '../vista/general/login_votante.php');
            </script>
        </body>";
        exit();
    }
}

    function guardarRespuestas($conn, $id_encuesta, $respuestas, $comentario = null) {
        try {
            // Iniciar transacción para mayor seguridad
            $conn->begin_transaction();

            // Preparar sentencia
            $stmt = $conn->prepare("
                INSERT INTO respuestas (id_pregunta, respuesta_texto, comentario, fecha_respuesta) 
                VALUES (?, ?, ?, NOW())
            ");

            foreach ($respuestas as $id_pregunta => $respuesta) {
                // Seguridad: limpiar la respuesta
                $respuesta = trim($respuesta);

                // Si está vacío, no guardar
                if ($respuesta === "") continue;

                $stmt->bind_param("iss", $id_pregunta, $respuesta, $comentario);
                $stmt->execute();
            }

            $conn->commit();

            echo "<body>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: '¡Encuesta enviada!',
                        text: 'Gracias por tu participación.'
                    }).then(() => window.location.href = '../controlador/votar_c.php?accion=salir');
                </script>
            </body>";
            exit();
        } catch (Exception $e) {
            $conn->rollback();

            echo "<body>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Hubo un problema al guardar tus respuestas. Inténtalo de nuevo.'
                    }).then(() => window.location.href = '../vista/index.php');
                </script>
            </body>";
            exit();
        }
    }



?>