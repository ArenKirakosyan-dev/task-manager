/**
 * Task Manager — Frontend interactions (Vanilla JS)
 *
 * - Confirms destructive actions (task deletion)
 * - Auto-dismisses alert messages after a delay
 * - Adds a "live" client-side search filter hint (debounced)
 */

document.addEventListener('DOMContentLoaded', function () {
    // Confirm before submitting forms marked with data-confirm
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const message = form.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Auto-hide success/error alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.4s ease';
            alert.style.opacity = '0';
            setTimeout(function () {
                alert.remove();
            }, 400);
        }, 5000);
    });

    // Debounced input handling for the task search box.
    // Currently submits via the Search button / Enter key; this hook
    // keeps the door open for a future AJAX live-search endpoint.
    const searchInput = document.querySelector('.search-form__input');
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(function () {
                // Placeholder for potential AJAX live-search integration.
                // Currently the form submits normally on button click/enter.
            }, 300);
        });
    }
});
