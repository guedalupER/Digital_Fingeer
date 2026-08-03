// js/email_modal.js

document.addEventListener('DOMContentLoaded', () => {
    const modalForm = document.getElementById('modalForm');
    const closeModalBtn = document.getElementById('closeModal');
    const emailForm = document.getElementById('emailForm');

    // Close modal when close button is clicked
    closeModalBtn.addEventListener('click', () => {
        modalForm.style.display = 'none';
    });

    // Close modal when clicking outside of the modal content
    window.addEventListener('click', (event) => {
        if (event.target === modalForm) {
            modalForm.style.display = 'none';
        }
    });

    // Handle email form submission
    emailForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(emailForm);

        try {
            const res = await fetch('../../Administrador/Reportes/correos.php', {
                method: 'POST',
                body: formData
            });
            const data = await res.json();

            if (data.status === 'success') {
                toastr.success(data.message, '¡Éxito!', { positionClass: "toast-custom toast-success" });
                modalForm.style.display = 'none'; // Hide modal on success
                emailForm.reset(); // Clear the form
            } else {
                toastr.error(data.message, 'Error', { positionClass: "toast-custom toast-error" });
            }
        } catch (error) {
            console.error('Error:', error);
            toastr.error('No se pudo enviar el correo. Intenta más tarde.', 'Error', { positionClass: "toast-custom toast-error" });
        }
    });
});