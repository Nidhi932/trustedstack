document.addEventListener('DOMContentLoaded', function () {
    initPartnerHighlight();
    initJobsTable();
});

function initPartnerHighlight() {
    const root = document.querySelector('.careers-partners__logos');
    if (!root) {
        return;
    }

    const columns = Array.from(root.querySelectorAll('.careers-partners__col'));
    const currentByColumn = new Map();

    function activateCard(card) {
        card.classList.add('careers-logo-card--active');
        const img = card.querySelector('img');
        if (img && img.dataset.srcActive) {
            img.src = img.dataset.srcActive;
        }
    }

    function deactivateCard(card) {
        card.classList.remove('careers-logo-card--active');
        const img = card.querySelector('img');
        if (img && img.dataset.srcDefault) {
            img.src = img.dataset.srcDefault;
        }
    }

    function bestCardInColumn(column, visibleTop, visibleBottom, hotspotY) {
        const cards = column.querySelectorAll('.careers-logo-card');
        let best = null;
        let bestDist = Infinity;

        cards.forEach((card) => {
            const rect = card.getBoundingClientRect();
            const overlapping = rect.bottom > visibleTop && rect.top < visibleBottom;
            if (!overlapping) {
                return;
            }

            const centerY = rect.top + rect.height / 2;
            const fullyInView = rect.top >= visibleTop && rect.bottom <= visibleBottom;
            const dist = Math.abs(centerY - hotspotY);
            const score = fullyInView ? dist : dist + 400;
            if (score < bestDist) {
                bestDist = score;
                best = card;
            }
        });

        return best;
    }

    function update() {
        const rootRect = root.getBoundingClientRect();
        const fade = rootRect.height * 0.2;
        const visibleTop = rootRect.top + fade;
        const visibleBottom = rootRect.bottom - fade;
        const hotspotY = (visibleTop + visibleBottom) / 2;

        columns.forEach((column) => {
            const best = bestCardInColumn(column, visibleTop, visibleBottom, hotspotY);
            const current = currentByColumn.get(column);
            if (best === current) {
                return;
            }
            if (current) {
                deactivateCard(current);
            }
            if (best) {
                activateCard(best);
            }
            currentByColumn.set(column, best);
        });
    }

    function tick() {
        update();
        requestAnimationFrame(tick);
    }

    requestAnimationFrame(tick);
}

function initJobsTable() {
    const body = document.querySelector('[data-jobs-body]');
    if (!body) {
        return;
    }

    const rows = Array.from(body.querySelectorAll('tr'));
    const searchInput = document.querySelector('[data-jobs-search]');
    const countEl = document.querySelector('[data-jobs-count]');
    const pageEl = document.querySelector('[data-jobs-page]');
    const perPageSelect = document.querySelector('[data-jobs-per-page]');
    const prevBtn = document.querySelector('[data-jobs-prev]');
    const nextBtn = document.querySelector('[data-jobs-next]');
    const emptyEl = document.querySelector('[data-jobs-empty]');
    const pager = document.querySelector('[data-jobs-pager]');
    const table = document.querySelector('.careers-jobs__table');

    let page = 1;

    function filteredRows() {
        const query = (searchInput?.value || '').trim().toLowerCase();
        if (!query) {
            return rows;
        }
        return rows.filter((row) => row.textContent.toLowerCase().includes(query));
    }

    function render() {
        const matches = filteredRows();
        const perPage = Number(perPageSelect?.value || 10);
        const totalPages = Math.max(1, Math.ceil(matches.length / perPage));
        if (page > totalPages) {
            page = totalPages;
        }
        const start = (page - 1) * perPage;
        const visible = matches.slice(start, start + perPage);

        rows.forEach((row) => {
            row.style.display = 'none';
        });
        visible.forEach((row) => {
            row.style.display = '';
        });

        if (countEl) {
            countEl.textContent = String(matches.length);
        }
        if (pageEl) {
            pageEl.textContent = String(page);
        }
        if (prevBtn) {
            prevBtn.disabled = page <= 1;
        }
        if (nextBtn) {
            nextBtn.disabled = page >= totalPages;
        }
        const hasData = matches.length > 0;
        if (emptyEl) {
            emptyEl.hidden = hasData;
        }
        if (pager) {
            pager.hidden = !hasData;
        }
        if (table) {
            table.hidden = !hasData;
        }
    }

    searchInput?.addEventListener('input', function () {
        page = 1;
        render();
    });
    perPageSelect?.addEventListener('change', function () {
        page = 1;
        render();
    });
    prevBtn?.addEventListener('click', function () {
        if (page <= 1) {
            return;
        }
        page -= 1;
        render();
    });
    nextBtn?.addEventListener('click', function () {
        const perPage = Number(perPageSelect?.value || 10);
        const totalPages = Math.max(1, Math.ceil(filteredRows().length / perPage));
        if (page >= totalPages) {
            return;
        }
        page += 1;
        render();
    });

    render();
}
