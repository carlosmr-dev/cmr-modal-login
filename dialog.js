document.addEventListener('click', event => {
    const link = event.target.closest('a[data-cmr-dialog]');
    if (!link || event.ctrlKey || event.metaKey || event.shiftKey) return;
    const dialog = document.getElementById(link.dataset.cmrDialog);
    if (!dialog || !dialog.showModal) return;
    event.preventDefault();
    dialog.showModal();
    dialog.querySelector('input[name="log"]')?.focus();
    dialog.addEventListener('close', () => link.focus(), {once:true});
});
