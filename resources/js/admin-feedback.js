export function initializeAdminFeedback(admin) {
    let sweetAlert;
    let confirming = false;
    const load = () => sweetAlert ??= import('sweetalert2').then((module) => module.default);
    const toast = admin.querySelector('[data-admin-toast]');

    if (toast) {
        load().then((swal) => {
            swal.fire({
                toast: true,
                position: 'top-right',
                icon: 'success',
                titleText: toast.textContent.trim(),
                showConfirmButton: false,
                showCloseButton: true,
                timer: 4500,
                timerProgressBar: true,
            });
            toast.hidden = true;
        }).catch(() => {
            toast.hidden = false;
        });
    }

    async function confirm(title, text, action, destructive = false) {
        if (confirming) {
            return false;
        }

        confirming = true;
        try {
            const swal = await load();
            const result = await swal.fire({
                titleText: title,
                text,
                icon: destructive ? 'warning' : 'question',
                showCancelButton: true,
                focusCancel: destructive,
                confirmButtonText: action,
                confirmButtonColor: destructive ? '#b42335' : '#0757cf',
            });
            return result.isConfirmed;
        } catch {
            return window.confirm(text);
        } finally {
            confirming = false;
        }
    }

    for (const link of admin.querySelectorAll('[data-confirm-edit]')) {
        link.addEventListener('click', async (event) => {
            event.preventDefault();
            if (await confirm('Open editor?', 'Continue to edit this item?', 'Edit')) {
                window.location.assign(link.href);
            }
        });
    }

    for (const form of admin.querySelectorAll('form[data-confirm-delete]')) {
        form.onsubmit = null;
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (await confirm('Confirm deletion', form.dataset.confirmDelete, 'Delete', true)) {
                HTMLFormElement.prototype.submit.call(form);
            }
        });
    }
}
