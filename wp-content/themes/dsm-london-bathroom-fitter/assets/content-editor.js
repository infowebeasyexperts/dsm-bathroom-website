(() => {
    const editor = document.getElementById('dsm-editor');
    if (!editor) return;
    const form = editor.querySelector('form');
    let dirty = false;
    form.addEventListener('input', event => {
        if (event.target.matches('textarea')) dirty = true;
    });
    form.addEventListener('submit', () => { dirty = false; });
    window.addEventListener('beforeunload', event => {
        if (dirty) {
            event.preventDefault();
            event.returnValue = '';
        }
    });
    form.addEventListener('click', event => {
        const row = event.target.closest('.dsm-row');
        if (!row) return;
        const field = row.querySelector('textarea');
        function change(value) {
            field.value = value;
            const preview = row.querySelector('img');
            if (preview) preview.src = value;
            dirty = true;
        }
        if (event.target.matches('.dsm-reset')) change(field.dataset.default);
        if (event.target.matches('.dsm-image')) {
            const frame = wp.media({title: 'Select image', library: {type: 'image'}, multiple: false});
            frame.on('select', () => change(frame.state().get('selection').first().get('url')));
            frame.open();
        }
    });
    form.querySelector('input[type=search]').addEventListener('input', event => {
        const query = event.target.value.trim().toLowerCase();
        form.querySelectorAll('details').forEach(section => {
            const all = section.querySelector('summary').textContent.toLowerCase().includes(query);
            section.querySelectorAll('.dsm-row').forEach(row => {
                const text = row.querySelector('textarea').value + ' ' + row.querySelector('label').textContent;
                row.hidden = !all && !text.toLowerCase().includes(query);
            });
            section.hidden = !section.querySelector('.dsm-row:not([hidden])');
            section.open = !!query && !section.hidden;
        });
    });
})();