document.addEventListener('DOMContentLoaded', () => {
    const tipoSelect = document.getElementById('tipo-reporte');
    const busquedaDiv = document.getElementById('busqueda');
    const errorDiv = document.getElementById('error');
    const opcionesReporte = document.getElementById('opciones-reporte');
    const resultadoDiv = document.getElementById('resultado-reporte');
    const formReportes = document.getElementById('form-reportes');
    const fechaInicioInput = document.getElementById('fecha-inicio');
    const fechaFinInput = document.getElementById('fecha-fin');
    const usuarioInput = document.getElementById('usuario');
    const btnImprimir = document.getElementById('btn-imprimir');
    const btnEnviar = document.getElementById('btn-enviar');
    const btnDescargar = document.getElementById('btn-descargar');

    // Initialize Toastr
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-custom",
        "timeOut": "5000"
    };

    tipoSelect.addEventListener('change', () => {
        busquedaDiv.style.display = tipoSelect.value === 'individual' ? 'flex' : 'none';
        opcionesReporte.style.display = 'none';
        errorDiv.textContent = '';
        resultadoDiv.innerHTML = '';
        resultadoDiv.classList.add('oculto');
        });
    });

    formReportes.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorDiv.textContent = '';
        opcionesReporte.style.display = 'none';
        resultadoDiv.innerHTML = '';
        resultadoDiv.classList.add('oculto');

        const fechaInicio = fechaInicioInput.value;
        const fechaFin = fechaFinInput.value;
        const tipoReporte = tipoSelect.value;
        const usuario = usuarioInput.value.trim();

        if (!fechaInicio || !fechaFin) {
            errorDiv.textContent = 'Por favor, ingresa ambas fechas.';
            return;
        }

        if (new Date(fechaFin) < new Date(fechaInicio)) {
            errorDiv.textContent = 'La fecha de fin no puede ser menor que la fecha de inicio.';
            return;
        }

        if (tipoReporte === 'individual' && usuario === '') {
            errorDiv.textContent = 'Por favor, ingresa el nombre o matrícula del usuario.';
            return;
        }

        const formData = new FormData();
        formData.append('tipo_reporte', tipoReporte);
        formData.append('fecha_inicio', fechaInicio);
        formData.append('fecha_fin', fechaFin);
        if (tipoReporte === 'individual') {
            formData.append('usuario', usuario);
        }

        try {
            const response = await fetch('../../Administrador/Reportes/generate_report.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.text();
            const trimmed = data.trim();

            if (trimmed === "SIN_RESULTADOS") {
                errorDiv.textContent = 'No se encontraron registros en el rango de fechas proporcionado.';
                toastr.error('No se encontraron registros.', 'Error', { positionClass: "toast-custom toast-error" });
                return;
            }

            if (trimmed.startsWith("ERROR:")) {
                const msg = trimmed.replace("ERROR:", "").trim();
                errorDiv.textContent = msg;
                toastr.error(msg, 'Error', { positionClass: "toast-custom toast-error" });
                return;
            }

            resultadoDiv.innerHTML = trimmed;
            resultadoDiv.classList.remove('oculto');
            opcionesReporte.style.display = 'flex';
            toastr.success('Reporte generado correctamente.', '¡Éxito!', { positionClass: "toast-custom toast-success" });

        } catch (error) {
            console.error('Error:', error);
            errorDiv.textContent = 'Error al generar el reporte.';
            toastr.error('No se pudo generar el reporte. Intenta de nuevo.', 'Error', { positionClass: "toast-custom toast-error" });
        }
    });

    btnImprimir.addEventListener('click', () => {
        const reporteDiv = document.getElementById('resultado-reporte');
        const contenido = reporteDiv.innerHTML;
        const ventanaImprimir = window.open('', '', 'width=800,height=600');
        ventanaImprimir.document.write(`<html><head><title>Imprimir Reporte</title></head><body>${contenido}</body></html>`);
        ventanaImprimir.document.close();
        ventanaImprimir.focus();
        ventanaImprimir.print();
        ventanaImprimir.close();
    });

    btnEnviar.addEventListener('click', () => {
        const reporte = document.getElementById('resultado-reporte');
        if (!reporte.innerHTML.trim()) {
            toastr.error("No hay contenido para enviar.");
            return;
        }
        document.getElementById('modalForm').style.display = 'flex';
    });
document.getElementById('btn-descargar').addEventListener('click', () => {
  const reporte = document.getElementById('resultado-reporte');

  if (!reporte.innerHTML.trim()) {
    toastr.error("No hay contenido para descargar.");
    return;
  }

  // Crear una nueva ventana oculta con el mismo HTML del botón imprimir
  const contenido = `
  <html>
    <head>
      <title>Reporte DFA</title>
        table {
    width: 100%;
    border-collapse: collapse;
    font-family: Arial, sans-serif;
  }

  th {
    background-color: #4B0000;
    color: white;
    padding: 10px;
    border: 1px solid #ccc;
    text-align: left;
  }

  td {
    padding: 10px;
    border: 1px solid #ccc;
  }

  tr:nth-child(even) {
    background-color: #f2f2f2;
  }

  tr:hover {
    background-color: rgb(158, 158, 158);
  }

  @media print {
    th {
      background-color: #8B0000 !important;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2 !important;
    }
  }
    </head>
    <body>
      ${reporte.innerHTML}
    </body>
  </html>`;

  // Crear un contenedor temporal invisible
  const contenedor = document.createElement('div');
  contenedor.innerHTML = contenido;
  document.body.appendChild(contenedor);
  contenedor.style.display = 'none';

  // Configuración de html2pdf
  const opt = {
    margin: 0.3,
    filename: 'reporte_dfa.pdf',
    image: { type: 'jpeg', quality: 1 },
    html2canvas: {
      scale: 3,
      useCORS: true,   // Permite cargar imágenes externas
      scrollY: 0,      // Evita cortes por scroll
    },
    jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
  };

  html2pdf().from(contenedor).set(opt).save()
    .then(() => {
      toastr.success("Descarga completada con éxito.", "¡Listo!", {
        timeOut: 4000,
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right"
      });
      // Eliminar el contenedor temporal
      document.body.removeChild(contenedor);
    })
    .catch(() => {
      toastr.error("Hubo un problema al generar el PDF.");
    });
});
