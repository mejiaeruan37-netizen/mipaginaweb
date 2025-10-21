<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pre-Matrícula Colegio - Funcional PHP/MySQL</title>
    
    <style>
        :root {
            --color-primary: #1e3a8a; 
            --color-secondary: #d4edda; 
            --color-text: #1f2937; 
            --color-light: #f9fafb; 
            --color-verde-bajo: #d4edda; 
            --color-texto-verde: #155724;
            --color-amarillo-limite: #fff3cd; 
            --color-texto-amarillo: #856404;
            --color-rojo-lleno: #f8d7da; 
            --color-texto-rojo: #721c24;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: var(--color-light); 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            align-items: center; 
            padding: 20px; 
            min-height: 100vh; 
        }
        .container { width: 100%; max-width: 650px; }

        /* Contadores */
        #contenedorGeneralContadores { margin-top: 30px; width: 100%; }
        #totalSolicitudesPanel, #cuposSeccionPanel { padding: 15px; background-color: #fff; border-radius: 8px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); border: 1px solid #e5e7eb; margin-bottom: 20px; }
        #totalSolicitudesDisplay { padding: 15px; border-radius: 6px; background-color: var(--color-secondary); color: var(--color-primary); font-size: 1.1em; font-weight: bold; text-align: center; border: 1px solid var(--color-primary); }
        #cuposSeccionPanel h3 { color: var(--color-primary); font-size: 1.2em; margin-bottom: 15px; text-align: center; }
        .contador-lista { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; }
        .contador-item { padding: 10px 15px; border-radius: 6px; font-size: 0.9em; font-weight: bold; color: var(--color-text); min-width: 150px; text-align: center; flex-grow: 1; }
        .contador-item .cupos-restantes { font-size: 1.2em; display: block; margin-top: 3px; }
        .contador-item.verde-bajo { background-color: var(--color-verde-bajo) !important; color: var(--color-texto-verde) !important; border: 1px solid var(--color-texto-verde) !important; }
        .contador-item.amarillo-limite { background-color: var(--color-amarillo-limite) !important; color: var(--color-texto-amarillo) !important; border: 1px solid var(--color-texto-amarillo) !important; }
        .contador-item.rojo-lleno { background-color: var(--color-rojo-lleno) !important; color: var(--color-texto-rojo) !important; border: 1px solid var(--color-texto-rojo) !important; }
        
        /* Formulario */
        .formulario-matricula { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); }
        .formulario-matricula h2 { color: var(--color-primary); border-bottom: 2px solid var(--color-secondary); padding-bottom: 10px; margin-bottom: 5px; }
        fieldset { border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; border-radius: 4px; }
        legend { color: var(--color-primary); font-weight: bold; padding: 0 10px; }
        .input-group { margin-bottom: 15px; }
        .input-row { display: flex; gap: 20px; }
        .input-row > .input-group { flex: 1; }
        .radio-group { display: flex; gap: 20px; align-items: center; margin-top: 5px; }
        .input-group label { display: block; margin-bottom: 5px; font-weight: 600; color: var(--color-text); }
        .input-group input:not([type="radio"]), .input-group select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 16px; }
        .btn-enviar { display: block; width: 100%; padding: 15px; background-color: var(--color-primary); color: white; font-size: 18px; font-weight: bold; border: none; border-radius: 6px; cursor: pointer; }
        .resultado-seccion { margin: 20px 0; padding: 15px; border-radius: 4px; font-weight: bold; text-align: center; border: 1px solid transparent; }
    </style>
</head>
<body>
    
    <div class="container">
        
        <form class="formulario-matricula" id="formMatricula" method="POST" action="procesar_matricula.php">
            <h2>Solicitud de Pre-Matrícula 2026</h2>
            <p>Complete sus datos. La sección se asignará automáticamente (Límite: 20 alumnos por sección).</p>
            
            <fieldset>
                <legend>Datos del Alumno</legend>
                
                <div class="input-row">
                    <div class="input-group">
                        <label for="codigoDisplay">Código de Pre-Matrícula:</label>
                        <input type="text" id="codigoDisplay" value="Cargando..." disabled> 
                        <input type="hidden" name="codigo" id="codigoReal" value=""> 
                    </div>
                    <div class="input-group">
                        <label for="nombre">Nombre Completo del Alumno:</label>
                        <input type="text" id="nombre" name="nombre_alumno" required>
                    </div>
                </div>

                <div class="input-row">
                    <div class="input-group">
                        <label for="fechaNacimiento">Fecha de Nacimiento (DD/MM/AAAA):</label>
                        <input type="date" id="fechaNacimiento" name="fecha_nacimiento" required>
                    </div>
                    <div class="input-group">
                        <label for="dniAlumno">DNI del Alumno:</label>
                        <input type="text" id="dniAlumno" name="dni_alumno" required>
                    </div>
                    <div class="input-group">
                        <label for="edad">Edad:</label>
                        <input type="number" id="edad" name="edad" min="3" max="99" required>
                    </div>
                </div>
                
                <div class="input-group">
                    <label for="lugar">Lugar / Dirección:</label>
                    <input type="text" id="lugar" name="lugar_direccion" required>
                </div>
                
                <div class="input-group">
                    <label>Sexo:</label>
                    <div class="radio-group">
                        <input type="radio" id="masculino" name="sexo" value="M" required>
                        <label for="masculino">Masculino</label>
                        <input type="radio" id="femenino" name="sexo" value="F">
                        <label for="femenino">Femenino</label>
                    </div>
                </div>

                <div class="input-group">
                    <label for="grado">Grado a Matricular:</label>
                    <select id="grado" name="grado" required>
                        <option value="">Seleccione el Grado</option>
                        <option value="7mo">7mo Grado </option>
                        <option value="8vo">8vo Grado </option>
                        <option value="9no">9no Grado </option>
                    </select>
                </div>
                
                <div class="input-row">
                     <div class="input-group">
                        <label for="repite">Repite:</label>
                        <select id="repite" name="repite" required>
                            <option value="NO">No</option>
                            <option value="SI">Si</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="retrasada">Retrasada:</label>
                        <select id="retrasada" name="retrasada" required>
                            <option value="NO">No</option>
                            <option value="SI">Si</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="jornada">Jornada:</label>
                        <select id="jornada" name="jornada" required>
                            <option value="matutina">Matutina</option>
                            <option value="vespertina">Vespertina</option>
                        </select>
                    </div>
                </div>

                <div class="input-group">
                    <label for="seccionAsignadaDisplay">Sección Asignada (Confirmación):</label>
                    <input type="text" id="seccionAsignadaDisplay" name="seccion_asignada_display" value="Automática" disabled>
                </div>
                
            </fieldset>

            <fieldset>
                <legend>Contacto del Padre/Tutor</legend>
                   <div class="input-group">
                    <label for="nombreTutor">Nombre del Padre o Tutor:</label>
                    <input type="text" id="nombreTutor" name="nombre_tutor" required>
                </div>
                <div class="input-group">
                    <label for="dni">DNI / Identificación del Tutor:</label>
                    <input type="text" id="dni" name="dni_tutor" required>
                </div>
                <div class="input-group">
                    <label for="telefono">Teléfono Padre:</label>
                    <input type="tel" id="telefono" name="telefono_tutor" required>
                </div>
                <div class="input-group">
                    <label for="email">Correo Electrónico:</label>
                    <input type="email" id="email" name="email_tutor" required>
                </div>
            </fieldset>

            <div id="asignacionResultado" class="resultado-seccion">
                La sección se asignará automáticamente al presionar GUARDAR.
            </div>
            
            <button type="submit" class="btn-enviar">GUARDAR PRE-MATRÍCULA</button>
            <button type="button"  id="btnImprimirComprobante" class="btn-accion btn-imprimir-ticket"style="display:true;" 
>
    🖨️ Imprimir Comprobante 
</button>
    
    
    <div class="container">
        <div id="contenedorGeneralContadores">
            
            <div id="totalSolicitudesPanel">
                <h3>Total de Solicitudes Procesadas</h3>
                <div class="total-item" id="totalSolicitudesDisplay">
                    Cargando...
                </div>
            </div>
            
            <div id="cuposSeccionPanel">
                <h3>Estado de Cupos por Sección (Máx: 20)</h3>
                <div class="contador-lista">
                    Cargando cupos...
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>