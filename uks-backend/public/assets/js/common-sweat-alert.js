/**
 * common-sweat-alert.js
 * Fixed with Event Delegation for DataTables Support
 */

// 1. Toast notification settings
const Toast = Swal.mixin({
    toast: true,
    position: "center",
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
    }
});

// Function to show success or error messages
function showToast(message, type) {
    Toast.fire({
        icon: type,
        title: message
    });
}

/**
 * GLOBAL EVENT DELEGATION
 * This catches "submit" events even for buttons inside DataTables (+) responsive rows
 */
document.addEventListener('submit', function (event) {
    const form = event.target;

    // Handle Delete Confirmation
    if (form.classList.contains('status-delete-form')) {
        event.preventDefault(); // Stop form submission
        Swal.fire({
            title: 'Are you sure to delete?',
            text: "Do you want to delete the record?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit(); // Actually submit the form
            }
        });
    }

    // Handle Status Change Confirmation
    if (form.classList.contains('status-form')) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "Do you want to change the status?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
});

// 2. Initialize Toasts when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const successMessage = document.getElementById('success-message');
    const errorMessage = document.getElementById('error-message');
    
    if (successMessage && successMessage.textContent.trim() !== "") {
        showToast(successMessage.textContent, 'success');
    }
    if (errorMessage && errorMessage.textContent.trim() !== "") {
        showToast(errorMessage.textContent, 'error');
    }
});