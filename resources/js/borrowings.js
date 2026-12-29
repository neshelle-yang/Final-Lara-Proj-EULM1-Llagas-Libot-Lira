// Show the estimated fine while the dates are being filled in
const box = document.getElementById('borrowing-form');

if (box) {
    const due = document.getElementById('due_date');
    const returned = document.getElementById('return_date');
    const preview = document.getElementById('fine-preview');

    const update = () => {
        const end = returned.value ? new Date(returned.value) : new Date(new Date().toLocaleDateString('en-CA'));
        const days = Math.max(0, Math.round((end - new Date(due.value)) / 86400000)) || 0;
        preview.textContent = `₱${(days * Number(box.dataset.finePerDay)).toFixed(2)}`;
    };

    due.addEventListener('input', update);
    returned.addEventListener('input', update);
    update();
}
