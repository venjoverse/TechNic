// Ask before deleting or cancelling
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
// Filter medicines while typing
const box = document.getElementById('filter');
if (box) box.addEventListener('input', () => document.querySelectorAll('[data-name]').forEach(c => { c.hidden = !c.dataset.name.toLowerCase().includes(box.value.toLowerCase()); }));
// Save a new profile picture as soon as one is chosen
document.querySelectorAll('.photo-form input[type=file]').forEach(input => input.addEventListener('change', () => input.form.submit()));
