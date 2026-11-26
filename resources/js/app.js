import { initializeImageEditor } from './image-editor';
import { initializeImageResizer } from './image-resizer';
import { initializeAdminFeedback } from './admin-feedback';

document.addEventListener('DOMContentLoaded', () => {
    for (const upload of document.querySelectorAll('[data-file-upload]')) {
        const status = upload.querySelector('[data-file-upload-status]');
        if (!status) {
            continue;
        }
        const input = upload.querySelector('input[type="file"]');
        input.addEventListener('change', () => {
            const files = [...input.files];
            status.textContent = files.length > 1 ? `${files.length} files selected` : (files[0]?.name ?? '');
        });
    }

    const converter = document.querySelector('[data-converter]');
    if (converter) {
        import('./image-converter').then(({ initializeImageConverter }) => initializeImageConverter(converter))
            .catch(() => {
                converter.querySelector('[data-converter-status]').textContent = 'The converter could not load. Refresh the page to try again.';
            });
    }

    const admin = document.querySelector('[data-admin-feedback]');
    if (admin) {
        initializeAdminFeedback(admin);
    }

    const toolForm = document.querySelector('[data-tool-form]');
    if (toolForm) {
        const status = toolForm.querySelector('[data-tool-save-status]');
        toolForm.addEventListener('invalid', (event) => {
            const field = event.target;
            if (field !== toolForm.querySelector('input:invalid, select:invalid, textarea:invalid')) {
                return;
            }
            const label = field.parentElement.querySelector('label')?.textContent.trim()
                || field.name.replaceAll('_', ' ');
            status.textContent = `${label}: ${field.validationMessage}`;
            status.classList.add('text-danger');
        }, true);
        toolForm.addEventListener('input', () => {
            if (status.classList.contains('text-danger')) {
                status.textContent = '';
                status.classList.remove('text-danger');
            }
        });
    }

    const toolContent = document.querySelector('[data-tool-content]');
    if (toolContent) {
        import('./tool-content-editor').then(({ initializeToolContentEditor }) => initializeToolContentEditor(toolContent)).catch(() => {
            const status = toolContent.querySelector('[data-editor-status]');
            status.textContent = 'The editor could not load. Existing content will be kept when you save other settings.';
            status.hidden = false;
        });
    }

    const toolsMenu = document.querySelector('[data-tools-menu]');
    if (toolsMenu) {
        const trigger = toolsMenu.querySelector('summary');
        const panel = toolsMenu.querySelector('.tools-menu-panel');
        const supportsHover = window.matchMedia('(hover: hover) and (pointer: fine)');
        const isMouseHover = (event) => supportsHover.matches && event.pointerType === 'mouse';
        let closeTimer;

        toolsMenu.addEventListener('pointerenter', (event) => {
            if (isMouseHover(event)) {
                clearTimeout(closeTimer);
                toolsMenu.open = true;
            }
        });
        toolsMenu.addEventListener('pointerleave', (event) => {
            if (isMouseHover(event)) {
                closeTimer = setTimeout(() => {
                    if (!panel.contains(document.activeElement)) {
                        toolsMenu.open = false;
                    }
                }, 150);
            }
        });
        trigger.addEventListener('click', (event) => {
            if (isMouseHover(event)) {
                event.preventDefault();
            }
        });
        document.addEventListener('click', (event) => {
            if (!toolsMenu.contains(event.target)) {
                toolsMenu.open = false;
            }
        });
        toolsMenu.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && toolsMenu.open) {
                toolsMenu.open = false;
                trigger.focus();
            }
        });
    }

    const imageEditor = document.querySelector('[data-image-editor]');
    if (imageEditor) {
        initializeImageEditor(imageEditor);
    }

    const imageResizer = document.querySelector('[data-image-resizer]');
    if (imageResizer) {
        initializeImageResizer(imageResizer);
    }

    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    toggle?.addEventListener('click', () => sidebar?.classList.toggle('is-open'));
    backdrop?.addEventListener('click', () => sidebar?.classList.remove('is-open'));
});
