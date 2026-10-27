const partySelect = document.querySelector('#party-select');
const summary = document.querySelector('#position-summary');
const cards = [...document.querySelectorAll('.position-card')];
const readonlyDialog = document.querySelector('#readonly-dialog');

// { party_id: { statement_id: position } }
const positions = JSON.parse(document.querySelector('#positions-data').textContent);

function currentPositions() {
    return positions[partySelect.value] || {};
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
    updateSummary();
}

function showReadonlyNotice() {
    if (!readonlyDialog.open) readonlyDialog.showModal();
}

if (partySelect.options.length) {
    partySelect.addEventListener('change', () => {
        loadParty();
    });

    document.querySelectorAll('.position-options').forEach((options) => {
        options.addEventListener('click', (event) => {
            const option = event.target.closest('.position-option');
            if (!option) return;

            event.preventDefault();
            const card = options.closest('.position-card');
            const selectedPosition = currentPositions()[card.dataset.statementId];
            const clickedPosition = Number(option.querySelector('input').value);
            if (selectedPosition !== clickedPosition) {
                showReadonlyNotice();
            }
        });

        options.addEventListener('change', (event) => {
            const card = options.closest('.position-card');
            const selectedPosition = currentPositions()[card.dataset.statementId];
            if (Number(event.target.value) !== selectedPosition) {
                loadParty();
                showReadonlyNotice();
            }
        });
    });

    loadParty();
}

document.querySelectorAll('[data-close-readonly-dialog]').forEach((button) => {
    button.addEventListener('click', () => readonlyDialog.close());
});

readonlyDialog.addEventListener('click', (event) => {
    if (event.target === readonlyDialog) readonlyDialog.close();
});
