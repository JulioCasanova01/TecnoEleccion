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
        echo"<body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'ID de encuesta no proporcionado.'
                }).then(() => {
                    window.location.href = 'vista_admin.php';
                });
            </script>
        </body>";
        exit();
    }

    // Procesar formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $texto = $_POST['texto'];
        $tipo = $_POST['tipo'];

        registrar_pregunta($conn, [
            'id_encuesta' => $id_encuesta,
            'texto' => $texto,
            'tipo' => $tipo
        ]);
    }

    // Obtener preguntas existentes
    $preguntas = obtener_preguntas($conn, $id_encuesta);
    
    $encuesta= obtenerEncuesta($conn, $id_encuesta);
    if (!$encuesta) {
        echo"<body>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Encuesta no encontrada.'
                }).then(() => {
                    window.location.href = 'vista_admin.php';
                });
            </script>
        </body>";
        exit();
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Pregunta</title>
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
        margin-bottom: 10px;
    }

    header p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1rem;
    }

    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        padding: 30px;
        margin: auto;
        max-width: 1000px;
        animation: fadeIn 0.8s ease-out;
        margin-bottom: 25px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    form .input-group {
        margin-bottom: 15px;
    }

    label {
        display: block;
        margin-bottom: 6px;
        font-weight: 600;
        font-size: 0.9rem;
        color: #374151;
    }

    input, select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 12px;
        font-size: 0.95rem;
        outline: none;
        transition: border 0.3s;
    }
    textarea {
        width: 97.5%;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 12px;
        font-size: 0.95rem;
        outline: none;
        transition: border 0.3s;
        resize: vertical;
        min-height: 80px;
        max-height: 200px;
    }

    input:focus, select:focus, textarea:focus {
        border-color: #ef4444;
    }

    .btn {
        background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
        color: white;
        border: none;
        padding: 12px 18px;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        width: 100%;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th, td {
        padding: 14px 16px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 0.95rem;
    }

    th {
        background: #ef4444;
        color: #fff;
        font-weight: 600;
    }

    tr:hover {
        background: #fef3c7;
    }
    .btn-accion {
        background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
        color: white;
        border: none;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        margin-right: 5px;
        width: auto;
    }

    .btn-accion:hover {
        transform: translateY(-1px);
        box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
    }
    .btn-regresar {
        background:  #ef4444;
        color: white;
        border: none;
        padding: 12px 18px;
        border-radius: 12px;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        text-align: center;
        width: 100%;
    }
</style>
</head>
<body>
    <header>
        <h1><i class="fa-solid fa-plus"></i> Crear Nueva Pregunta</h1>
        <h2>Encuesta: <?= $encuesta['titulo']; ?></h2>
        <p>Agrega y visualiza preguntas de la encuesta seleccionada</p>
        <!--Boton para regresar a vista_admin.php-->
        <a href="vista_admin.php" class="btn-regresar" style="width:auto; margin-top:10px;"><i class="fa-solid fa-arrow-left"></i> Regresar al Panel</a>
    </header>

    <div class="card">
        <form action="../../controlador/encuesta_c.php?accion=crear_pregunta" method="POST" id="formPregunta">
            <div class="input-group">
                <label for="texto">Texto de la Pregunta</label>
                <textarea name="texto" id="texto" rows="3" required></textarea>
                <input type="hidden" name="id_encuesta" value="<?= $id_encuesta; ?>">
            </div>

            <div class="input-group">
                <label for="tipo">Tipo de Pregunta</label>
                <select name="tipo" id="tipo" required>
                    <option value="" disabled selected>-- Selecciona el tipo de pregunta --</option>
                    <option value="opcion_multiple">Opción Múltiple</option>
                    <option value="texto">Respuesta Abierta</option>
                    <option value="booleano">Sí / No</option>
                </select>
            </div>

            <!-- Bloque dinámico de opciones -->
            <div class="input-group" id="opcionesContainer" style="display:none;">
                <label>Opciones</label>
                <div id="opcionesList">
                    <!-- Inputs dinámicos aparecerán aquí -->
                </div>
                <button type="button" class="btn" id="agregarOpcion" style="width:auto; margin-top:10px;">
                    <i class="fa-solid fa-plus"></i> Agregar Opción
                </button>
            </div>

            <button type="submit" class="btn" style="margin-top:20px;"><i class="fa-solid fa-save"></i> Guardar Pregunta</button>
        </form>
    </div>


    <div class="card">
        <h2><i class="fa-solid fa-table"></i> Preguntas Existentes</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Texto</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php $numero = 1; ?>
                <?php if(count($preguntas) > 0): ?>
                    <?php foreach($preguntas as $pregunta): ?>
                        <tr>
                            <td><?= $numero++; ?></td>
                            <td><?= htmlspecialchars($pregunta['texto_pregunta']); ?></td>
                            <td><?= ucfirst(str_replace('_',' ',$pregunta['tipo'])); ?></td>
                            <td>
                                <a href="#" class="btn-accion btn-editar"
                                data-id="<?= $pregunta['id']; ?>"
                                data-texto="<?= htmlspecialchars($pregunta['texto_pregunta']); ?>"
                                data-tipo="<?= $pregunta['tipo']; ?>"
                                data-opciones='<?= json_encode($pregunta['opciones']); ?>'>
                                <i class="fa-solid fa-edit"></i> Editar
                                </a>
                                <a href="#" class="btn-accion" onclick="confirmar()"><i class="fa-solid fa-trash"></i> Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="3">No hay preguntas creadas para esta encuesta.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script>
        function confirmar() {
        //confirmar con sweetalert2
        event.preventDefault(); // Evitar el envío inmediato del formulario
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Esta acción no se puede deshacer.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href ="../../controlador/encuesta_c.php?accion=eliminar_pregunta&id=<?= $pregunta['id']; ?>&id_encuesta=<?= $id_encuesta; ?>;";
            }
        })
        }
    </script>
    <script>
        // Declaraciones iniciales
        const form = document.getElementById('formPregunta');
        const textoInput = document.getElementById('texto');
        const tipoSelect = document.getElementById('tipo');
        const opcionesContainer = document.getElementById('opcionesContainer');
        const opcionesList = document.getElementById('opcionesList');
        const agregarOpcionBtn = document.getElementById('agregarOpcion');
        let editId = null;

        // Función para agregar opciones
        function agregarOpcion(valor = '') {
            const div = document.createElement('div');
            div.style.marginBottom = '10px';
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'opciones[]';
            input.value = valor;
            input.placeholder = 'Escribe una opción';
            input.required = true;
            input.style.width = '90%';
            input.style.display = 'inline-block';
            input.style.marginRight = '5px';

            const eliminarBtn = document.createElement('button');
            eliminarBtn.type = 'button';
            eliminarBtn.innerHTML = '<i class="fa-solid fa-trash"></i>';
            eliminarBtn.style.background = '#ef4444';
            eliminarBtn.style.color = '#fff';
            eliminarBtn.style.border = 'none';
            eliminarBtn.style.padding = '8px';
            eliminarBtn.style.borderRadius = '8px';
            eliminarBtn.style.cursor = 'pointer';
            eliminarBtn.addEventListener('click', () => div.remove());

            div.appendChild(input);
            div.appendChild(eliminarBtn);
            opcionesList.appendChild(div);
        }

        // Mostrar/ocultar opciones según tipo
        tipoSelect.addEventListener('change', function() {
            if (this.value === 'opcion_multiple' || this.value === 'booleano') {
                opcionesContainer.style.display = 'block';
                if (this.value === 'booleano' && opcionesList.children.length === 0) {
                    agregarOpcion('Sí');
                    agregarOpcion('No');
                    agregarOpcionBtn.style.display = 'none';
                } else if(this.value === 'opcion_multiple') {
                    agregarOpcionBtn.style.display = 'inline-block';
                }
            } else {
                opcionesContainer.style.display = 'none';
                opcionesList.innerHTML = '';
            }
        });

        // Botón agregar opción
        agregarOpcionBtn.addEventListener('click', () => agregarOpcion());

        // Botones de edición
        document.querySelectorAll('.btn-editar').forEach(btn => {
            btn.addEventListener('click', function() {
                editId = this.dataset.id;
                textoInput.value = this.dataset.texto;
                tipoSelect.value = this.dataset.tipo;

                opcionesList.innerHTML = '';

                if(tipoSelect.value === 'opcion_multiple' || tipoSelect.value === 'booleano') {
                    opcionesContainer.style.display = 'block';

                    // Cargar las opciones existentes
                    let opciones = JSON.parse(this.dataset.opciones || '[]');
                    opciones.forEach(op => agregarOpcion(op));

                    // Para booleano, no permitir agregar más opciones
                    if(tipoSelect.value === 'booleano') {
                        agregarOpcionBtn.style.display = 'none';
                    } else {
                        agregarOpcionBtn.style.display = 'inline-block';
                    }
                } else {
                    opcionesContainer.style.display = 'none';
                }

                form.querySelector('button[type="submit"]').innerText = 'Actualizar Pregunta';
            });
        });

        // Envío del formulario para editar
        form.addEventListener('submit', function(e){
            if(editId){
                e.preventDefault();
                const formData = new FormData(form);
                formData.append('id_pregunta', editId);

                fetch('../../controlador/encuesta_c.php?accion=actualizar_pregunta', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success){
                        Swal.fire({
                            icon: 'success',
                            title: 'Pregunta actualizada',
                            text: 'La pregunta ha sido modificada exitosamente.'
                        }).then(() => window.location.reload());
                    } else {
                        alert('Error al actualizar la pregunta');
                    }
                });
            }
        });
    </script>



</body>
</html>
