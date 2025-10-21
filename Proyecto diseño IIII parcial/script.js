// ======================================
// == script.js: LÓGICA JAVASCRIPT      ==
// ======================================

// --- FUNCIÓN PARA GENERAR E IMPRIMIR EL TICKET ESTILIZADO (DISEÑO PREMIUM SIN PAGO) ---
function imprimirTicket(data) {
    // Formato de fecha y hora para el ticket (dd/mm/yyyy hh:mm)
    const fechaActual = new Date().toLocaleDateString('es-ES', { 
        day: '2-digit', 
        month: '2-digit', 
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    
    // Verificación de datos esenciales
    if (!data.nombre_alumno || !data.codigo) {
        console.error("Faltan datos clave para generar el ticket.");
        return;
    }

    // Contenido HTML con ESTILO DE TICKET MÁS ELABORADO
    const ticketHTML = `
        <style>
            @media print {
                /* Asegura márgenes mínimos */
                @page { margin: 5mm; } 
                
                body { 
                    /* Usamos Courier para el efecto ticket */
                    font-family: 'Courier New', monospace; 
                    font-size: 10pt; 
                    color: #000; 
                    width: 100%;
                    padding: 0;
                    margin: 0;
                }
                .ticket-container { 
                    width: 65mm; /* Ancho un poco más generoso */
                    max-width: 350px;
                    margin: 0 auto; 
                    padding: 0; 
                    text-align: left;
                    
                    /* Efecto de ticket (fondo sutil y borde) */
                    background-color: #fff9e6; /* Fondo amarillento/crema */
                    border: 1px solid #aaa;
                    box-shadow: 0 0 0 1px #eee inset; /* Sombra interior sutil */
                }
                
                /* Sección Superior - Título Principal */
                .ticket-header {
                    background-color: #1e3a8a; /* Color Primario del Formulario */
                    color: white;
                    padding: 8px 0;
                    text-align: center;
                    margin-bottom: 5px;
                }
                .ticket-header h3 { 
                    margin: 0; 
                    font-size: 14pt; 
                    font-weight: 900; 
                    letter-spacing: 1px;
                }
                .ticket-header p {
                    font-size: 8pt;
                    margin: 0;
                }

                /* Contenido */
                .ticket-body {
                    padding: 10px 10mm; /* Espaciado interno para el contenido */
                }

                .line { 
                    /* Separador de puntos moderno */
                    border-bottom: 2px dotted #555; 
                    margin: 8px 0; 
                }
                .data-row { 
                    display: flex; 
                    justify-content: space-between; 
                    margin: 3px 0; 
                    line-height: 1.3;
                }
                .data-row span:first-child { 
                    white-space: nowrap; 
                    padding-right: 10px;
                    color: #555; /* Texto descriptivo más apagado */
                }
                .bold { 
                    font-weight: bold; 
                    color: #000;
                    font-size: 10.5pt;
                }
                
                /* Sección de Código Grande */
                .destacado-pago {
                    text-align: center; 
                    margin: 15px 0;
                    padding: 10px 0;
                    background-color: #d4edda; /* Verde bajo del theme */
                    border-radius: 4px;
                }
                .destacado-pago .label {
                    font-size: 9pt;
                    color: #155724;
                    margin-bottom: 5px;
                }
                .destacado-pago .codigo-grande {
                    font-size: 20pt; 
                    font-weight: 900;
                    color: #1e3a8a; /* Color Primario */
                }

                /* Pie de página */
                .footer {
                    margin-top: 15px;
                    font-size: 8pt;
                    text-align: center;
                    border-top: 1px solid #aaa;
                    padding: 8px 0;
                    color: #777;
                }
            }
        </style>
        <div class="ticket-container">
            <div class="ticket-header">
                <h3>COLEGIO XYZ</h3>
                <p>COMPROBANTE DE PRE-MATRÍCULA 2026</p>
            </div>
            
            <div class="ticket-body">
                
                <div class="destacado-pago">
                    <div class="label">CÓDIGO DE REGISTRO</div>
                    <div class="codigo-grande">${data.codigo}</div>
                </div>

                <div class="line"></div>
                
                <div class="data-row"><span>EMITIDO:</span> <span>${fechaActual}</span></div>
                <div class="data-row"><span>GRADO:</span> <span class="bold">${data.grado}</span></div>
                <div class="data-row"><span>SECCIÓN:</span> <span class="bold">${data.seccion_asignada}</span></div>
                <div class="line"></div>
                
                <div class="data-row"><span>ALUMNO:</span> <span class="bold">${data.nombre_alumno || 'N/A'}</span></div>
                <div class="data-row"><span>DNI ALUMNO:</span> <span>${data.dni_alumno || 'N/A'}</span></div>
                <div class="data-row"><span>EDAD:</span> <span>${data.edad_alumno || 'N/A'} AÑOS</span></div>
                <div class="line"></div>
                
                <div class="data-row"><span>TUTOR:</span> <span>${data.nombre_tutor || 'N/A'}</span></div>
                <div class="data-row"><span>TELÉFONO:</span> <span>${data.telefono_tutor || 'N/A'}</span></div>

                <div class="line"></div>
                
            </div>

            <div class="footer">
                <p>ESTE COMPROBANTE NO ES FACTURA. SU CUPO HA SIDO RESERVADO.</p>
            </div>
        </div>
    `;

    // Abre, escribe, imprime y cierra la ventana
    const printWindow = window.open('', '_blank');
    printWindow.document.write('<html><head><title>Comprobante de Matrícula</title></head><body>');
    printWindow.document.write(ticketHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    
    printWindow.onload = function() {
        printWindow.print();
    };
}


// ESTO ASEGURA QUE EL SCRIPT SE EJECUTE SOLO CUANDO EL HTML ESTÉ CARGADO
document.addEventListener('DOMContentLoaded', function() {
    
    const CUPOS_TOTALES = 20; 
    const formMatricula = document.getElementById('formMatricula');
    const contadorListaDiv = document.querySelector('.contador-lista');
    const totalSolicitudesDisplay = document.getElementById('totalSolicitudesDisplay');
    const resultadoDiv = document.getElementById('asignacionResultado');
    const seccionDisplay = document.getElementById('seccionAsignadaDisplay');
    const codigoDisplay = document.getElementById('codigoDisplay');
    const codigoReal = document.getElementById('codigoReal');
    const btnEnviar = document.querySelector('.btn-enviar');

    // ⬇️ VARIABLES CLAVE PARA LA IMPRESIÓN
    const btnImprimir = document.getElementById('btnImprimirComprobante'); 
    let ultimaMatriculaData = null; // Almacena los datos de la última matrícula exitosa
    // ⬆️ VARIABLES
    
    // RANGOS DE EDAD ACTUALIZADOS
    const RANGOS_EDAD = {
        '7mo': { min: 11, max: 13 }, 
        '8vo': { min: 13, max: 15 }, 
        '9no': { min: 15, max: 17 }  
    };

    // --- 1. FUNCIÓN PARA MOSTRAR CONTADORES (Llama a contadores.php) ---
    function mostrarContadores() {
        fetch('contadores.php') 
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error HTTP: ${response.status} - Verifique que contadores.php exista.`);
                }
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    console.error("Error del servidor (PHP/MySQL):", data.error);
                    totalSolicitudesDisplay.innerHTML = "Error de conexión a la base de datos.";
                    codigoDisplay.value = "ERROR";
                    return;
                }
                
                // A. Total de Solicitudes
                totalSolicitudesDisplay.innerHTML = `
                    ${data.total_solicitudes} Solicitud${data.total_solicitudes === 1 ? '' : 'es'} Procesadas
                    <span class="cupos-restantes">${data.total_solicitudes}</span>
                `;
                
                // B. Asignación del Siguiente Código de Matrícula
                const siguienteCodigoNum = data.total_solicitudes + 1;
                const siguienteCodigoStr = siguienteCodigoNum.toString().padStart(4, '0');
                
                codigoDisplay.value = siguienteCodigoStr;
                codigoReal.value = siguienteCodigoStr;
                
                // C. Contadores por Sección
                contadorListaDiv.innerHTML = '';
                data.secciones.forEach(seccion => {
                    const item = document.createElement('div');
                    item.className = `contador-item ${seccion.clase_css}`;

                    item.innerHTML = `
                        ${seccion.nombre}: 
                        <span class="cupos-restantes">${seccion.ocupados}/${seccion.capacidad}</span> 
                    `;
                    contadorListaDiv.appendChild(item);
                });

            })
            .catch(error => {
                console.error('Error al cargar datos (Fetch):', error);
                totalSolicitudesDisplay.innerHTML = "Error al cargar los datos de cupos. Ver consola (F12).";
                codigoDisplay.value = "ERROR";
            });
    }

    // --- 2. FUNCIÓN PARA VALIDAR LA EDAD (Frontend) ---
    function validarEdad(grado, edad) {
        const edadNum = parseInt(edad);
        
        // Permite el envío si tiene 18 años o más. El PHP asigna la sección 'C'.
        if (edadNum >= 18) {
            return true; 
        }

        const rango = RANGOS_EDAD[grado];
        
        if (!rango) return true; 

        if (edadNum >= rango.min && edadNum <= rango.max) {
            return true;
        } else {
            resultadoDiv.innerHTML = `❌ ERROR: La edad para **${grado}** debe ser de ${rango.min} a ${rango.max} años. El alumno tiene ${edadNum} años.`;
            resultadoDiv.style.backgroundColor = 'var(--color-rojo-lleno)'; 
            resultadoDiv.style.color = 'var(--color-texto-rojo)';
            return false;
        }
    }
    
    // Llamar a la función de contadores solo después de que el DOM esté listo
    mostrarContadores(); 

    // --- 3. MANEJADOR DEL ENVÍO (USANDO FETCH) ---
    formMatricula.addEventListener('submit', function(event) {
        event.preventDefault();

        const grado = document.getElementById('grado').value;
        const edad = document.getElementById('edad').value;
        
        resultadoDiv.style.backgroundColor = 'transparent';
        resultadoDiv.style.color = 'initial';

        if (!validarEdad(grado, edad)) {
            return;
        }
        
        const formData = new FormData(this);

        btnEnviar.disabled = true;
        btnEnviar.textContent = 'Procesando...';

        fetch('procesar_matricula.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`Error de servidor: ${response.status} - La solicitud no pudo completarse.`);
            }
            return response.json(); 
        })
        .then(data => {
            
            let mensaje = '';
            
            if (data.success) {
                mensaje = `✅ MATRÍCULA EXITOSA:\n\nAlumno registrado en:\nGRADO: ${data.grado}\nSECCIÓN: ${data.seccion_asignada}\n\nCódigo: ${data.codigo}\n\n${data.message}`;
                formMatricula.reset();
                seccionDisplay.value = 'Automática';
                
                // **********************************************
                // 1. GUARDAR LOS DATOS DE ÉXITO Y MOSTRAR EL BOTÓN DE IMPRIMIR
                ultimaMatriculaData = data;
                if (btnImprimir) {
                    btnImprimir.style.display = 'block'; // Hace visible el botón
                }
                // **********************************************
                
            } else {
                mensaje = `❌ ERROR EN MATRÍCULA:\n\n${data.message || 'Ocurrió un error desconocido. Revisar la consola del navegador.'}`;
            }

            alert(mensaje);
            
            mostrarContadores(); 
            btnEnviar.disabled = false;
            btnEnviar.textContent = 'GUARDAR PRE-MATRÍCULA';
        })
        .catch(error => {
            console.error('Error de Fetch/JSON:', error);
            alert('❌ Error de conexión con el servidor. Verifique que Apache y MySQL estén encendidos o revise la Consola (F12) para más detalles.'); 
            btnEnviar.disabled = false;
            btnEnviar.textContent = 'GUARDAR PRE-MATRÍCULA';
        });
    });
    
    // --- 4. MANEJADOR DEL BOTÓN IMPRIMIR TICKET (Solo al hacer clic) ---
    if (btnImprimir) {
        btnImprimir.addEventListener('click', function() {
            if (ultimaMatriculaData) {
                // Llama a la función de impresión con los datos guardados
                imprimirTicket(ultimaMatriculaData);
            } else {
                alert("No hay datos de matrícula guardados para imprimir. Por favor, complete la matrícula primero.");
            }
        });
    }

}); // Fin de DOMContentLoaded