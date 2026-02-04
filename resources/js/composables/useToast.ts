import Swal from 'sweetalert2';

export const Toast = Swal.mixin({
    toast: true,
    position: 'bottom-end', // or 'center'
    iconColor: 'white',
     customClass: {
        popup: 'colored-toast small-text-toast', // Added small-text-toast class
        icon: 'small-icon',
        title: 'toast-small-title',
        htmlContainer: 'toast-small-content',
    },
    showConfirmButton: false,
    showCloseButton: true, // Add close button
    timer: 1500, // Minimum time (1.5 seconds)
    timerProgressBar: true,
});
