<?php
header('Content-Type: application/json');

// ----------------------------------------------------
// 1. CONFIGURACIÓN DE BASE DE DATOS
// ¡ASEGÚRATE DE CAMBIAR ESTAS CREDENCIALES!
// ----------------------------------------------------
$servername = "localhost";
$username = "root"; // Tu usuario de MySQL
$password = "";     // Tu contraseña de MySQL
$dbname = "prematricula"; // El nombre de tu base de datos

// ----------------------------------------------------
// 2. RANGOS DE EDAD Y CONFIGURACIÓN DE SECCIONES
// ----------------------------------------------------
const CUPOS_MAXIMOS = 20;

// Lista de posibles secciones por grado, incluyendo la nueva sección 'C'
$secciones_config = [
    '7mo' => ['7mo A', '7mo B', '7mo C'], 
    '8vo' => ['8vo A', '8vo B', '8vo C'], 
    '9no' => ['9no A', '9no B', '9no C'], 
];

// Mapeo de jornada a sección preferida (para menores de 18)
$jornada_map = [
    'matutina' => 'A',
    'vespertina' => 'B',
];


// Conexión a la base de datos
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => "Error de conexión a la BD: " . $e->getMessage()]);
    exit();
}

// ----------------------------------------------------
// 3. RECUPERACIÓN DE DATOS DEL FORMULARIO
// ----------------------------------------------------
$codigo = $_POST['codigo'] ?? null;
$nombre_alumno = $_POST['nombre_alumno'] ?? '';
$fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
$dni_alumno = $_POST['dni_alumno'] ?? '';
$edad_alumno = (int)($_POST['edad'] ?? 0);
$sexo = $_POST['sexo'] ?? '';
$lugar_direccion = $_POST['lugar_direccion'] ?? '';
$grado = $_POST['grado'] ?? '';
$repite = $_POST['repite'] ?? 'NO';
$retrasada = $_POST['retrasada'] ?? 'NO';
$jornada = $_POST['jornada'] ?? '';
$nombre_tutor = $_POST['nombre_tutor'] ?? '';
$dni_tutor = $_POST['dni_tutor'] ?? '';
$telefono_tutor = $_POST['telefono_tutor'] ?? '';
$email_tutor = $_POST['email_tutor'] ?? '';
$seccion_asignada = ''; 
$log_asignacion = ''; // Variable para detallar el proceso

// ----------------------------------------------------
// 4. VERIFICAR DNI DUPLICADO
// ----------------------------------------------------
try {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM matriculas WHERE dni_alumno = :dni");
    $stmt->bindParam(':dni', $dni_alumno);
    $stmt->execute();
    if ($stmt->fetchColumn() > 0) {
        echo json_encode(['success' => false, 'message' => "ERROR: El DNI del alumno ($dni_alumno) ya se encuentra registrado."]);
        exit();
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => "Error al verificar DNI: " . $e->getMessage()]);
    exit();
}

// ----------------------------------------------------
// 5. OBTENER CUPOS ACTUALES
// ----------------------------------------------------
$cupos_ocupados = [];
try {
    // Cuenta la matrícula por sección en todos los grados relevantes
    $stmt = $conn->prepare("SELECT seccion_asignada, COUNT(*) as ocupados FROM matriculas GROUP BY seccion_asignada");
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $cupos_ocupados[$row['seccion_asignada']] = (int)$row['ocupados'];
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => "Error al obtener cupos: " . $e->getMessage()]);
    exit();
}


// ----------------------------------------------------
// 6. LÓGICA DE ASIGNACIÓN DE SECCIÓN
// ----------------------------------------------------

$secciones_disponibles = $secciones_config[$grado] ?? [];

// A. ASIGNACIÓN ESPECIAL PARA MAYORES DE 18 (SECCIÓN 'C')
if ($edad_alumno >= 18) {
    $seccion_mayor = $grado . ' C'; 
    $ocupados = $cupos_ocupados[$seccion_mayor] ?? 0;

    if ($ocupados < CUPOS_MAXIMOS) {
        $seccion_asignada = $seccion_mayor;
        $log_asignacion = "Asignado automáticamente a Sección 'C' por ser mayor de 18 años.";
    } else {
        echo json_encode(['success' => false, 'message' => "ERROR: El alumno tiene $edad_alumno años, pero la sección '$seccion_mayor' está llena (Máx: " . CUPOS_MAXIMOS . ")."]);
        exit();
    }
} 
// B. ASIGNACIÓN REGULAR PARA MENORES DE 18 (SECCIONES 'A' y 'B')
else { 
    $seccion_preferida = $grado . ' ' . ($jornada_map[$jornada] ?? 'A');
    $seccion_alternativa = $grado . ' ' . (($jornada_map[$jornada] == 'A') ? 'B' : 'A');
    
    // Intenta la sección preferida
    $ocupados_pref = $cupos_ocupados[$seccion_preferida] ?? 0;
    if ($ocupados_pref < CUPOS_MAXIMOS) {
        $seccion_asignada = $seccion_preferida;
        $log_asignacion = "Asignado a la sección preferida '$seccion_preferida' para la jornada $jornada.";

    } else {
        // Intenta la sección alternativa
        $ocupados_alt = $cupos_ocupados[$seccion_alternativa] ?? 0;
        if ($ocupados_alt < CUPOS_MAXIMOS) {
            $seccion_asignada = $seccion_alternativa;
            $log_asignacion = "La sección preferida ('$seccion_preferida') estaba llena. Asignado a la alternativa '$seccion_alternativa'.";
        } else {
            // No hay cupo en A ni en B
            echo json_encode(['success' => false, 'message' => "ERROR: Las secciones 'A' y 'B' para el grado $grado están llenas (Máx: " . CUPOS_MAXIMOS . "). No se puede matricular."]);
            exit();
        }
    }
}


// ----------------------------------------------------
// 7. INSERCIÓN EN BASE DE DATOS
// ----------------------------------------------------

if ($seccion_asignada) {
    $sql = "INSERT INTO matriculas (
        codigo, grado, jornada, seccion_asignada, nombre_alumno, dni_alumno, fecha_nacimiento, edad, sexo, 
        lugar_direccion, repite, retrasada, nombre_tutor, dni_tutor, telefono_tutor, email_tutor
    ) VALUES (
        :codigo, :grado, :jornada, :seccion_asignada, :nombre_alumno, :dni_alumno, :fecha_nacimiento, :edad, :sexo, 
        :lugar_direccion, :repite, :retrasada, :nombre_tutor, :dni_tutor, :telefono_tutor, :email_tutor
    )";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':codigo', $codigo);
        $stmt->bindParam(':grado', $grado);
        $stmt->bindParam(':jornada', $jornada);
        $stmt->bindParam(':seccion_asignada', $seccion_asignada);
        $stmt->bindParam(':nombre_alumno', $nombre_alumno);
        $stmt->bindParam(':dni_alumno', $dni_alumno);
        $stmt->bindParam(':fecha_nacimiento', $fecha_nacimiento);
        $stmt->bindParam(':edad', $edad_alumno);
        $stmt->bindParam(':sexo', $sexo);
        $stmt->bindParam(':lugar_direccion', $lugar_direccion);
        $stmt->bindParam(':repite', $repite);
        $stmt->bindParam(':retrasada', $retrasada);
        $stmt->bindParam(':nombre_tutor', $nombre_tutor);
        $stmt->bindParam(':dni_tutor', $dni_tutor);
        $stmt->bindParam(':telefono_tutor', $telefono_tutor);
        $stmt->bindParam(':email_tutor', $email_tutor);
        
        $stmt->execute();

        // Éxito: DEVOLVER TODOS LOS DATOS NECESARIOS PARA EL TICKET DE IMPRESIÓN
        echo json_encode([
            'success' => true,
            'message' => $log_asignacion . " Registro completo.",
            'grado' => $grado,
            'seccion_asignada' => $seccion_asignada,
            'codigo' => $codigo,
            
            // Datos del alumno para el ticket
            'nombre_alumno' => $nombre_alumno,
            'dni_alumno' => $dni_alumno,
            'edad_alumno' => $edad_alumno,
            'fecha_nacimiento' => $fecha_nacimiento, // Agregado para el ticket
            
            // Datos del tutor para el ticket
            'nombre_tutor' => $nombre_tutor,
            'telefono_tutor' => $telefono_tutor
        ]);

    } catch (PDOException $e) {
        // Error de inserción (ej. DNI duplicado, o error de SQL)
        echo json_encode(['success' => false, 'message' => "Error al guardar la matrícula: " . $e->getMessage()]);
    }
} else {
    // Si por alguna razón la asignación falló sin un error específico
    echo json_encode(['success' => false, 'message' => "ERROR: No se pudo asignar una sección. Revise la lógica interna."]);
}

$conn = null;
?>