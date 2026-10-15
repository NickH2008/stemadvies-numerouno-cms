const list = document.querySelector('#statement-list');
const dialog = document.querySelector('#statement-dialog');
const form = document.querySelector('#statement-form');
const count = document.querySelector('#statement-count');
const emptyState = document.querySelector('#empty-state');
const axisSelect = document.querySelector('#axis-select');
const directionSelect = document.querySelector('#direction-select');
const apiUrl = '/admin/api/statements';

async function requestStatement(url, method, payload) {
    const response = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json' },
        body: payload ? JSON.stringify(payload) : undefined,
    });
    const result = await response.json();
    if (!response.ok || !result.success) {
        throw new Error(result.message || 'De actie is niet gelukt.');
    }
    return result.data;
}

function refreshStatements() {
    const cards = list.querySelectorAll('.statement-card');
    count.textContent = `${cards.length} ${cards.length === 1 ? 'stelling' : 'stellingen'}`;
    emptyState.hidden = cards.length > 0;
}

function updateDirectionLabels() {
    const axis = axisSelect.selectedOptions[0];
    const labelMax = axis?.dataset.labelMax || 'Maximum van de as';
    const labelMin = axis?.dataset.labelMin || 'Minimum van de as';
    directionSelect.querySelector('option[value="1"]').textContent = labelMax;
    directionSelect.querySelector('option[value="-1"]').textContent = labelMin;
}

function makeCard(statement) {
    const card = document.createElement('article');
    card.className = 'statement-card';
    card.dataset.statementId = statement.id;

    const number = document.createElement('span');
    number.className = 'statement-number';
    number.textContent = list.querySelectorAll('.statement-card').length + 1;

    const info = document.createElement('div');
    info.className = 'statement-info';
    const category = document.createElement('span');
    category.className = 'statement-category';
    category.textContent = statement.category_name;
    const text = document.createElement('p');
    text.className = 'statement-text';
    text.textContent = statement.text;
    info.append(category, text);

    card.append(number, info);
    if (String(statement.is_active) === '0') {
        const inactive = document.createElement('span');
        inactive.className = 'statement-inactive';
        inactive.textContent = 'Inactief';
        card.append(inactive);
    }
    return card;
}

document.querySelector('#add-statement').addEventListener('click', () => {
    form.reset();
    updateDirectionLabels();
    dialog.showModal();
    form.elements.text.focus();
});
axisSelect.addEventListener('change', updateDirectionLabels);
document.querySelectorAll('[data-close]').forEach((button) => button.addEventListener('click', () => dialog.close()));
dialog.addEventListener('click', (event) => {
    if (event.target === dialog) dialog.close();
});
form.addEventListener('submit', async (event) => {
    event.preventDefault();
    const payload = {
        text: form.elements.text.value.trim(),
        category_id: Number(form.elements.category_id.value),
        axis_id: Number(form.elements.axis_id.value),
        axis_dir: Number(form.elements.axis_dir.value),
        weight: Number(form.elements.weight.value),
        is_active: form.elements.is_active.checked ? 1 : 0,
    };

    try {
        const statement = await requestStatement(apiUrl, 'POST', payload);
        list.append(makeCard(statement));
        dialog.close();
        refreshStatements();
    } catch (error) {
        window.alert(error.message);
    }
});
