const params = new URLSearchParams(window.location.search);
const tipo = params.get("tipo");
const mensaje = params.get("mensaje");

if (tipo && mensaje) {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-custom", // Usa tu clase personalizada para la posición
        timeOut: 5000,
        showDuration: 300,
        hideDuration: 1000,
        showMethod: "fadeIn",
        hideMethod: "fadeOut",
    };

    if (tipo === "success") {
        toastr.success(mensaje);
    } else { // Si no es success, asumimos que es error o cualquier otro tipo de mensaje de alerta genérico
        toastr.error(mensaje);
    }

    // Lógica para eliminar los parámetros de la URL después de mostrar la alerta
    const newParams = new URLSearchParams(params);
    newParams.delete("tipo");
    newParams.delete("mensaje");

    const newUrl = window.location.pathname + (newParams.toString() ? "?" + newParams.toString() : "") + window.location.hash;
    window.history.replaceState({ path: newUrl }, "", newUrl);
}