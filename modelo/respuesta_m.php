<?php
function obtenerResultados($conn, $id_encuesta) {
    // Obtener preguntas
    $stmt = $conn->prepare("SELECT * FROM preguntas WHERE id_encuesta = ?");
    $stmt->bind_param("i", $id_encuesta);
    $stmt->execute();
    $preguntas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $resultados = [];

    foreach ($preguntas as $pregunta) {
        $id_pregunta = $pregunta['id'];

        // Traer respuestas de esa pregunta
        $stmt = $conn->prepare("SELECT respuesta_texto, COUNT(*) as total FROM respuestas WHERE id_pregunta = ? GROUP BY respuesta_texto");
        $stmt->bind_param("i", $id_pregunta);
        $stmt->execute();
        $respuestas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $resultados[] = [
            'pregunta' => $pregunta['texto_pregunta'],
            'tipo' => $pregunta['tipo'],
            'respuestas' => $respuestas
        ];
    }

    return $resultados;
}


?>