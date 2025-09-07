<?php 
function registrar($conn, $data) {
    $nombre = $data['nombre'];
    $celular = $data['celular'];
    $comentario = $data['comentario'];
    $programa = $data['programa'];

    // Verificar si ya existe el celular
    $checkSql = "SELECT id FROM encuesta WHERE celular = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $celular);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        // Ya existe el celular → alerta de duplicado
        echo "
        <body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Número ya registrado',
                    text: 'El número de celular ingresado ya está en uso. Por favor usa otro.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = '../vista/general/votar.php';
                });
            </script>
        </body>
        ";
        return;
    }

    // Insertar si no existe
    $sql = "INSERT INTO encuesta (nombre, celular, comentario, programa) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $nombre, $celular, $comentario, $programa);

    if ($stmt->execute()) {
        echo "
        <body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: '¡Registro exitoso!',
                    text: 'Tu voto fue registrado correctamente.',
                    confirmButtonText: 'Volver al inicio'
                }).then(() => {
                    window.location.href = '../vista/index.php';
                });
            </script>
        </body>
        ";
    } else {
        echo "
        <body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Hubo un problema al registrar tu respuesta.',
                    confirmButtonText: 'Intentar de nuevo'
                }).then(() => {
                    window.location.href = '../vista/index.php';
                });
            </script>
        </body>
        ";
    }
}

function ingresar($conn, $data) {
    $correo = $data['correo'];
    $sql = "SELECT contrasena, id FROM usuarios WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $stmt->bind_result($passwordHash, $id);
    $stmt->fetch();
    $stmt->close();

    //verificar si el usuario existe
    if (!$passwordHash) {
        echo "
        <body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'El correo no existe en la base de datos.',
                    confirmButtonText: 'Intentar de nuevo'
                }).then(() => {
                    window.location.href = '../vista/admin/login_admin.php';
                });
            </script>
        </body>
        ";
        return;
    }else{
        
        if (isset($_POST['password'])) {
            $passwordIngresado = $data['password'];

            if (password_verify($passwordIngresado, $passwordHash)) {
                // Contraseña correcta
                echo "<body>
                    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Acceso concedido',
                            text: 'Has ingresado correctamente.'
                        }).then(() => {
                            window.location = '../vista/admin/vista_admin.php';
                        });
                    </script>
                </body>";
                session_start();
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['id_usuario']= $id;
            } else {
                // Contraseña incorrecta
                echo "<body>
                    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                    <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Acceso denegado',
                            text: 'La contraseña es incorrecta.'
                        }).then(() => {
                            window.location = '../vista/admin/login_admin.php';
                        });
                    </script>
                </body>";
            }
        }
    }
}
// function obtenerVotos($conn) {
//     $sql = "SELECT * FROM encuesta ORDER BY fecha_registro DESC";
//     $result = $conn->query($sql);
//     $votos = [];
//     if ($result->num_rows > 0) {
//         while ($row = $result->fetch_assoc()) {
//             $votos[] = $row;
//         }
//     }
//     return $votos;
// }
function crear_usuario($conn, $data) {
    $username = $data['nombre'];
    $email = $data['correo'];
    $password = password_hash($data['password'], PASSWORD_BCRYPT);
    date_default_timezone_set('America/Bogota');
    $fecha_registro = date('Y-m-d H:i:s');

    // Verificar si ya existe el usuario
    $checkSql = "SELECT id FROM usuarios WHERE correo = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        // Ya existe el usuario → alerta de duplicado
        echo "
        <body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'warning',
                    title: 'Usuario ya registrado',
                    text: 'El correo ingresado ya está en uso. Por favor usa otro.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = '../vista/admin/crear_usuario.php';
                });
            </script>
        </body>
        ";
        return;
    }

    // Insertar si no existe
    $sql = "INSERT INTO usuarios (nombre, correo, contrasena, fecha_registro) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $username, $email, $password, $fecha_registro);

    if ($stmt->execute()) {
        echo "
        <body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: '¡Usuario creado exitosamente!',
                    text: 'El nuevo usuario ha sido registrado correctamente.',
                    confirmButtonText: 'Volver al inicio'
                }).then(() => {
                    window.location.href = '../vista/admin/login_admin.php';
                });
            </script>
        </body>
        ";
    } else {
        echo "
        <body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Hubo un problema al crear el usuario.',
                    confirmButtonText: 'Intentar de nuevo'
                }).then(() => {
                    window.location.href = '../vista/admin/crear_usuario.php';
                });
            </script>
        </body>
        ";
    }
}
?>