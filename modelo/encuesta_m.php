<?php
    function registrar_encuesta($conn, $data){
        session_start(); // asegúrate de que la sesión esté iniciada aquí o en un archivo incluido

        $titulo = $data['titulo'];
        $descripcion = $data['descripcion'];
        $id_usuario = $_SESSION['id_usuario'];

        // Generar un código único de 10 caracteres
        $codigo = bin2hex(random_bytes(5)); // 10 caracteres hexadecimales

        $stmt = $conn->prepare("INSERT INTO encuestas (id_usuario, titulo, descripcion, codigo, fecha_creacion) 
                                VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("isss", $id_usuario, $titulo, $descripcion, $codigo);
        $stmt->execute();
        $stmt->close();

        echo "<body>
                <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: '¡Encuesta creada!',
                        text: 'La encuesta ha sido creada exitosamente. Código: $codigo',
                    }).then(() => {
                        window.location = '../vista/admin/vista_admin.php';
                    });
                </script>
            </body>";

        return true; 
    }



    // function crear_pregunta($conn, $data){
    //     $id_encuesta = $data['id_encuesta'];
    //     $pregunta = $data['pregunta'];
    //     $opciones = $data['opciones']; // Suponiendo que es un array de opciones
    //     $stmt = $conn->prepare("INSERT INTO preguntas (id_encuesta, pregunta) VALUES (?, ?)");
    //     $stmt->bind_param("ss", $id_encuesta, $pregunta);
    //     $stmt->execute();
    //     $id_pregunta = $stmt->insert_id;
    //     $stmt->close();

    //     foreach ($opciones as $opcion) {
    //         $stmt = $conn->prepare("INSERT INTO opciones (id_pregunta, opcion) VALUES (?, ?)");
    //         $stmt->bind_param("ss", $id_pregunta, $opcion);
    //         $stmt->execute();
    //         $stmt->close();
    //     }
    //     return true;
    // }
?>