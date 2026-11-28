<?= $this->extend('julio101290\boilerplate\Views\layout\index') ?>
<?= $this->section('content') ?>

<style>
    .vis-hero {
        background: linear-gradient(135deg, #4b060d 0%, #630812 100%);
        color: #fff;
        border-radius: 10px;
        padding: 18px 22px;
        margin-bottom: 18px;
    }
    .vis-pill-dark {
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #fff;
        background: transparent;
        border-radius: 20px;
        padding: 4px 14px;
        font-size: 0.84rem;
        margin: 0 6px 6px 0;
        cursor: pointer;
        transition: all 0.15s;
    }
    .vis-pill-dark:hover, .vis-pill-dark.active {
        background: #fff;
        color: #630812;
        font-weight: 600;
        border-color: #fff;
    }
    .vis-dark-input {
        background: rgba(255, 255, 255, 0.14) !important;
        border: 1px solid rgba(255, 255, 255, 0.28) !important;
        color: #fff !important;
        border-radius: 6px;
    }
    .vis-dark-input option { color: #212529; background: #fff; }
    .btn-crm-red { background: #a60d1e; border-color: #a60d1e; color: #fff; }
    .btn-crm-red:hover { background: #890a18; border-color: #890a18; color: #fff; }
    .vis-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 18px 20px;
        margin-bottom: 18px;
        height: 100%;
    }
    .vis-prox-box {
        width: 22px;
        height: 22px;
        border-radius: 5px;
        display: inline-block;
        vertical-align: middle;
    }
    .vis-prox-green  { background: #2d5a36; }
    .vis-prox-yellow { background: #f5e6a3; }
    .vis-prox-red    { background: #f27474; }
    .vis-prox-dark   { background: #141414; }
    .vis-row { cursor: pointer; }
    .vis-row:hover { background-color: #fafbfc; }
    .pill-followup { background: #fdecee; color: #a60d1e; border-radius: 12px; padding: 3px 10px; font-size: .78rem; font-weight: 600; }
    .pill-supply   { background: #e3f2fd; color: #0d47a1; border-radius: 12px; padding: 3px 10px; font-size: .78rem; font-weight: 600; }
    .pill-customer { background: #e3f2fd; color: #0d47a1; border-radius: 12px; padding: 3px 10px; font-size: .78rem; font-weight: 600; }
    .pill-prospect { background: #fdecee; color: #a60d1e; border-radius: 12px; padding: 3px 10px; font-size: .78rem; font-weight: 600; }
    .pill-project  { border-radius: 12px; padding: 3px 10px; font-size: .78rem; font-weight: 600; display: inline-block; }
    .vis-page-btn {
        border: none;
        background: transparent;
        color: #495057;
        width: 30px;
        height: 30px;
        border-radius: 6px;
        font-size: .85rem;
        margin: 0 2px;
        cursor: pointer;
    }
    .vis-page-btn.active { background: #fdecee; color: #a60d1e; font-weight: 700; }
    .vis-page-btn:disabled { opacity: .4; cursor: default; }

    /* User hover card */
    .user-hover-link { color: #212529; border-bottom: 1px dotted #adb5bd; cursor: pointer; }
    .user-hover-popover { z-index: 1080 !important; min-width: 260px; max-width: 310px; border-radius: 8px; overflow: hidden; }
    .user-card-body { padding: 12px 14px; background: #fff; }
    .user-card-header { display: flex; align-items: center; gap: 12px; padding-bottom: 10px; border-bottom: 1px solid #f0f0f0; }
    .user-card-avatar, .user-card-initials { width: 50px; height: 50px; border-radius: 50%; flex-shrink: 0; }
    .user-card-avatar { object-fit: cover; border: 2px solid #e9ecef; }
    .user-card-initials { background: #a60d1e; color: #fff; font-size: 1rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }
    .user-card-meta { padding-top: 8px; font-size: .82rem; color: #495057; }
</style>

<!-- Filter Hero Bar -->
<div class="vis-hero">
    <div class="mb-3">
        <button type="button" class="vis-pill-dark js-v-preset" data-preset="today"><?= lang('visits.filters.today') ?></button>
        <button type="button" class="vis-pill-dark js-v-preset" data-preset="week"><?= lang('visits.filters.thisWeek') ?></button>
        <button type="button" class="vis-pill-dark js-v-preset" data-preset="month"><?= lang('visits.filters.thisMonth') ?></button>
        <button type="button" class="vis-pill-dark js-v-preset" data-preset="year"><?= lang('visits.filters.thisYear') ?></button>
        <button type="button" class="vis-pill-dark active js-v-preset" data-preset="all"><?= lang('visits.filters.custom') ?></button>
    </div>

    <div class="row">
        <div class="col-md-3 mb-2">
            <label class="small mb-1"><?= lang('visits.filters.startDate') ?></label>
            <input type="date" id="vDateFrom" class="form-control form-control-sm vis-dark-input">
        </div>
        <div class="col-md-3 mb-2">
            <label class="small mb-1"><?= lang('visits.filters.endDate') ?></label>
            <input type="date" id="vDateTo" class="form-control form-control-sm vis-dark-input">
        </div>
        <?php if ($canViewAll) : ?>
            <div class="col-md-4 mb-2">
                <label class="small mb-1"><?= lang('visits.filters.seller') ?></label>
                <select id="vSeller" class="form-control form-control-sm vis-dark-input">
                    <option value="0"><?= lang('visits.filters.allSellers') ?></option>
                    <?php foreach ($sellers as $s) : ?>
                        <option value="<?= esc($s['id']) ?>">
                            <?= esc($s['full_name'] . ' (@' . $s['username'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div class="col-md-2 d-flex align-items-end mb-2">
            <button type="button" id="vBtnClear" class="btn btn-crm-red btn-sm btn-block">
                <i class="fas fa-broom mr-1"></i><?= lang('visits.clearFilters') ?>
            </button>
        </div>
    </div>

    <div class="mt-2">
        <div class="small mb-1"><?= lang('visits.filters.branch') ?></div>
        <div>
            <?php foreach ($branches as $b) : ?>
                <button type="button" class="vis-pill-dark js-v-branch" data-id="<?= esc($b['id']) ?>">
                    <?= esc($b['name']) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Visits Table Card -->
<div class="vis-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h5 class="mb-2 mb-md-0 font-weight-bold">
            <?= lang('visits.title') ?> (<span id="visitsTotalCount">0</span>)
        </h5>
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <div class="input-group input-group-sm" style="width: 230px;">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0"><i class="fas fa-search text-muted"></i></span>
                </div>
                <input type="text" id="vSearch" class="form-control bg-light border-left-0" placeholder="<?= lang('visits.filters.search') ?>">
            </div>

            <!-- Extra Filter Dropdown -->
            <div class="dropdown">
                <button class="btn btn-light btn-sm border dropdown-toggle" type="button" id="vFilterMenu" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-filter mr-1 text-muted"></i><?= lang('visits.filters.filterBtn') ?>
                </button>
                <div class="dropdown-menu dropdown-menu-right p-3 shadow" style="min-width: 240px;" onclick="event.stopPropagation();">
                    <div class="form-group mb-2">
                        <label class="small font-weight-bold mb-1"><?= lang('visits.fields.type') ?></label>
                        <select id="vTypeFilter" class="form-control form-control-sm">
                            <option value=""><?= lang('visits.filters.all') ?></option>
                            <option value="followup"><?= lang('visits.types.followup') ?></option>
                            <option value="supply"><?= lang('visits.types.supply') ?></option>
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <label class="small font-weight-bold mb-1"><?= lang('visits.fields.status') ?></label>
                        <select id="vStatusFilter" class="form-control form-control-sm">
                            <option value=""><?= lang('visits.filters.all') ?></option>
                            <option value="prospect"><?= lang('visits.statuses.prospect') ?></option>
                            <option value="customer"><?= lang('visits.statuses.customer') ?></option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold mb-1"><?= lang('visits.fields.coordinates') ?></label>
                        <select id="vCoordsFilter" class="form-control form-control-sm">
                            <option value=""><?= lang('visits.filters.all') ?></option>
                            <option value="with"><?= lang('visits.filters.withCoords') ?></option>
                            <option value="without"><?= lang('visits.filters.withoutCoords') ?></option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-sm mb-0 align-middle">
            <thead class="text-muted small text-uppercase">
                <tr>
                    <th style="width:32px;"></th>
                    <th style="width:28px;" class="text-center"><i class="fas fa-map-pin text-danger"></i></th>
                    <th><?= lang('visits.fields.dateTime') ?></th>
                    <th><?= lang('visits.fields.businessName') ?></th>
                    <th><?= lang('visits.fields.type') ?></th>
                    <th><?= lang('visits.fields.status') ?></th>
                    <th><?= lang('visits.fields.project') ?></th>
                    <th class="text-right"><?= lang('visits.fields.distance') ?></th>
                    <th><?= lang('visits.fields.user') ?></th>
                </tr>
            </thead>
            <tbody id="visitsTableBody">
                <tr><td colspan="9" class="text-center text-muted py-4">—</td></tr>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center align-items-center mt-3" id="visitsPagination"></div>
</div>

<!-- 3 Doughnut Charts -->
<div class="row">
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="vis-card">
            <h6 class="font-weight-bold mb-3"><?= lang('visits.charts.visitType') ?></h6>
            <canvas id="chartVisitType" height="230"></canvas>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="vis-card">
            <h6 class="font-weight-bold mb-3"><?= lang('visits.charts.clientStatus') ?></h6>
            <canvas id="chartClientStatus" height="230"></canvas>
        </div>
    </div>
    <div class="col-lg-4 col-md-12 mb-3">
        <div class="vis-card">
            <h6 class="font-weight-bold mb-3"><?= lang('visits.charts.byUser') ?></h6>
            <canvas id="chartByUser" height="230"></canvas>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const BASE = '<?= base_url('admin/visits') ?>';
    const L = {
        followup: '<?= esc(lang('visits.types.followup'), 'js') ?>',
        supply: '<?= esc(lang('visits.types.supply'), 'js') ?>',
        prospect: '<?= esc(lang('visits.statuses.prospect'), 'js') ?>',
        customer: '<?= esc(lang('visits.statuses.customer'), 'js') ?>',
        noRecords: '<?= esc(lang('visits.msg.no_records'), 'js') ?>',
        active: '<?= esc(lang('visits.userCard.active'), 'js') ?>',
        inactive: '<?= esc(lang('visits.userCard.inactive'), 'js') ?>',
        noEmail: '<?= esc(lang('visits.userCard.noEmail'), 'js') ?>',
        memberSince: '<?= esc(lang('visits.userCard.memberSince'), 'js') ?>',
        notFound: '<?= esc(lang('visits.userCard.notFound'), 'js') ?>'
    };

    const PROJECT_PALETTE = [
        { bg: '#fdecee', fg: '#a60d1e' },
        { bg: '#e8f5e9', fg: '#2e7d32' },
        { bg: '#e3f2fd', fg: '#1565c0' },
        { bg: '#fff8e1', fg: '#8d6e00' },
        { bg: '#f3e5f5', fg: '#6a1b9a' },
        { bg: '#e0f2f1', fg: '#00695c' }
    ];
    const CHART_USER_COLORS = ['#b31b2c', '#1565c0', '#2e7d32', '#ef6c00', '#6a1b9a', '#00838f', '#c62828', '#37474f'];

    let selectedBranch = 0;
    let currentPage = 1;
    let searchTimer = null;
    const charts = {};

    function escHtml(v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
    }

    function fmtDate(d) { return d.toISOString().slice(0, 10); }

    function projectBadgeStyle(title) {
        let hash = 0;
        for (let i = 0; i < title.length; i++) hash = ((hash << 5) - hash) + title.charCodeAt(i);
        const c = PROJECT_PALETTE[Math.abs(hash) % PROJECT_PALETTE.length];
        return `background:${c.bg};color:${c.fg};`;
    }

    function initials(name) {
        const parts = String(name || '?').trim().split(/\s+/).filter(Boolean);
        return (parts.length >= 2 ? parts[0][0] + parts[1][0] : String(name || '?').slice(0, 2)).toUpperCase();
    }

    function buildUserCard(u) {
        const name = u.full_name || u.username || '-';
        const ini = initials(name);
        const av = u.avatar_url
            ? `<img src="${escHtml(u.avatar_url)}" class="user-card-avatar" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="user-card-initials" style="display:none;">${escHtml(ini)}</div>`
            : `<div class="user-card-initials">${escHtml(ini)}</div>`;
        const badge = u.active === true ? `<span class="badge badge-success mt-1">${escHtml(L.active)}</span>` : (u.active === false ? `<span class="badge badge-secondary mt-1">${escHtml(L.inactive)}</span>` : '');
        const meta = u.found
            ? `<div><i class="far fa-envelope mr-1"></i>${u.email ? escHtml(u.email) : `<em>${escHtml(L.noEmail)}</em>`}</div>`
              + (u.created_at ? `<div><i class="far fa-calendar-alt mr-1"></i>${escHtml(L.memberSince)}: ${escHtml(u.created_at)}</div>` : '')
            : `<em class="text-muted">${escHtml(L.notFound)}</em>`;
        return `<div class="user-card-body"><div class="user-card-header">${av}<div><div class="font-weight-bold">${escHtml(name)}</div><div class="small text-muted">@${escHtml(u.username || '-')}</div>${badge}</div></div><div class="user-card-meta">${meta}</div></div>`;
    }

    function disposePopovers() {
        $('#visitsTableBody [data-toggle="user-popover"]').popover('dispose');
        $('.user-hover-popover').remove();
    }

    function drawDoughnut(id, labels, values, colors) {
        if (charts[id]) charts[id].destroy();
        charts[id] = new Chart(document.getElementById(id), {
            type: 'doughnut',
            data: {
                labels: labels.map((lbl, i) => `${lbl} ${values[i]}`),
                datasets: [{ data: values, backgroundColor: colors, borderWidth: 2 }]
            },
            options: {
                responsive: true,
                cutout: '72%',
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } }
            }
        });
    }

    function renderPagination(page, totalPages) {
        if (totalPages <= 1) {
            $('#visitsPagination').empty();
            return;
        }
        let html = `<button class="vis-page-btn border js-page" data-page="${page - 1}" ${page <= 1 ? 'disabled' : ''}><i class="fas fa-chevron-left"></i></button>`;
        const start = Math.max(1, page - 3);
        const end = Math.min(totalPages, start + 6);
        for (let p = start; p <= end; p++) {
            html += `<button class="vis-page-btn ${p === page ? 'active' : ''} js-page" data-page="${p}">${p}</button>`;
        }
        html += `<button class="vis-page-btn border js-page" data-page="${page + 1}" ${page >= totalPages ? 'disabled' : ''}><i class="fas fa-chevron-right"></i></button>`;
        $('#visitsPagination').html(html);
    }

    function loadVisits(page = 1) {
        currentPage = page;
        disposePopovers();

        const params = {
            branch_id: selectedBranch,
            seller_id: $('#vSeller').length ? $('#vSeller').val() : 0,
            date_from: $('#vDateFrom').val(),
            date_to: $('#vDateTo').val(),
            search: $('#vSearch').val(),
            visit_type: $('#vTypeFilter').val(),
            status_snapshot: $('#vStatusFilter').val(),
            coords_filter: $('#vCoordsFilter').val(),
            page: currentPage,
            per_page: 20
        };

        $.post(BASE + '/list-data', params, function (res) {
            if (res.status !== 'success') return;
            $('#visitsTotalCount').text(res.total);

            if (!res.rows || !res.rows.length) {
                $('#visitsTableBody').html(`<tr><td colspan="9" class="text-center text-muted py-4">${escHtml(L.noRecords)}</td></tr>`);
            } else {
                const html = res.rows.map(r => {
                    const coordIcon = r.has_coords ? '<i class="fas fa-check text-danger"></i>' : '<i class="fas fa-times text-muted"></i>';
                    const typePill = r.visit_type === 'supply'
                        ? `<span class="pill-supply">${escHtml(L.supply)}</span>`
                        : `<span class="pill-followup">${escHtml(L.followup)}</span>`;
                    const statusPill = r.status_snapshot === 'customer'
                        ? `<span class="pill-customer">${escHtml(L.customer)}</span>`
                        : `<span class="pill-prospect">${escHtml(L.prospect)}</span>`;
                    const projPill = r.project_title
                        ? `<span class="pill-project" style="${projectBadgeStyle(r.project_title)}">${escHtml(r.project_title)}</span>`
                        : '';
                    const uCard = buildUserCard(r.user_info || { full_name: r.user_name, username: r.user_name, found: false });

                    return `
                        <tr class="vis-row" data-url="${BASE}/show/${r.id}">
                            <td class="align-middle"><span class="vis-prox-box vis-prox-${escHtml(r.proximity_color)}"></span></td>
                            <td class="align-middle text-center">${coordIcon}</td>
                            <td class="align-middle font-weight-bold text-nowrap">${escHtml(r.formatted_date)}</td>
                            <td class="align-middle">${escHtml(r.business_name)}</td>
                            <td class="align-middle text-nowrap">${typePill}</td>
                            <td class="align-middle text-nowrap">${statusPill}</td>
                            <td class="align-middle text-nowrap">${projPill}</td>
                            <td class="align-middle text-right text-nowrap">${escHtml(r.distance_km)}</td>
                            <td class="align-middle text-nowrap">
                                <span class="user-hover-link" data-toggle="user-popover" data-content="${escHtml(uCard)}" onclick="event.stopPropagation();">
                                    ${escHtml(r.user_name)}
                                </span>
                            </td>
                        </tr>`;
                }).join('');
                $('#visitsTableBody').html(html);

                $('#visitsTableBody [data-toggle="user-popover"]').popover({
                    html: true, sanitize: false, trigger: 'hover', placement: 'left', boundary: 'window', container: 'body',
                    template: '<div class="popover user-hover-popover shadow"><div class="arrow"></div><div class="popover-body p-0"></div></div>'
                });
            }

            renderPagination(res.page, res.totalPages);

            // Render the 3 doughnut charts
            const c = res.charts;
            drawDoughnut('chartVisitType', [L.followup, L.supply], [c.visit_types.followup || 0, c.visit_types.supply || 0], ['#b31b2c', '#1565c0']);
            drawDoughnut('chartClientStatus', [L.prospect, L.customer], [c.client_status.prospect || 0, c.client_status.customer || 0], ['#b31b2c', '#1565c0']);
            const uColors = (c.by_user.labels || []).map((_, idx) => CHART_USER_COLORS[idx % CHART_USER_COLORS.length]);
            drawDoughnut('chartByUser', c.by_user.labels || [], c.by_user.values || [], uColors);
        }, 'json');
    }

    // Row click -> open visit detail
    $(document).on('click', '.vis-row', function () {
        window.location.href = $(this).data('url');
    });

    // Pagination click
    $(document).on('click', '.js-page', function () {
        const p = Number($(this).data('page'));
        if (p > 0) loadVisits(p);
    });

    // Date presets
    $('.js-v-preset').on('click', function () {
        $('.js-v-preset').removeClass('active');
        $(this).addClass('active');
        const preset = $(this).data('preset');
        const now = new Date();
        let from = '', to = fmtDate(now);

        if (preset === 'today') from = to;
        else if (preset === 'week') {
            const d = new Date(now);
            d.setDate(d.getDate() - (d.getDay() === 0 ? 6 : d.getDay() - 1));
            from = fmtDate(d);
        } else if (preset === 'month') from = fmtDate(new Date(now.getFullYear(), now.getMonth(), 1));
        else if (preset === 'year') from = fmtDate(new Date(now.getFullYear(), 0, 1));
        else { from = ''; to = ''; }

        $('#vDateFrom').val(from);
        $('#vDateTo').val(to);
        loadVisits(1);
    });

    $('.js-v-branch').on('click', function () {
        const id = Number($(this).data('id'));
        if (selectedBranch === id) {
            selectedBranch = 0;
            $(this).removeClass('active');
        } else {
            selectedBranch = id;
            $('.js-v-branch').removeClass('active');
            $(this).addClass('active');
        }
        loadVisits(1);
    });

    $('#vDateFrom, #vDateTo, #vSeller, #vTypeFilter, #vStatusFilter, #vCoordsFilter').on('change', () => loadVisits(1));
    $('#vSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadVisits(1), 300);
    });

    $('#vBtnClear').on('click', function () {
        selectedBranch = 0;
        $('.js-v-branch').removeClass('active');
        $('.js-v-preset').removeClass('active').filter('[data-preset="all"]').addClass('active');
        $('#vDateFrom, #vDateTo, #vSearch, #vTypeFilter, #vStatusFilter, #vCoordsFilter').val('');
        if ($('#vSeller').length) $('#vSeller').val('0');
        loadVisits(1);
    });

    loadVisits(1);
})();
</script>
<?= $this->endSection() ?>