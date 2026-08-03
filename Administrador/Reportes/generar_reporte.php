<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>DFA_Reportes</title>

  <!-- Scripts -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <!-- Librerías necesarias para PDF -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

  <!-- Estilos externos -->
  <link rel="icon" type="image/jpeg" href="../../DFA_IMG/logo.png" />
  <link rel="stylesheet" href="../../css/styles.css" />
  <link rel="stylesheet" href="../../Css/Styles_reportes.css" />
  <link rel="stylesheet" href="../../css/styles_Formularios.css" />
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&display=swap" rel="stylesheet" />
  
  <!-- Toastr -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

  <style>
    /* SOBREESCRIBIR COLORES DE TOASTR SEGÚN ESPECIFICACIONES */
    
    /* ÉXITO - COLOR GRIS */
    .toast-success {
      background-color: #6c757d !important;
      color: white !important;
    }
    
    /* ERROR - COLOR ROJO */
    .toast-error {
      background-color: #dc3545 !important;
      color: white !important;
    }
    
    /* INFORMACIÓN/ESPERA - COLOR GRIS (pero más claro) */
    .toast-info {
      background-color: #868e96 !important;
      color: white !important;
    }
    
    /* ADVERTENCIA/SERVIDOR - COLOR AMARILLO */
    .toast-warning {
      background-color: #ffc107 !important;
      color: #212529 !important;
    }
    
    /* Iconos blancos para mejor contraste */
    .toast-success .toast-close-button,
    .toast-error .toast-close-button,
    .toast-info .toast-close-button {
      color: white !important;
    }
    
    .toast-warning .toast-close-button {
      color: #212529 !important;
    }
  </style>

</head>

<body>
  <!-- Encabezados y logos -->
  <div class="sub-header"></div>
  <div class="header">
    <h1>Digital Finger Access V2</h1>
  </div>
  <div class="sub-header">UATX</div>
  
  <div class="main-content">
    <img src="../../DFA_IMG/escudo_uatx.png" alt="Escudo" class="logo" />
    <img src="../../DFA_IMG/escudo2.png" alt="FCByT" class="fcbiyt" />

    <h2>Generar Reportes</h2>

    <!-- Formulario -->
    <form method="post" class="form-box" id="form-reportes">
      <div class="form-group">
        <label for="tipo-reporte">Tipo de reporte:</label>
        <select name="tipo_reporte" id="tipo-reporte">
          <option value="general">General</option>
          <option value="individual">Individual</option>
        </select>
      </div>

      <div id="busqueda" class="form-group">
        <label for="usuario">Buscar usuario:</label>
        <input type="text" name="usuario" id="usuario" placeholder="Nombre o matrícula" />
      </div>

      <div class="datetime-group">
        <input type="date" name="fecha_inicio" id="fecha-inicio" />
        <input type="date" name="fecha_fin" id="fecha-fin" />
      </div>

      <div id="error"></div>

      <div class="button-group">
        <button type="submit" class="button">Generar</button>
        <button class="button" type="button" onclick="redirigir()">Cancelar</button>
      </div>

      <div id="opciones-reporte" class="button-group" style="display: none;">
        <button type="button" id="btn-imprimir" class="button">Imprimir</button>
        <button type="button" id="btn-enviar" class="button">Enviar Reporte</button>
        <button type="button" id="btn-descargar" class="button">Descargar PDF</button>
      </div>

      <div id="resultado-reporte" class="oculto"></div>
    </form>
  </div>

  <!-- Imagen de fondo -->
  <div class="background-garza"></div>

  <!-- Modal para enviar correo -->
  <div class="modal" id="modalForm">
    <div class="modal-content">
      <button class="close-btn" id="closeModal">&times;</button>
      <form id="emailForm" class="form-box" enctype="multipart/form-data">
        <label for="to">Destinatario:</label>
        <input 
          type="email" 
          id="to" 
          name="to" 
          required 
          placeholder="correo@ejemplo.com"
          style="
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
            font-family: 'Arial', sans-serif;
            box-sizing: border-box;
            height: 38px;
            background-color: white;
            color: black;
          "
        >
        <label for="pdf">Adjuntar PDF:</label>
        <input type="file" id="pdf" name="pdf" accept="application/pdf" required>
        <input type="submit" value="Enviar Correo" class="button">
      </form>
    </div>
  </div>

  <script>
    // Configuración global de Toastr con colores personalizados
    toastr.options = {
      "closeButton": true,
      "debug": false,
      "newestOnTop": true,
      "progressBar": true,
      "positionClass": "toast-top-right",
      "preventDuplicates": true,
      "onclick": null,
      "showDuration": "300",
      "hideDuration": "1000",
      "timeOut": "5000",
      "extendedTimeOut": "1000",
      "showEasing": "swing",
      "hideEasing": "linear",
      "showMethod": "fadeIn",
      "hideMethod": "fadeOut"
    };

    // Variables globales
    const tipoSelect = document.getElementById('tipo-reporte');
    const busquedaDiv = document.getElementById('busqueda');
    const errorDiv = document.getElementById('error');
    const opcionesReporte = document.getElementById('opciones-reporte');
    const resultadoDiv = document.getElementById('resultado-reporte');

    // Configuración inicial
    tipoSelect.addEventListener('change', () => {
      busquedaDiv.style.display = tipoSelect.value === 'individual' ? 'flex' : 'none';
      opcionesReporte.style.display = 'none';
      errorDiv.textContent = '';
      resultadoDiv.innerHTML = '';
      resultadoDiv.classList.add('oculto');
    });

    // Generar reporte
    document.getElementById('form-reportes').addEventListener('submit', (e) => {
      e.preventDefault();
      errorDiv.textContent = '';
      opcionesReporte.style.display = 'none';
      resultadoDiv.innerHTML = '';
      resultadoDiv.classList.add('oculto');

      const fechaInicio = document.getElementById('fecha-inicio').value;
      const fechaFin = document.getElementById('fecha-fin').value;
      const tipoReporte = tipoSelect.value;
      const usuario = document.getElementById('usuario').value.trim();

      if (!fechaInicio || !fechaFin) {
        toastr.error('Por favor, ingresa ambas fechas.', 'Error');
        return;
      }

      if (fechaFin < fechaInicio) {
        toastr.error('La fecha de fin no puede ser menor que la fecha de inicio.', 'Error');
        return;
      }

      if (tipoReporte === 'individual' && usuario === '') {
        toastr.error('Por favor, ingresa el nombre o matrícula del usuario.', 'Error');
        return;
      }

      const formData = new FormData();
      formData.append('tipo_reporte', tipoReporte);
      formData.append('fecha_inicio', fechaInicio);
      formData.append('fecha_fin', fechaFin);
      if (tipoReporte === 'individual') {
        formData.append('usuario', usuario);
      }

      fetch('generate_report.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.text())
      .then(data => {
        const trimmed = data.trim();

        if (trimmed === "SIN_RESULTADOS") {
          toastr.error('No se encontraron registros.', 'Error');
          return;
        }

        if (trimmed.startsWith("ERROR:")) {
          const msg = trimmed.replace("ERROR:", "").trim();
          errorDiv.textContent = msg;
          toastr.error(msg, 'Error');
          return;
        }

        resultadoDiv.innerHTML = trimmed;
        resultadoDiv.classList.remove('oculto');
        opcionesReporte.style.display = 'flex';

        toastr.success('Reporte generado correctamente.', '¡Éxito!');

      })
      .catch(() => {
        toastr.error('No se pudo generar el reporte. Intenta de nuevo.', 'Error');
      });
    });

    // Imprimir reporte
    document.getElementById('btn-imprimir').addEventListener('click', () => {
      const reporteDiv = document.getElementById('resultado-reporte');

      if (!reporteDiv.innerHTML.trim()) {
        toastr.error("No hay contenido para imprimir.");
        return;
      }

      const contenido = reporteDiv.innerHTML;
      const ventanaImprimir = window.open('', '_blank', 'width=800,height=600');
      ventanaImprimir.document.open();
      ventanaImprimir.document.write(`
        <html>
          <head>
            <title>Imprimir Reporte</title>
            <style>
              body {
                font-family: Arial, sans-serif;
                margin: 40px;
              }
              table {
                width: 100%;
                border-collapse: collapse;
              }
              th, td {
                border: 1px solid #000;
                padding: 8px;
                text-align: center;
              }
              h2, h3 {
                text-align: center;
              }
            </style>
          </head>
          <body>
            ${contenido}
          </body>
        </html>
      `);
      ventanaImprimir.document.close();

      ventanaImprimir.onload = () => {
        ventanaImprimir.focus();
        ventanaImprimir.print();
      };
    });

    // Enviar reporte
    document.getElementById('btn-enviar').addEventListener('click', () => {
      const reporte = document.getElementById('resultado-reporte');
      if (!reporte.innerHTML.trim()) {
        toastr.error("No hay contenido para enviar.");
        return;
      }
      document.getElementById('modalForm').style.display = 'flex';
    });

    // DESCARGAR PDF - VERSIÓN CON PAGINACIÓN AUTOMÁTICA
    document.getElementById('btn-descargar').addEventListener('click', async () => {
      const reporteDiv = document.getElementById('resultado-reporte');

      if (!reporteDiv.innerHTML.trim()) {
        toastr.error("No hay contenido para descargar.");
        return;
      }

      // Mostrar mensaje de procesamiento - USANDO GRIS (info)
      toastr.info("Generando PDF, por favor espere...", "Procesando", {
        timeOut: 10000,
        closeButton: false
      });

      try {
        // Crear contenedor temporal fuera de pantalla para captura completa
        const tempDiv = document.createElement('div');
        tempDiv.style.position = 'absolute';
        tempDiv.style.left = '-9999px';
        tempDiv.style.top = '0';
        tempDiv.style.width = '1100px';
        tempDiv.style.backgroundColor = 'white';
        tempDiv.style.padding = '20px';
        tempDiv.style.fontFamily = 'Arial, sans-serif';
        
        // Clonar todo el contenido
        tempDiv.innerHTML = reporteDiv.innerHTML;
        
        // Aplicar estilos optimizados para PDF
        const tables = tempDiv.getElementsByTagName('table');
        for (let table of tables) {
          table.style.width = '100%';
          table.style.borderCollapse = 'collapse';
          table.style.fontSize = '10px';
          table.style.tableLayout = 'fixed';
        }
        
        const ths = tempDiv.getElementsByTagName('th');
        for (let th of ths) {
          th.style.backgroundColor = '#4B0000';
          th.style.color = 'white';
          th.style.padding = '8px 4px';
          th.style.border = '1px solid #000';
          th.style.fontSize = '9px';
          th.style.fontWeight = 'bold';
        }
        
        const tds = tempDiv.getElementsByTagName('td');
        for (let td of tds) {
          td.style.padding = '6px 4px';
          td.style.border = '1px solid #000';
          td.style.fontSize = '8px';
          td.style.wordWrap = 'break-word';
        }

        document.body.appendChild(tempDiv);

        // Capturar con html2canvas
        const canvas = await html2canvas(tempDiv, {
          scale: 2,
          useCORS: true,
          logging: false,
          width: tempDiv.scrollWidth,
          height: tempDiv.scrollHeight,
          scrollX: 0,
          scrollY: 0,
          windowWidth: tempDiv.scrollWidth,
          windowHeight: tempDiv.scrollHeight
        });

        // Limpiar elemento temporal
        document.body.removeChild(tempDiv);

        // Crear PDF
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
          orientation: 'landscape',
          unit: 'mm',
          format: 'a3'
        });

        const imgData = canvas.toDataURL('image/png');
        const pdfWidth = pdf.internal.pageSize.getWidth();
        const pdfHeight = pdf.internal.pageSize.getHeight();
        
        // Calcular dimensiones manteniendo proporción
        const imgWidth = pdfWidth;
        const imgHeight = (canvas.height * imgWidth) / canvas.width;

        // ✅ IMPLEMENTACIÓN DE PAGINACIÓN AUTOMÁTICA
        let position = 0;
        let heightLeft = imgHeight;

        // Agregar primera página
        pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
        heightLeft -= pdfHeight;

        // Agregar páginas adicionales si es necesario
        while (heightLeft > 0) {
          position = heightLeft - imgHeight;
          pdf.addPage();
          pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
          heightLeft -= pdfHeight;
        }

        // Guardar PDF
        pdf.save(`reporte_accesos_${new Date().toISOString().split('T')[0]}.pdf`);

        toastr.success("PDF descargado correctamente con paginación automática.", "¡Éxito!");

      } catch (error) {
        console.error('Error al generar PDF:', error);
        // Limpiar elementos temporales en caso de error
        const tempElements = document.querySelectorAll('[style*="left: -9999px"]');
        tempElements.forEach(el => el.remove());
        
        toastr.error("Error al generar el PDF. Intente nuevamente.", "Error");
      }
    });

    // Modal functions
    document.getElementById('closeModal').addEventListener('click', () => {
      document.getElementById('modalForm').style.display = 'none';
    });

    window.addEventListener('click', function (event) {
      const modal = document.getElementById('modalForm');
      if (event.target === modal) {
        modal.style.display = 'none';
      }
    });

    document.getElementById('emailForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const formData = new FormData(this);

      fetch('correos.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.status === 'success') {
          toastr.success(data.message, '¡Éxito!');
          document.getElementById('modalForm').style.display = 'none';
        } else {
          // Si es un error del servidor, usar amarillo (warning)
          toastr.warning(data.message, 'Atención');
        }
      })
      .catch(() => {
        // Error de conexión al servidor - usar amarillo
        toastr.warning('No se pudo enviar el correo. Intenta más tarde.', 'Error de servidor');
      });
    });

    function redirigir() {
      window.location.href = "../menu.html";
    }
  </script>

  <img src="../../DFA_IMG/garza1.png" alt="garzaform" class="garzaform" />
</body>
</html>