import Swal from 'sweetalert2';

window.Swal = Swal;

window.confirmAction = ({
    title,
    text,
    confirmButtonText = 'Confirmar',
    cancelButtonText = 'Cancelar',
}) => {
    const isDark = document.documentElement.classList.contains('dark');

    return Swal.fire({
        title,
        text,
        icon: 'warning',
        theme: isDark ? 'dark' : 'light',
        showCancelButton: true,
        confirmButtonText,
        cancelButtonText,
        confirmButtonColor: '#dc2626',
        reverseButtons: true,
    });
};
