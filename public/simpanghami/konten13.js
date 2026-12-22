document.querySelectorAll('textarea[data-preview]').forEach(field => {
    const output = document.getElementById('out-' + field.dataset.preview);
    if (!output) return;
    const preview = () => { output.textContent = field.value || '—'; };
    field.addEventListener('input', preview);
    preview();
});
