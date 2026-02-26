/**
 * Ecommerce PHP - JavaScript principal
 */

document.addEventListener('DOMContentLoaded', function () {

    // Auto-cerrar alertas después de 5 segundos
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s';
            setTimeout(function () { alert.remove(); }, 300);
        }, 5000);
    });

    // Confirmar eliminaciones
    const deleteForms = document.querySelectorAll('form[data-confirm]');
    deleteForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!confirm(form.dataset.confirm || '¿Estás seguro?')) {
                e.preventDefault();
            }
        });
    });

    // Actualizar cantidad en carrito automáticamente (debounce)
    const qtyInputs = document.querySelectorAll('.cart-qty-form .input-quantity');
    qtyInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            this.closest('form').submit();
        });
    });

});
