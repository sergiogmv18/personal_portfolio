const languagePicker = document.querySelector('.language-picker');

document.addEventListener('click', (event) => {
    if (languagePicker.open && !languagePicker.contains(event.target)) {
        languagePicker.open = false;
    }
});

languagePicker.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && languagePicker.open) {
        languagePicker.open = false;
        languagePicker.querySelector('summary').focus();
    }
});

const contactForm = document.querySelector('.contact-form');
const sendButton = contactForm.querySelector('button[type="submit"]');
const contactStatus = contactForm.querySelector('.contact-form__status');

function showContactStatus(message, state) {
    contactStatus.textContent = message;
    contactStatus.dataset.state = state;
}

contactForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    if (sendButton.disabled) {
        return;
    }

    const data = new FormData(contactForm);
    sendButton.disabled = true;
    showContactStatus(contactForm.dataset.sending, 'pending');

    try {
        const response = await fetch(contactForm.action, {
            method: 'POST',
            body: data,
            headers: { Accept: 'application/json' },
        });

        if (!response.ok) {
            throw new Error('Contact request failed');
        }

        const result = await response.json();

        if (result.success) {
            contactForm.reset();
            showContactStatus(result.message || contactForm.dataset.success, 'success');
        } else {
            const errors = Object.values(result.errors || {}).flat();
            showContactStatus(errors[0] || contactForm.dataset.error, 'error');

            const fieldName = Object.keys(result.errors || {})[0];
            contactForm.elements.namedItem(fieldName)?.focus();
        }
    } catch {
        showContactStatus(contactForm.dataset.error, 'error');
    } finally {
        sendButton.disabled = false;
    }
});
