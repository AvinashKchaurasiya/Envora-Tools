import EditorJS from '@editorjs/editorjs';

function createField(label, value, multiline = false) {
    const field = document.createElement(multiline ? 'textarea' : 'input');
    field.className = 'form-control';
    field.placeholder = label;
    field.setAttribute('aria-label', label);
    field.value = typeof value === 'string' ? value : '';
    if (multiline) {
        field.rows = 3;
    }
    return field;
}

class HeadingBlock {
    static get toolbox() {
        return { title: 'Heading', icon: '<svg width="20" height="20" viewBox="0 0 20 20"><path d="M5 4v12m10-12v12M5 10h10" fill="none" stroke="currentColor" stroke-width="2"/></svg>' };
    }

    constructor({ data }) {
        this.heading = createField('Heading', data.text);
    }

    render() {
        return this.heading;
    }

    save() {
        return { text: this.heading.value.trim() };
    }
}

class FaqBlock {
    static get toolbox() {
        return { title: 'FAQ', icon: '<svg width="20" height="20" viewBox="0 0 20 20"><path d="M7 7a3 3 0 1 1 4.5 2.6c-1 .6-1.5 1.2-1.5 2.4m0 2v2" fill="none" stroke="currentColor" stroke-width="2"/></svg>' };
    }

    constructor({ data }) {
        this.question = createField('Question', data.question);
        this.answer = createField('Answer', data.answer, true);
    }

    render() {
        const fields = document.createElement('div');
        fields.className = 'tool-editor-faq';
        fields.append(this.question, this.answer);
        return fields;
    }

    save() {
        return { question: this.question.value.trim(), answer: this.answer.value.trim() };
    }
}

function paragraphForEditor(text) {
    const element = document.createElement('div');
    element.textContent = text;
    return { type: 'paragraph', data: { text: element.innerHTML.replace(/\r?\n/g, '<br>') } };
}

function paragraphForStorage(html) {
    const template = document.createElement('template');
    template.innerHTML = html;
    for (const lineBreak of template.content.querySelectorAll('br')) {
        lineBreak.replaceWith('\n');
    }
    return template.content.textContent.trim();
}

export async function initializeToolContentEditor(section) {
    const holder = section.querySelector('[data-editor-holder]');
    const status = section.querySelector('[data-editor-status]');
    const input = section.querySelector('[name="content_blocks"]');
    const legacy = section.querySelector('[name="description"]');
    const form = section.closest('form');
    const showStatus = (message = '') => {
        status.textContent = message;
        status.hidden = !message;
    };

    try {
        const blocks = JSON.parse(input.value).flatMap((block) => {
            if (block?.type === 'paragraph' && typeof block.data?.text === 'string') {
                return [paragraphForEditor(block.data.text)];
            }
            if (['heading', 'faq'].includes(block?.type) && block.data && typeof block.data === 'object') {
                return [{ type: block.type, data: block.data }];
            }
            return [];
        });
        if (legacy?.value.trim()) {
            blocks.push(paragraphForEditor(legacy.value));
        }
        const editor = new EditorJS({
            holder,
            data: { blocks },
            tools: { heading: HeadingBlock, faq: FaqBlock },
            inlineToolbar: false,
            placeholder: 'Write the tool description or usage instructions',
            minHeight: 80,
        });
        await editor.isReady;
        holder.hidden = false;
        if (legacy) {
            legacy.hidden = true;
            legacy.disabled = true;
        }

        let saving = false;
        const saveButton = form.querySelector('button[type="submit"]');
        const saveStatus = form.querySelector('[data-tool-save-status]');
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (saving) {
                return;
            }

            saving = true;
            showStatus();
            saveButton.disabled = true;
            saveStatus.classList.remove('text-danger');
            saveStatus.textContent = 'Saving tool…';
            try {
                const { blocks } = await editor.save();
                const content = blocks.map(({ type, data }) => ({
                    type,
                    data: type === 'paragraph' ? { text: paragraphForStorage(data.text) } : data,
                })).filter(({ data }) => Object.values(data).some(Boolean));
                input.value = JSON.stringify(content);
                input.disabled = false;
                // The browser has already validated the form before this submit event.
                HTMLFormElement.prototype.submit.call(form);
            } catch {
                input.disabled = true;
                saveButton.disabled = false;
                saveStatus.textContent = 'The editor could not prepare your changes. Try saving again.';
                saveStatus.classList.add('text-danger');
                saving = false;
            }
        });
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                saving = false;
                saveButton.disabled = false;
                saveStatus.textContent = '';
            }
        });
    } catch {
        showStatus('The editor could not load. Existing content will be kept when you save other settings.');
    }
}
