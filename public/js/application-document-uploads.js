(() => {
    const uploadRow = '[data-document-upload]';
    const removeButton = '[data-remove-document-upload]';
    const announce = (row, message) => {
        row.querySelector('[data-document-upload-status]').textContent = message;
    };

    const uploadMessages = {
        'livewire-upload-start': (name) => `Uploading ${name} for preview.`,
        'livewire-upload-finish': (name) => `${name} selected for submission.`,
        'livewire-upload-error': (name) => `Could not select ${name}. Check the file format and size, then try again.`,
        'livewire-upload-cancel': (name) => `Selection canceled for ${name}.`,
    };

    for (const [eventName, message] of Object.entries(uploadMessages)) {
        document.addEventListener(eventName, (event) => {
            const row = event.target.closest(uploadRow);
            if (!row) return;

            row.querySelector(removeButton)?.setAttribute('aria-disabled', String(eventName === 'livewire-upload-start'));
            if (eventName === 'livewire-upload-finish') {
                requestAnimationFrame(() => {
                    const rejected = row.querySelector('input[aria-invalid="true"]');
                    announce(row, rejected ? '' : message(row.dataset.documentName));
                });
                return;
            }

            announce(row, message(row.dataset.documentName));
        });
    }

    document.addEventListener('click', async (event) => {
        const button = event.target.closest(removeButton);
        if (!button || button.getAttribute('aria-disabled') === 'true') return;

        const row = button.closest(uploadRow);
        const input = row.querySelector('input[type="file"]');
        const component = row.closest('[wire\\:id]');
        const name = row.dataset.documentName;

        button.setAttribute('aria-disabled', 'true');
        input.disabled = true;

        try {
            await Livewire.find(component.getAttribute('wire:id')).$call('removeImage', button.dataset.removeDocumentUpload);
            await new Promise(requestAnimationFrame);
            if (!row.isConnected) return;

            const currentInput = row.querySelector('input[type="file"]');
            currentInput.disabled = false;
            if (row.contains(button)) {
                announce(row, `Could not remove the selected file for ${name}. Try again.`);
                return;
            }

            currentInput.value = '';
            announce(row, `Selected file removed for ${name}.`);
            if (document.activeElement === document.body) currentInput.focus();
        } catch {
            if (row.isConnected) announce(row, `Could not remove the selected file for ${name}. Try again.`);
        } finally {
            input.disabled = false;
            button.removeAttribute('aria-disabled');
        }
    });
})();
