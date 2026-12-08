import './bootstrap';
import '../scss/app.scss'
import * as bootstrap from 'bootstrap'
import '@fortawesome/fontawesome-free/css/all.min.css';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-submit-label]').forEach((form) => {
        form.addEventListener('submit', () => {
            const button = form.querySelector('[type="submit"]');
            if (!button) return;
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>' +
                form.dataset.submitLabel;
        });
    });
});
