export function setupEditor(form) {
    const error = form.querySelector('[role="alert"]');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    async function save(url,method,data,button) {
        button.disabled = true;
        try {
            const response = await fetch(url, {
                method,
                headers: { Accept:'application/json', 'Content-Type':'application/json', 'X-CSRF-TOKEN':csrf },
                body: JSON.stringify(data),
            });
            if (!response.ok) {
                const payload = await response.json();
                throw new Error(Object.values(payload.errors ?? {}).flat().join(' ') || payload.message);
            }
            location.reload();
        } catch (issue) {
            if (form.closest('dialog').open) error.textContent = issue.message;
            else alert(issue.message);
            button.disabled = false;
        }
    }
    for (const button of document.querySelectorAll('[data-open="service-editor"]')) {
        button.addEventListener('click', () => {
            form.reset();
            error.textContent = '';
            const item = JSON.parse(button.dataset.item || '{}');
            document.getElementById('service-modal-title').textContent = item.id ? 'Edit Service' : 'Add New Service';
            form.dataset.endpoint = button.dataset.action ?? '';
            form.elements.category.value = button.dataset.categoryName ?? item.category;
            for (const field of form.elements) {
                if (!field.name || !Object.hasOwn(item,field.name)) continue;
                const value = item[field.name];
                field.value = Array.isArray(value) ? value.join(', ') : (value ?? '');
            }
        });
    }
    form.onsubmit = event => {
        event.preventDefault();
        const data = Object.fromEntries(new FormData(form));
        for (const name of ['languages','areas']) data[name] = data[name].split(',').map(x => x.trim()).filter(Boolean);
        const url = form.dataset.endpoint;
        save(url || form.action,url ? 'PATCH' : 'POST',data,event.submitter);
    };
    for (const button of document.querySelectorAll('[data-active]')) {
        button.onclick = () => save(button.dataset.action,'PATCH',{ is_active: button.dataset.active === '1' },button);
    }
    for (const button of document.querySelectorAll('[data-delete]')) {
        button.onclick = () => {
            if (confirm('Delete this service and its reviews and messages?')) save(button.dataset.action,'DELETE',{},button);
        };
    }
}
