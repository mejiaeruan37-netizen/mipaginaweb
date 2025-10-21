<?php
// =========================================================
// == contadores.php: FUNCIÓN DE CONEXIÓN Y CONTADORES      ==
// =========================================================

// Configuración de la base de datos
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');      // <--- ¡REVISA TUS CREDENCIALES!
define('DB_PASSWORD', '');          // <--- ¡REVISA TUS CREDENCIALES!
define('DB_NAME', 'prematricula'); // <--- ¡REVISA EL NOMBRE DE TU DB!
const CUPOS_TOTALES = 20;

// 1. Conexión a la base de datos
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['error' => "Fallo en la conexión: " . $conn->connect_error . " - Revisa tus credenciales."]);
        exit();
    }
}

// Lista de posibles secciones por grado, incluyendo la nueva sección 'C'
// Lista de posibles secciones por grado, incluyendo la nueva sección 'C'
$secciones_config = [
    '7mo' => ['7mo A', '7mo B', '7mo C'], 
    '8vo' => ['8vo A', '8vo B', '8vo C'], 
    '9no' => ['9no A', '9no B', '9no C'], 
];
// ... (Se eliminó la referencia a ADULTOS ÚNICA de esta configuración)

// Función que obtiene y calcula los contadores (sin imprimir nada)
function obtenerContadores($conn, $secciones_config) {
    global $CUPOS_TOTALES;
    
    $datos_secciones = [];
    $total_solicitudes = 0;

    if ($conn->connect_error) {
        return ['total_solicitudes' => 0, 'secciones' => []];
    }

    $sql = "SELECT seccion_asignada, COUNT(*) AS ocupados FROM matriculas GROUP BY seccion_asignada";
    $result = $conn->query($sql);

    $contadores_db = [];
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $contadores_db[$row['seccion_asignada']] = (int)$row['ocupados'];
            $total_solicitudes += (int)$row['ocupados'];
        }
    }

    // Calcular el estado de cada sección
    foreach ($secciones_config as $grado => $secciones) {
        foreach ($secciones as $nombre_seccion) {
            $ocupados = $contadores_db[$nombre_seccion] ?? 0;
            $disponibles = CUPOS_TOTALES - $ocupados;
            
            $clase_css = 'verde-bajo';
            if ($ocupados >= CUPOS_TOTALES) {
                $clase_css = 'rojo-lleno';
            } elseif ($ocupados >= CUPOS_TOTALES * 0.75) {
                $clase_css = 'amarillo-limite';
            }

            $datos_secciones[] = [
                'nombre' => $nombre_seccion,
                'grado' => $grado,
                'ocupados' => $ocupados,
                'capacidad' => CUPOS_TOTALES,
                'disponibles' => $disponibles,
                'clase_css' => $clase_css
            ];
        }
    }

    return [
        'total_solicitudes' => $total_solicitudes,
        'secciones' => $datos_secciones
    ];
}


// Si este archivo es llamado directamente por AJAX, imprime el JSON
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    $datos = obtenerContadores($conn, $secciones_config);
    header('Content-Type: application/json');
    echo json_encode($datos);
    exit();
}
?>