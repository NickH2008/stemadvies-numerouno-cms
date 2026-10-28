const accessGrid = document.querySelector('#access-grid');
const accessDialog = document.querySelector('#access-dialog');
const accessForm = document.querySelector('#access-form');
const accessFeedback = document.querySelector('#access-feedback');
const accessEmpty = document.querySelector('#access-empty');
const createPartyDialog = document.querySelector('#create-party-dialog');
const createPartyForm = document.querySelector('#create-party-form');
let activeCard = null;
let feedbackTimer;

function openAccessDialog(card) {
    activeCard = card;
    accessForm.reset();
    accessForm.elements.username.value = card.dataset.username || card.dataset.shortName.toLowerCase();
    accessForm.elements.is_active.checked = card.dataset.accountId === '' || card.dataset.isActive === '1';
    document.querySelector('#access-dialog-title').textContent = card.dataset.accountId
        ? 'Inloggegevens instellen'
        : 'Toegang instellen';
    document.querySelector('#access-dialog-description').textContent = `Stel de toegang voor ${card.dataset.partyName} in.`;
    document.querySelector('#access-password').value = '';
    document.querySelector('#access-form-error').hidden = true;
    accessDialog.showModal();
    accessForm.elements.username.focus();
}

function generatePassword() {
    const alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%';
    const values = new Uint8Array(16);
    window.crypto.getRandomValues(values);
    accessForm.elements.password.value = Array.from(values, (value) => alphabet[value % alphabet.length]).join('');
    accessForm.elements.password.type = 'text';
    accessForm.elements.password.focus();
    accessForm.elements.password.select();
}

function showFeedback(message) {
    accessFeedback.textContent = message;
    accessFeedback.classList.add('is-visible');
    window.clearTimeout(feedbackTimer);
    feedbackTimer = window.setTimeout(() => accessFeedback.classList.remove('is-visible'), 3200);
}

function updateCard(card, account) {
    card.dataset.accountId = account.account_id;
    card.dataset.username = account.username;
    card.dataset.isActive = String(account.is_active);
    card.querySelector('.username-value').textContent = account.username;
    card.querySelector('.password-value').textContent = '••••••••••••';

    const status = card.querySelector('.account-status');
    const active = account.is_active === 1;
    status.className = `account-status ${active ? 'is-active' : 'is-disabled'}`;
    status.lastChild.textContent = active ? 'Actief' : 'Geblokkeerd';
    card.querySelector('[data-edit-access]').textContent = 'Nieuw wachtwoord instellen';
}

accessGrid.addEventListener('click', (event) => {
    const button = event.target.closest('[data-edit-access]');
    if (button) openAccessDialog(button.closest('.access-card'));
});

document.querySelectorAll('[data-close-dialog]').forEach((button) => {
    button.addEventListener('click', () => accessDialog.close());
});

accessDialog.addEventListener('click', (event) => {
    if (event.target === accessDialog) accessDialog.close();
});

document.querySelector('#generate-password').addEventListener('click', generatePassword);

accessForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const saveButton = document.querySelector('#save-access');
    const errorMessage = document.querySelector('#access-form-error');
    saveButton.disabled = true;

    try {
        const response = await fetch(`${BASE_PATH}/admin/api/access/${encodeURIComponent(activeCard.dataset.partyId)}`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                username: accessForm.elements.username.value.trim(),
                password: accessForm.elements.password.value,
                is_active: accessForm.elements.is_active.checked ? 1 : 0,
            }),
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Toegang opslaan is niet gelukt.');
        }

        updateCard(activeCard, result.data);
        accessDialog.close();
        showFeedback('Toegang opgeslagen.');
    } catch (error) {
        errorMessage.textContent = error.message;
        errorMessage.hidden = false;
    } finally {
        saveButton.disabled = false;
    }
});

if (accessGrid.children.length === 0) {
    accessEmpty.hidden = false;
}

document.querySelector('#open-create-party').addEventListener('click', () => {
    createPartyForm.reset();
    createPartyForm.elements.is_active.checked = true;
    document.querySelector('#create-party-error').hidden = true;
    createPartyDialog.showModal();
    createPartyForm.elements.name.focus();
});

document.querySelectorAll('[data-close-party-dialog]').forEach((button) => {
    button.addEventListener('click', () => createPartyDialog.close());
});

createPartyDialog.addEventListener('click', (event) => {
    if (event.target === createPartyDialog) createPartyDialog.close();
});

createPartyForm.addEventListener('submit', async (event) => {
    event.preventDefault();
    const saveButton = document.querySelector('#create-party-save');
    const errorMessage = document.querySelector('#create-party-error');
    saveButton.disabled = true;

    try {
        const response = await fetch(BASE_PATH + '/admin/api/parties', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                name: createPartyForm.elements.name.value.trim(),
                short_name: createPartyForm.elements.short_name.value.trim(),
                website: createPartyForm.elements.website.value.trim(),
                logo_path: createPartyForm.elements.logo_path.value.trim(),
                is_active: createPartyForm.elements.is_active.checked ? 1 : 0,
                sort_order: 0,
            }),
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Partij aanmaken is niet gelukt.');
        }

        createPartyDialog.close();
        window.location.reload();
    } catch (error) {
        errorMessage.textContent = error.message;
        errorMessage.hidden = false;
    } finally {
        saveButton.disabled = false;
    }
});