/**
 * FORETHINK AGENCY — Form UX Enhancements
 * Location: assets/js/forms.js
 */

(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {

        // ---------------------------------------------
        // Client-side validation (basic) — server still validates everything
        // ---------------------------------------------
        const forms = document.querySelectorAll('form[data-validate="true"]');

        forms.forEach(function (form) {
            form.addEventListener('submit', function (e) {
                let valid = true;

                // Clear previous errors
                form.querySelectorAll('.error').forEach(function (el) {
                    el.classList.remove('error');
                });
                form.querySelectorAll('.form-error').forEach(function (el) {
                    el.remove();
                });

                // Required fields
                const required = form.querySelectorAll('[required]');
                required.forEach(function (field) {
                    const value = (field.value || '').trim();
                    if (value === '') {
                        markError(field, 'This field is required.');
                        valid = false;
                    }
                });

                // Email format
                const emailFields = form.querySelectorAll('input[type="email"]');
                emailFields.forEach(function (field) {
                    const value = (field.value || '').trim();
                    if (value !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                        markError(field, 'Please enter a valid email address.');
                        valid = false;
                    }
                });

                if (!valid) {
                    e.preventDefault();
                    // Scroll to first error
                    const firstError = form.querySelector('.error');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstError.focus({ preventScroll: true });
                    }
                } else {
                    // Show loading state
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.dataset.originalText = submitBtn.innerHTML;
                        submitBtn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Sending...';
                    }
                }
            });

            // Clear error on input
            form.querySelectorAll('input, select, textarea').forEach(function (field) {
                field.addEventListener('input', function () {
                    field.classList.remove('error');
                    const err = field.parentElement.querySelector('.form-error');
                    if (err) err.remove();
                });
            });
        });

        function markError(field, message) {
            field.classList.add('error');
            const err = document.createElement('div');
            err.className = 'form-error';
            err.textContent = message;
            field.parentElement.appendChild(err);
        }

        // ---------------------------------------------
        // Smooth scroll to alert if it exists
        // ---------------------------------------------
        const alert = document.querySelector('.form-alert');
        if (alert) {
            setTimeout(function () {
                alert.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 100);
        }

    });
})();