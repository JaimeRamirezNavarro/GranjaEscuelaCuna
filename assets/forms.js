document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-registration]').forEach((form) => {
        form.setAttribute('novalidate', 'novalidate');

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (!window.Alpine || typeof Alpine.$data !== 'function') {
                return;
            }
            const root = Alpine.$data(document.body);
            root.errorAlert = '';

            // Limpiar errores previos
            form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
            form.querySelectorAll('.field-error').forEach((el) => el.remove());

            let firstInvalid = null;
            form.querySelectorAll('[required]').forEach((el) => {
                if (el.name === 'website') return; // honeypot
                let invalid;
                if (el.type === 'checkbox') {
                    invalid = !el.checked;
                } else if (el.type === 'email') {
                    invalid = !/^\S+@\S+\.\S+$/.test(el.value);
                } else {
                    invalid = el.value.trim() === '';
                }
                if (invalid) {
                    el.classList.add('is-invalid');
                    if (!firstInvalid) firstInvalid = el;
                    const msg = document.createElement('p');
                    msg.className = 'field-error';
                    msg.textContent = 'Este campo es obligatorio.';
                    const wrap = el.closest('div');
                    (wrap || el.parentElement).appendChild(msg);
                }
            });

            const selector = form.dataset.weekSelector;
            const minWeeks = parseInt(form.dataset.minWeeks || '0', 10);
            if (selector && minWeeks > 0) {
                const checked = Array.from(form.querySelectorAll(selector)).filter((b) => b.checked).length;
                if (checked < minWeeks) {
                    root.errorAlert = form.dataset.errorWeeks || 'Selecciona al menos una opción.';
                    if (!firstInvalid) firstInvalid = form.querySelector(selector);
                    return;
                }
            }

            if (firstInvalid) {
                root.errorAlert = 'Revisa los campos marcados en rojo.';
                firstInvalid.focus();
                return;
            }

            root.isSubmitting = true;
            try {
                const response = await fetch('inscribir.php', {
                    method: 'POST',
                    body: new FormData(form),
                });
                const data = await response.json();
                if (data.success) {
                    root.modalMessage = data.message;
                    root.modalOpen = true;
                    form.reset();
                    if (data.redirect) {
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1600);
                    }
                } else {
                    if (data.login) {
                        const page = window.location.pathname.split('/').pop() || 'index.php';
                        window.location.href = 'cuenta.php?redirect=' + encodeURIComponent(page);
                        return;
                    }
                    root.errorAlert = data.message;
                    if (Array.isArray(data.fields)) {
                        data.fields.forEach((name) => {
                            const el = form.querySelector(`[name="${name}"]`);
                            if (el) el.classList.add('is-invalid');
                        });
                    }
                }
            } catch (error) {
                console.error(error);
                root.errorAlert = form.dataset.errorServer || 'Ocurrió un error en el servidor.';
            } finally {
                root.isSubmitting = false;
            }
        });

        // Limpiar el estado inválido al escribir
        form.addEventListener('input', (event) => {
            const el = event.target;
            if (el.classList.contains('is-invalid')) {
                el.classList.remove('is-invalid');
                const wrap = el.closest('div');
                const msg = wrap ? wrap.querySelector('.field-error') : null;
                if (msg) msg.remove();
            }
        });
    });

    // Atajos "semana completa": marcan/desmarcan los días de esa semana.
    const weekChips = Array.from(document.querySelectorAll('[data-week-toggle]'));
    const weekBoxes = (btn) => Array.from(
        document.querySelectorAll(`input[type="checkbox"][data-week="${btn.dataset.weekToggle}"]`)
    );
    const syncWeekChips = () => {
        weekChips.forEach((btn) => {
            const boxes = weekBoxes(btn);
            if (!boxes.length) return;
            const active = boxes.every((box) => box.checked);
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    };
    weekChips.forEach((btn) => {
        btn.addEventListener('click', () => {
            const boxes = weekBoxes(btn);
            if (!boxes.length) return;
            const selectAll = !boxes.every((box) => box.checked);
            boxes.forEach((box) => {
                box.checked = selectAll;
                box.dispatchEvent(new Event('change', { bubbles: true }));
            });
            syncWeekChips();
        });
    });
    document.addEventListener('change', (event) => {
        if (event.target.matches && event.target.matches('input[type="checkbox"][data-week]')) {
            syncWeekChips();
        }
    });
    syncWeekChips();
});
