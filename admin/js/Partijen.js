        const grid = document.querySelector('#party-grid');
        const dialog = document.querySelector('#party-dialog');
        const form = document.querySelector('#party-form');
        const search = document.querySelector('#party-search');
        const count = document.querySelector('#party-count');
        const emptyState = document.querySelector('#empty-state');
        const apiUrl = '/admin/api/parties';
        let editingCard = null;

        function partyLogoUrl(path) {
            const logoPath = (path || '').trim();
            if (!logoPath) return '';
            if (/^(?:https?:)?\/\//i.test(logoPath) || logoPath.startsWith('/')) return logoPath;
            return `/admin/${logoPath.replace(/^(?:\.\/)+/, '')}`;
        }

        async function requestParty(url, method, payload) {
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

        function setPartyWebsite(card, website) {
            const websiteLabel = (website || '').replace(/^https?:\/\//i, '');
            const websiteElement = document.createElement(websiteLabel ? 'a' : 'span');
            websiteElement.className = 'party-website';
            websiteElement.textContent = websiteLabel || 'Geen website';
            if (websiteLabel) {
                websiteElement.href = /^https?:\/\//i.test(website) ? website : `https://${website}`;
                websiteElement.target = '_blank';
                websiteElement.rel = 'noopener noreferrer';
            }
            card.querySelector('.party-website').replaceWith(websiteElement);
            card.dataset.website = websiteLabel;
        }

        function updatePartyCard(card, party) {
            card.dataset.partyId = party.id;
            card.dataset.name = party.name.toLocaleLowerCase('nl');
            card.dataset.shortName = party.short_name;
            card.dataset.logoPath = party.logo_path || '';
            card.dataset.isActive = party.is_active;
            card.dataset.sortOrder = party.sort_order;
            card.querySelector('.party-name').textContent = party.name;
            const logo = card.querySelector('.party-logo');
            if (party.logo_path) {
                const image = document.createElement('img');
                image.src = partyLogoUrl(party.logo_path);
                image.alt = '';
                logo.replaceChildren(image);
            } else {
                logo.textContent = party.short_name;
            }
            setPartyWebsite(card, party.website || '');
        }

        function refreshParties() {
            const query = search.value.trim().toLocaleLowerCase('nl');
            const cards = [...grid.querySelectorAll('.party-card')];
            let visible = 0;
            cards.forEach((card) => {
                const matches = `${card.dataset.name} ${card.dataset.website}`.toLocaleLowerCase('nl').includes(query);
                card.hidden = !matches;
                if (matches) visible += 1;
            });
            count.textContent = `${visible} ${visible === 1 ? 'partij' : 'partijen'}`;
            emptyState.classList.toggle('is-visible', visible === 0);
        }

        function openDialog(card = null) {
            editingCard = card;
            form.reset();
            document.querySelector('#dialog-title').textContent = card ? 'Partij bewerken' : 'Partij toevoegen';
            document.querySelector('#dialog-description').textContent = card
                ? 'Pas de gegevens van deze partij aan.'
                : 'Voeg een partij toe aan de beheeromgeving.';
            document.querySelector('#save-party').textContent = card ? 'Wijzigingen opslaan' : 'Partij aanmaken';
            if (card) {
                form.elements.name.value = card.querySelector('.party-name').textContent;
                form.elements.short.value = card.dataset.shortName;
                form.elements.website.value = card.dataset.website;
                form.elements.logo_path.value = card.dataset.logoPath || '';
                form.elements.is_active.checked = card.dataset.isActive !== '0';
            }
            dialog.showModal();
            form.elements.name.focus();
        }

        function makeCard(party) {
            const card = document.createElement('article');
            card.className = 'party-card';
            card.dataset.partyId = party.id;
            card.dataset.name = party.name.toLocaleLowerCase('nl');
            card.dataset.shortName = party.short_name;
            card.dataset.logoPath = party.logo_path || '';
            card.dataset.isActive = party.is_active;
            card.dataset.sortOrder = party.sort_order;

            const logo = document.createElement('div');
            logo.className = 'party-logo';
            if (party.logo_path) {
                const image = document.createElement('img');
                image.src = partyLogoUrl(party.logo_path);
                image.alt = '';
                logo.append(image);
            } else {
                logo.textContent = party.short_name;
            }
            const info = document.createElement('div');
            info.className = 'party-info';
            const title = document.createElement('h2');
            title.className = 'party-name';
            title.textContent = party.name;
            const link = document.createElement(party.website ? 'a' : 'span');
            link.className = 'party-website';
            link.textContent = (party.website || '').replace(/^https?:\/\//i, '') || 'Geen website';
            if (party.website) {
                link.href = /^https?:\/\//i.test(party.website) ? party.website : `https://${party.website}`;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
            }
            info.append(title, link);

            const actions = document.createElement('div');
            actions.className = 'party-actions';
            actions.innerHTML = '<button class="action-button action-edit" type="button" data-edit>Bewerk</button><button class="action-button action-delete" type="button" data-delete>Wis</button>';
            card.append(logo, info, actions);
            return card;
        }

        document.querySelector('#add-party').addEventListener('click', () => openDialog());
        search.addEventListener('input', refreshParties);
        grid.addEventListener('click', (event) => {
            const button = event.target.closest('button');
            if (!button) return;
            const card = button.closest('.party-card');
            if (button.matches('[data-edit]')) openDialog(card);
            if (button.matches('[data-delete]') && window.confirm(`Weet je zeker dat je ${card.querySelector('.party-name').textContent} wilt verwijderen?`)) {
                requestParty(`${apiUrl}/${encodeURIComponent(card.dataset.partyId)}`, 'DELETE')
                    .then(() => {
                        card.remove();
                        refreshParties();
                    })
                    .catch((error) => window.alert(error.message));
            }
        });
        document.querySelectorAll('[data-close]').forEach((button) => button.addEventListener('click', () => dialog.close()));
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const payload = {
                name: form.elements.name.value.trim(),
                short_name: form.elements.short.value.trim(),
                website: form.elements.website.value.trim().replace(/^https?:\/\//i, '').replace(/\/$/, ''),
                logo_path: form.elements.logo_path.value.trim(),
                is_active: form.elements.is_active.checked ? 1 : 0,
                sort_order: editingCard?.dataset.sortOrder || 0,
            };

            try {
                if (editingCard) {
                    const party = await requestParty(`${apiUrl}/${encodeURIComponent(editingCard.dataset.partyId)}`, 'PUT', payload);
                    updatePartyCard(editingCard, party);
                } else {
                    const party = await requestParty(apiUrl, 'POST', payload);
                    grid.append(makeCard(party));
                }
                dialog.close();
                refreshParties();
            } catch (error) {
                window.alert(error.message);
            }
        });

        refreshParties();