const partySelect = document.querySelector('#party-select');
const saveButton = document.querySelector('#save-positions');
const summary = document.querySelector('#position-summary');
const cards = [...document.querySelectorAll('.position-card')];
const apiUrl = '/admin/api/positions';

// { party_id: { statement_id: position } }
const positions = JSON.parse(document.querySelector('#positions-data').textContent);
let dirty = false;

function currentPositions() {
    return positions[partySelect.value] || {};
}

function setDirty(value) {
    dirty = value;
    saveButton.textContent = dirty ? 'Opslaan •' : 'Opslaan';
}

function updateSummary() {
    const counts = { 1: 0, 0: 0, '-1': 0 };
    let open = 0;
    cards.forEach((card) => {
        const checked = card.querySelector('input:checked');
        if (checked) counts[checked.value]++;
        else open++;
    });
    summary.textContent = `${counts[1]} eens · ${counts[0]} neutraal · ${counts[-1]} oneens · ${open} niet ingevuld`;
}

function loadParty() {
    const current = currentPositions();
    cards.forEach((card) => {
        const position = current[card.dataset.statementId];
        card.querySelectorAll('input').forEach((input) => {
            input.checked = position !== undefined && Number(input.value) === position;
        });
    });
    setDirty(false);
    updateSummary();
}

async function savePositions() {
    const payload = { party_id: Number(partySelect.value), positions: {} };
    cards.forEach((card) => {
        const checked = card.querySelector('input:checked');
        if (checked) payload.positions[card.dataset.statementId] = Number(checked.value);
    });

    if (Object.keys(payload.positions).length === 0) {
        window.alert('Kies voor minstens één stelling een standpunt.');
        return;
    }

    saveButton.disabled = true;
    try {
        const response = await fetch(apiUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(result.message || 'De actie is niet gelukt.');
        }
        positions[payload.party_id] = { ...currentPositions(), ...payload.positions };
        setDirty(false);
    } catch (error) {
        window.alert(error.message);
    } finally {
        saveButton.disabled = false;
    }
}

if (partySelect.options.length) {
    let previousParty = partySelect.value;
    partySelect.addEventListener('change', () => {
        if (dirty && !window.confirm('Je hebt niet-opgeslagen wijzigingen. Toch wisselen van partij?')) {
            partySelect.value = previousParty;
            return;
        }
        previousParty = partySelect.value;
        loadParty();
    });
    document.querySelector('#position-list').addEventListener('change', () => {
        setDirty(true);
        updateSummary();
    });
    saveButton.addEventListener('click', savePositions);
    window.addEventListener('beforeunload', (event) => {
        if (dirty) event.preventDefault();
    });

    loadParty();
}
