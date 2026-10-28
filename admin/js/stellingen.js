const list = document.querySelector('#statement-list');
const dialog = document.querySelector('#statement-dialog');
const form = document.querySelector('#statement-form');
const count = document.querySelector('#statement-count');
const emptyState = document.querySelector('#empty-state');
const axisSelect = document.querySelector('#axis-select');
const directionSelect = document.querySelector('#direction-select');
const searchInput = document.querySelector('#statement-search');
const dialogTitle = document.querySelector('#dialog-title');
const saveButton = document.querySelector('#save-statement');

const apiUrl = BASE_PATH + '/admin/api/statements';
let editingId = null;

async function requestStatement(url, method, payload) {
    const response = await fetch(url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        },
        body: payload ? JSON.stringify(payload) : undefined,
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(result.message || 'De actie is niet gelukt.');
    }

    return result.data;
}

function refreshStatements() {
    const cards = [...list.querySelectorAll('.statement-card')];

    cards.forEach((card, index) => {
        card.querySelector('.statement-number').textContent = index + 1;
    });

    const visibleCards = cards.filter(card => !card.hidden).length;

    count.textContent =
        `${visibleCards} ${visibleCards === 1 ? 'stelling' : 'stellingen'}`;

    emptyState.hidden = visibleCards > 0;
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

    const actions = document.createElement('div');
    actions.className = 'statement-actions';

    const editButton = document.createElement('button');
    editButton.type = 'button';
    editButton.className = 'statement-edit';
    editButton.dataset.action = 'edit';
    editButton.dataset.id = statement.id;
    editButton.textContent = 'Bewerken';

    const deleteButton = document.createElement('button');
    deleteButton.type = 'button';
    deleteButton.className = 'statement-delete';
    deleteButton.dataset.action = 'delete';
    deleteButton.dataset.id = statement.id;
    deleteButton.textContent = 'Verwijderen';

    actions.append(editButton, deleteButton);
    card.append(actions);

    return card;
}

function openCreateDialog() {
    editingId = null;
    form.reset();

    dialogTitle.textContent = 'Stelling toevoegen';
    saveButton.textContent = 'Stelling aanmaken';

    updateDirectionLabels();
    dialog.showModal();
    form.elements.text.focus();
}

async function openEditDialog(id) {
    try {
        const statement = await requestStatement(`${apiUrl}/${id}`, 'GET');

        editingId = String(statement.id);
        form.reset();

        form.elements.text.value = statement.text ?? '';
        form.elements.category_id.value = String(statement.category_id);
        form.elements.axis_id.value = String(statement.axis_id);
        form.elements.axis_dir.value = String(statement.axis_dir);
        form.elements.weight.value = statement.weight;
        form.elements.is_active.checked =
            String(statement.is_active) === '1';

        dialogTitle.textContent = 'Stelling bewerken';
        saveButton.textContent = 'Wijzigingen opslaan';

        updateDirectionLabels();
        dialog.showModal();
        form.elements.text.focus();
    } catch (error) {
        window.alert(error.message);
    }
}

document.querySelector('#add-statement').addEventListener('click', openCreateDialog);

axisSelect.addEventListener('change', updateDirectionLabels);

document.querySelectorAll('[data-close]').forEach(button => {
    button.addEventListener('click', () => dialog.close());
});

dialog.addEventListener('click', event => {
    if (event.target === dialog) dialog.close();
});

list.addEventListener('click', async event => {
    const button = event.target.closest('[data-action]');

    if (!button) return;

    const id = button.dataset.id;

    if (button.dataset.action === 'edit') {
        await openEditDialog(id);
        return;
    }

    if (button.dataset.action === 'delete') {
        if (!window.confirm('Weet je zeker dat je deze stelling wilt verwijderen?')) {
            return;
        }

        try {
            await requestStatement(`${apiUrl}/${id}`, 'DELETE');

            list.querySelector(
                `.statement-card[data-statement-id="${CSS.escape(id)}"]`
            )?.remove();

            refreshStatements();
        } catch (error) {
            window.alert(error.message);
        }
    }
});

form.addEventListener('submit', async event => {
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
        const isEditing = editingId !== null;

        const statement = await requestStatement(
            isEditing ? `${apiUrl}/${editingId}` : apiUrl,
            isEditing ? 'PUT' : 'POST',
            payload
        );

        if (isEditing) {
            const oldCard = list.querySelector(
                `.statement-card[data-statement-id="${CSS.escape(editingId)}"]`
            );

            if (oldCard) {
                oldCard.replaceWith(makeCard(statement));
            }
        } else {
            list.append(makeCard(statement));
        }

        dialog.close();
        editingId = null;

        applySearch();
        refreshStatements();
    } catch (error) {
        window.alert(error.message);
    }
});

function applySearch() {
    const query = searchInput.value.trim().toLocaleLowerCase('nl');

    list.querySelectorAll('.statement-card').forEach(card => {
        card.hidden = !card.textContent.toLocaleLowerCase('nl').includes(query);
    });

    refreshStatements();
}

searchInput.addEventListener('input', applySearch);

refreshStatements();
updateDirectionLabels();
