/* =====================================================================
   Finance Dashboard — front-end behaviours
   ===================================================================== */
(function () {
    'use strict';

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    /* ------------------------------------------------ Theme -------------- */
    const THEME_KEY = 'fd-theme';
    const root = document.documentElement;

    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        try { localStorage.setItem(THEME_KEY, theme); } catch (e) { }
        const icon = document.querySelector('#themeToggle i');
        if (icon) icon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
    }

    function initTheme() {
        let theme = 'light';
        try { theme = localStorage.getItem(THEME_KEY) || root.getAttribute('data-theme') || 'light'; } catch (e) { }
        applyTheme(theme);
    }

    document.addEventListener('click', function (e) {
        if (e.target.closest('#themeToggle')) {
            const current = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(current);
        }
    });

    /* ------------------------------------------------ Sidebar ------------ */
    document.addEventListener('click', function (e) {
        if (e.target.closest('#sidebarCollapse')) {
            document.querySelector('.sidebar')?.classList.toggle('collapsed');
        }
        if (e.target.closest('#menuToggle')) {
            document.querySelector('.sidebar')?.classList.toggle('open');
            document.querySelector('.overlay')?.classList.toggle('show');
        }
        if (e.target.closest('.overlay')) {
            document.querySelector('.sidebar')?.classList.remove('open');
            document.querySelector('.overlay')?.classList.remove('show');
        }
        const navLink = e.target.closest('.sidebar .nav-link');
        if (navLink && window.innerWidth <= 991) {
            document.querySelector('.sidebar')?.classList.remove('open');
            document.querySelector('.overlay')?.classList.remove('show');
        }
        if (e.target.closest('#notifToggle')) {
            document.querySelector('#notifPanel')?.classList.toggle('show');
        }
    });

    /* ------------------------------------------------ AJAX helper -------- */
    async function api(url, options = {}) {
        const opts = Object.assign({
            headers: {
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        }, options);

        // If a plain object body is passed, JSON-encode it.
        if (opts.body && !(opts.body instanceof FormData) && typeof opts.body === 'object') {
            opts.headers['Content-Type'] = 'application/json';
            opts.body = JSON.stringify(opts.body);
        }

        const res = await fetch(url, opts);
        let data = {};
        try { data = await res.json(); } catch (e) { }
        if (!res.ok) {
            const err = new Error(data.message || 'Request failed');
            err.status = res.status;
            err.data = data;
            throw err;
        }
        return data;
    }
    window.fdApi = api;

    /* ------------------------------------------------ Toast -------------- */
    function toast(message, icon = 'success') {
        if (window.Swal) {
            window.Swal.fire({
                toast: true, position: 'top-end', timer: 2600, showConfirmButton: false,
                icon, title: message,
            });
        } else {
            alert(message);
        }
    }
    window.fdToast = toast;

    /* ------------------------------------------------ Confirm delete ----- */
    document.addEventListener('click', async function (e) {
        const btn = e.target.closest('[data-delete-url]');
        if (!btn) return;
        e.preventDefault();

        const url = btn.getAttribute('data-delete-url');
        const label = btn.getAttribute('data-delete-label') || 'this item';

        const run = async () => {
            try {
                const data = await api(url, { method: 'DELETE' });
                toast(data.message || 'Deleted.');
                const row = btn.closest('[data-row]');
                if (row) { row.style.transition = 'opacity .3s'; row.style.opacity = '0'; setTimeout(() => row.remove(), 300); }
                else setTimeout(() => location.reload(), 700);
            } catch (err) {
                toast(err.message || 'Could not delete.', 'error');
            }
        };

        if (window.Swal) {
            const r = await window.Swal.fire({
                title: 'Are you sure?',
                text: `This will permanently remove ${label}.`,
                icon: 'warning', showCancelButton: true,
                confirmButtonText: 'Yes, delete', confirmButtonColor: '#ef4444',
                cancelButtonText: 'Cancel',
            });
            if (r.isConfirmed) run();
        } else if (confirm(`Delete ${label}?`)) {
            run();
        }
    });

    /* ------------------------------------------------ AJAX forms --------- */
    // Any form with data-ajax will submit via fetch and show a toast.
    document.addEventListener('submit', async function (e) {
        const form = e.target.closest('form[data-ajax]');
        if (!form) return;
        e.preventDefault();

        const submitBtn = form.querySelector('[type="submit"]');
        const original = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) { submitBtn.disabled = true; submitBtn.innerHTML = '<span class="spinner"></span> Saving…'; }

        try {
            // Always POST over fetch; Laravel reads _method for PUT/PATCH/DELETE.
            const body = new FormData(form);
            const declared = (form.getAttribute('method') || 'POST').toUpperCase();
            if (declared !== 'GET' && declared !== 'POST' && !body.has('_method')) {
                body.append('_method', declared);
            }

            const data = await api(form.action, { method: 'POST', body });
            toast(data.message || 'Saved.');
            form.reset();
            const modalId = form.getAttribute('data-close-modal');
            if (modalId && window.bootstrap) {
                const modalEl = document.getElementById(modalId);
                if (modalEl) window.bootstrap.Modal.getInstance(modalEl)?.hide();
            }
            setTimeout(() => location.reload(), 800);
        } catch (err) {
            if (err.data && err.data.errors) {
                const first = Object.values(err.data.errors)[0];
                toast(Array.isArray(first) ? first[0] : String(first), 'error');
            } else {
                toast(err.message || 'Something went wrong.', 'error');
            }
        } finally {
            if (submitBtn) { submitBtn.disabled = false; submitBtn.innerHTML = original; }
        }
    });

    /* ------------------------------------------------ DataTables --------- */
    function initDataTables() {
        if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.DataTable) return;
        window.jQuery('table[data-datatable]').each(function () {
            if (window.jQuery.fn.DataTable.isDataTable(this)) return;
            window.jQuery(this).DataTable({
                pageLength: 10,
                lengthChange: false,
                order: [],
                language: { search: '', searchPlaceholder: 'Search…' },
            });
        });
    }

    /* ------------------------------------------------ Dashboard charts --- */
    async function initDashboardCharts() {
        const holder = document.getElementById('chart-income-expense');
        if (!holder || !window.Chart) return;

        const url = holder.getAttribute('data-charts-url');
        let payload;
        try { payload = await api(url); }
        catch (e) { return; }

        const css = getComputedStyle(document.documentElement);
        const textColor = css.getPropertyValue('--text-soft').trim() || '#475569';
        const gridColor = 'rgba(148,163,184,.15)';
        Chart.defaults.color = textColor;
        Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";

        // Income vs Expense (bar)
        const ie = payload.income_vs_expense;
        new Chart(holder, {
            type: 'bar',
            data: {
                labels: ie.labels,
                datasets: [
                    { label: 'Income', data: ie.income, backgroundColor: '#10b981', borderRadius: 6, maxBarThickness: 18 },
                    { label: 'Expense', data: ie.expense, backgroundColor: '#ef4444', borderRadius: 6, maxBarThickness: 18 },
                ],
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } } },
                scales: { x: { grid: { display: false } }, y: { grid: { color: gridColor }, ticks: { callback: v => '₹' + v } } },
            },
        });

        // Expense by category (doughnut)
        const cat = payload.expense_category;
        const catHolder = document.getElementById('chart-category');
        if (catHolder && cat.labels.length) {
            new Chart(catHolder, {
                type: 'doughnut',
                data: { labels: cat.labels, datasets: [{ data: cat.data, backgroundColor: cat.colors, borderWidth: 0 }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'right', labels: { usePointStyle: true, boxWidth: 8, padding: 12 } } } },
            });
        }

        // Savings trend (line)
        const sav = payload.savings_trend;
        const savHolder = document.getElementById('chart-savings');
        if (savHolder) {
            const ctx = savHolder.getContext('2d');
            const grad = ctx.createLinearGradient(0, 0, 0, 240);
            grad.addColorStop(0, 'rgba(99,102,241,.35)');
            grad.addColorStop(1, 'rgba(99,102,241,0)');
            new Chart(savHolder, {
                type: 'line',
                data: { labels: sav.labels, datasets: [{ label: 'Cumulative savings', data: sav.data, borderColor: '#6366f1', backgroundColor: grad, fill: true, tension: .4, pointRadius: 0, borderWidth: 3 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { grid: { color: gridColor }, ticks: { callback: v => '₹' + v } } } },
            });
        }

        // Bank-wise balance (bar horizontal)
        const bank = payload.bank_balance;
        const bankHolder = document.getElementById('chart-bank');
        if (bankHolder && bank.labels.length) {
            new Chart(bankHolder, {
                type: 'bar',
                data: { labels: bank.labels, datasets: [{ data: bank.data, backgroundColor: bank.colors, borderRadius: 6 }] },
                options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { grid: { color: gridColor }, ticks: { callback: v => '₹' + v } }, y: { grid: { display: false } } } },
            });
        }
    }

    /* ------------------------------------------------ Modal cleanup ------ */
    // Safety net: whenever a modal is hidden, remove any orphaned backdrop
    // and reset the body so a black overlay can never get "stuck".
    function cleanupModalArtifacts() {
        document.querySelectorAll('.modal-backdrop').forEach(function (el) {
            // Only remove backdrops with no visible modal open.
            if (!document.querySelector('.modal.show')) el.remove();
        });
        if (!document.querySelector('.modal.show')) {
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('overflow');
            document.body.style.removeProperty('padding-right');
        }
    }
    document.addEventListener('hidden.bs.modal', cleanupModalArtifacts);

    /* ------------------------------------------------ Boot --------------- */
    document.addEventListener('DOMContentLoaded', function () {
        initTheme();
        initDataTables();
        initDashboardCharts();
        // Clear any leftover overlay from a previous navigation.
        cleanupModalArtifacts();
    });
})();
