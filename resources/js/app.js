const copyButton = document.querySelector('[data-copy-command]');

copyButton?.addEventListener('click', async () => {
    const feedback = document.querySelector('.copy-feedback');

    try {
        await navigator.clipboard.writeText(copyButton.dataset.copyCommand);
        feedback.textContent = 'Copied';
    } catch {
        feedback.textContent = 'Clipboard unavailable';
    }

    window.setTimeout(() => {
        feedback.textContent = '';
    }, 1800);
});