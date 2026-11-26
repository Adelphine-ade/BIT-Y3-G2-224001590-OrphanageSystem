// CareBridge interactions: accessible live search, validation and action feedback.
(function () {
    'use strict';

    function appendCell(row, value, className) {
        const td = document.createElement('td');
        td.textContent = value === null || value === undefined || value === '' ? '—' : String(value);
        if (className) td.className = className;
        row.appendChild(td);
    }

    function appendActions(row, item, config) {
        const td = document.createElement('td');
        const wrap = document.createElement('div');
        wrap.className = 'actions';

        const edit = document.createElement('a');
        edit.className = 'btn action-edit';
        edit.textContent = 'Edit';
        edit.href = config.editUrl(item);
        wrap.appendChild(edit);

        const form = document.createElement('form');
        form.method = 'post';
        form.action = config.deleteUrl;
        form.className = 'inline-form';
        form.addEventListener('submit', function (event) {
            if (!window.confirm(config.confirmText)) event.preventDefault();
        });

        const csrf = document.createElement('input');
        csrf.type = 'hidden'; csrf.name = 'csrf_token';
        csrf.value = window.CAREBRIDGE_CSRF || '';
        const id = document.createElement('input');
        id.type = 'hidden'; id.name = 'id';
        id.value = String(item[config.idKey]);
        const remove = document.createElement('button');
        remove.type = 'submit';
        remove.className = 'btn action-delete';
        remove.textContent = 'Delete';
        form.append(csrf, id, remove);
        wrap.appendChild(form);
        td.appendChild(wrap);
        row.appendChild(td);
    }

    function setupSearch(config) {
        const input = document.getElementById(config.input);
        const tbody = document.getElementById(config.rows);
        const status = document.getElementById(config.status);
        const empty = document.getElementById(config.empty);
        if (!input || !tbody || !status || !empty || !config.url) return;

        let timer = null;
        let controller = null;
        const originalRows = Array.from(tbody.children);

        function render(items) {
            tbody.replaceChildren();
            items.forEach(item => {
                const tr = document.createElement('tr');
                config.columns(item).forEach((value, index) => appendCell(tr, value, config.cellClasses?.[index]));
                appendActions(tr, item, config);
                tbody.appendChild(tr);
            });
            empty.hidden = items.length !== 0;
            status.textContent = items.length + (items.length === 1 ? ' record' : ' records');
        }

        async function search() {
            const term = input.value.trim();
            if (!term) {
                if (controller) controller.abort();
                tbody.replaceChildren(...originalRows);
                empty.hidden = tbody.children.length !== 0;
                status.textContent = tbody.children.length + (tbody.children.length === 1 ? ' record' : ' records');
                return;
            }
            if (controller) controller.abort();
            controller = new AbortController();
            status.textContent = 'Searching…';
            try {
                const response = await fetch(config.url + '&q=' + encodeURIComponent(term), {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                    signal: controller.signal
                });
                if (!response.ok) throw new Error('Search request failed.');
                const payload = await response.json();
                if (!Array.isArray(payload.data)) throw new Error('Invalid search response.');
                render(payload.data);
            } catch (error) {
                if (error.name !== 'AbortError') status.textContent = 'Search unavailable. Please try again.';
            }
        }
        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(search, 220);
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Gentle count-up treatment for dashboard metrics; the final value is
        // always the server-rendered value and no data is fetched or changed.
        document.querySelectorAll('.count-up[data-count]').forEach(function (node) {
            const target = Number(node.dataset.count);
            if (!Number.isFinite(target) || target < 0) return;
            const duration = 850;
            const started = performance.now();
            const decimals = Number(node.dataset.decimals || 0);
            function tick(now) {
                const progress = Math.min(1, (now - started) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = target * eased;
                node.textContent = new Intl.NumberFormat(undefined, {
                    maximumFractionDigits: decimals,
                    minimumFractionDigits: decimals
                }).format(current);
                if (progress < 1) requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        });

        // User search is limited to rows already authorised and rendered by PHP.
        const userSearch = document.getElementById('userSearch');
        const userRows = document.getElementById('userRows');
        const userStatus = document.getElementById('userSearchStatus');
        const userEmpty = document.getElementById('userSearchEmpty');
        if (userSearch && userRows && userStatus && userEmpty) {
            const rows = Array.from(userRows.querySelectorAll('tr[data-search]'));
            const updateUsers = function () {
                const term = userSearch.value.trim().toLocaleLowerCase();
                let visible = 0;
                rows.forEach(row => {
                    const match = row.dataset.search.includes(term);
                    row.hidden = !match;
                    if (match) visible++;
                });
                userEmpty.hidden = visible !== 0;
                userStatus.textContent = visible + (visible === 1 ? ' account' : ' accounts');
            };
            userSearch.addEventListener('input', updateUsers);
        }

        setupSearch({
            input: 'childSearch', rows: 'childrenRows', status: 'searchStatus', empty: 'emptyChildren',
            url: window.CHILD_SEARCH_URL, idKey: 'child_id', deleteUrl: window.CHILD_DELETE_URL,
            confirmText: 'Delete this child record?',
            columns: x => [x.child_id, x.full_name, x.dob, x.gender, x.admission_date, x.health_notes || '—'],
            editUrl: x => window.CHILD_EDIT_URL + '&id=' + encodeURIComponent(x.child_id)
        });
        setupSearch({
            input: 'sponsorSearch', rows: 'sponsorsRows', status: 'sponsorSearchStatus', empty: 'emptySponsors',
            url: window.SPONSOR_SEARCH_URL, idKey: 'sponsor_id', deleteUrl: window.SPONSOR_DELETE_URL,
            confirmText: 'Delete this sponsor?',
            columns: x => [x.sponsor_id, x.full_name, x.email, x.phone, x.country],
            editUrl: x => window.SPONSOR_EDIT_URL + '&id=' + encodeURIComponent(x.sponsor_id)
        });
        setupSearch({
            input: 'donationSearch', rows: 'donationsRows', status: 'donationSearchStatus', empty: 'emptyDonations',
            url: window.DONATION_SEARCH_URL, idKey: 'donation_id', deleteUrl: window.DONATION_DELETE_URL,
            confirmText: 'Delete this donation?',
            columns: x => [x.donation_id, x.donated_at, x.sponsor_name, x.child_name || 'General support', x.amount, x.purpose],
            cellClasses: ['', '', '', '', 'amount'],
            editUrl: x => window.DONATION_EDIT_URL + '&id=' + encodeURIComponent(x.donation_id)
        });

        // Lightweight form feedback without replacing server-side validation.
        document.querySelectorAll('form[data-validate]').forEach(form => {
            form.addEventListener('submit', function () {
                const submit = form.querySelector('button[type="submit"]');
                if (submit && form.checkValidity()) {
                    submit.dataset.originalText = submit.textContent;
                    submit.textContent = 'Please wait…';
                    submit.disabled = true;
                }
            });
        });
    });
})();
