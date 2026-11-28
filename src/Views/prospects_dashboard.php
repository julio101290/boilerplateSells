<?= $this->extend('julio101290\boilerplate\Views\layout\index') ?>

<?= $this->section('content') ?>

<style>
    .dash-hero {
        background: linear-gradient(135deg, #4b060d 0%, #630812 100%);
        color: #fff;
        border-radius: 10px;
        padding: 18px 22px;
        margin-bottom: 18px;
    }
    .dash-pill {
        border: 1px solid rgba(255,255,255,.35);
        color: #fff;
        background: transparent;
        border-radius: 20px;
        padding: 4px 15px;
        font-size: .85rem;
        margin: 0 6px 6px 0;
        cursor: pointer;
    }
    .dash-pill.active, .dash-pill:hover { background: #fff; color: #630812; font-weight: 600; }
    .dash-kpi { background: #fff; border: 1px solid #e9ecef; border-radius: 10px; padding: 16px 18px; height: 100%; }
    .dash-kpi-label { font-size: .82rem; color: #6c757d; font-weight: 600; }
    .dash-kpi-num { font-size: 1.75rem; font-weight: 700; color: #212529; margin-top: 4px; }
    .dash-card { background: #fff; border: 1px solid #e9ecef; border-radius: 10px; padding: 18px; margin-bottom: 16px; height: 100%; }
    .btn-crm-red { background: #a60d1e; border-color: #a60d1e; color: #fff; }
    .btn-crm-red:hover { background: #890a18; border-color: #890a18; color: #fff; }
</style>

<!-- Filter Header -->
<div class="dash-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="small mb-2 font-weight-bold"><?= lang('prospects.filters.branch') ?></div>
            <div>
                <?php foreach ($branches as $b) : ?>
                    <button type="button" class="dash-pill js-dash-branch" data-id="<?= esc($b['id']) ?>">
                        <?= esc($b['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-md-4 text-md-right mt-2 mt-md-0 d-flex justify-content-md-end align-items-center" style="gap:8px;">
            <select id="dashYear" class="form-control form-control-sm" style="width:100px;">
                <?php for ($y = $year; $y >= $year - 4; $y--) : ?>
                    <option value="<?= $y ?>" <?= $y === $year ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
            <button type="button" id="btnDashClear" class="btn btn-crm-red btn-sm">
                <i class="fas fa-broom mr-1"></i><?= lang('prospects.clearFilters') ?>
            </button>
        </div>
    </div>
</div>

<!-- 5 KPI Cards -->
<div class="row mb-3">
    <div class="col-lg col-md-4 col-sm-6 mb-2">
        <div class="dash-kpi">
            <div class="dash-kpi-label"><?= lang('prospects.kpis.createdProspects') ?></div>
            <div class="dash-kpi-num" id="dKpiProspects">0</div>
        </div>
    </div>
    <div class="col-lg col-md-4 col-sm-6 mb-2">
        <div class="dash-kpi">
            <div class="dash-kpi-label"><?= lang('prospects.kpis.closedCustomers') ?></div>
            <div class="dash-kpi-num" id="dKpiCustomers">0</div>
        </div>
    </div>
    <div class="col-lg col-md-4 col-sm-6 mb-2">
        <div class="dash-kpi">
            <div class="dash-kpi-label"><?= lang('prospects.kpis.projects') ?></div>
            <div class="dash-kpi-num" id="dKpiProjects">0</div>
        </div>
    </div>
    <div class="col-lg col-md-6 col-sm-6 mb-2">
        <div class="dash-kpi">
            <div class="dash-kpi-label"><?= lang('prospects.kpis.visits') ?></div>
            <div class="dash-kpi-num" id="dKpiVisits">0</div>
        </div>
    </div>
    <div class="col-lg col-md-6 col-sm-12 mb-2">
        <div class="dash-kpi">
            <div class="dash-kpi-label"><?= lang('prospects.kpis.competitorProducts') ?></div>
            <div class="dash-kpi-num" id="dKpiCompetitors">0</div>
        </div>
    </div>
</div>

<!-- Months of the Year Table -->
<div class="dash-card mb-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 font-weight-bold"><?= lang('prospects.charts.monthsOfYear') ?></h5>
        <input type="text" id="dashMonthSearch" class="form-control form-control-sm bg-light" style="max-width:220px;" placeholder="<?= lang('prospects.filters.search') ?>">
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="text-muted small text-uppercase">
                <tr>
                    <th>Mes</th>
                    <th><?= lang('prospects.tabs.activeProspects') ?></th>
                    <th><?= lang('prospects.tabs.customers') ?></th>
                    <th><?= lang('prospects.kpis.projects') ?></th>
                    <th><?= lang('prospects.kpis.visits') ?></th>
                    <th><?= lang('prospects.kpis.competitorProducts') ?></th>
                </tr>
            </thead>
            <tbody id="dashMonthsBody"></tbody>
        </table>
    </div>
</div>

<!-- 6 Charts Grid -->
<div class="row">
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="dash-card">
            <h6 class="font-weight-bold mb-3"><?= lang('prospects.charts.prospectsByBranch') ?></h6>
            <canvas id="chartProspectsBranch" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="dash-card">
            <h6 class="font-weight-bold mb-3"><?= lang('prospects.charts.customersByBranch') ?></h6>
            <canvas id="chartCustomersBranch" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="dash-card">
            <h6 class="font-weight-bold mb-3"><?= lang('prospects.charts.projectsByBranch') ?></h6>
            <canvas id="chartProjectsBranch" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="dash-card">
            <h6 class="font-weight-bold mb-3"><?= lang('prospects.charts.visitsByBranch') ?></h6>
            <canvas id="chartVisitsBranch" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="dash-card">
            <h6 class="font-weight-bold mb-3"><?= lang('prospects.charts.visitType') ?></h6>
            <canvas id="chartVisitType" height="220"></canvas>
        </div>
    </div>
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="dash-card">
            <h6 class="font-weight-bold mb-3"><?= lang('prospects.charts.visitByStatus') ?></h6>
            <canvas id="chartVisitStatus" height="220"></canvas>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const URL_DATA = '<?= base_url('admin/prospects/dashboard-data') ?>';
    const L = {
        qty: '<?= esc(lang('prospects.charts.quantity'), 'js') ?>',
        followup: '<?= esc(lang('prospects.visitTypes.followup'), 'js') ?>',
        supply: '<?= esc(lang('prospects.visitTypes.supply'), 'js') ?>',
        prospect: '<?= esc(lang('prospects.statusLabels.prospect'), 'js') ?>',
        customer: '<?= esc(lang('prospects.statusLabels.customer'), 'js') ?>',
        other: '<?= esc(lang('prospects.statusLabels.other'), 'js') ?>'
    };

    let selectedBranch = 0;
    let monthsCache = [];
    const charts = {};

    function fmtNum(n) { return Number(n || 0).toLocaleString(); }

    function renderMonthsTable() {
        const q = ($('#dashMonthSearch').val() || '').toLowerCase();
        const rows = monthsCache.filter(m => !q || String(m.label).toLowerCase().includes(q));
        $('#dashMonthsBody').html(rows.map(m => `
            <tr>
                <td class="font-weight-bold">${m.label}</td>
                <td>${m.prospects}</td>
                <td>${m.customers}</td>
                <td>${m.projects}</td>
                <td>${m.visits}</td>
                <td>${m.competitors}</td>
            </tr>`).join(''));
    }

    function drawBar(id, labels, values) {
        if (charts[id]) charts[id].destroy();
        charts[id] = new Chart(document.getElementById(id), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: L.qty,
                    data: values,
                    backgroundColor: '#b31b2c',
                    borderRadius: 4,
                    maxBarThickness: 28
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'top', align: 'start' } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }

    function drawDoughnut(id, labels, values, colors) {
        if (charts[id]) charts[id].destroy();
        charts[id] = new Chart(document.getElementById(id), {
            type: 'doughnut',
            data: {
                labels: labels.map((lbl, i) => `${lbl} (${values[i]})`),
                datasets: [{ data: values, backgroundColor: colors, borderWidth: 2 }]
            },
            options: {
                responsive: true,
                cutout: '68%',
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    function loadDashboard() {
        $.post(URL_DATA, { branch_id: selectedBranch, year: $('#dashYear').val() }, function (res) {
            if (res.status !== 'success') return;
            $('#dKpiProspects').text(fmtNum(res.kpis.prospects));
            $('#dKpiCustomers').text(fmtNum(res.kpis.customers));
            $('#dKpiProjects').text(fmtNum(res.kpis.projects));
            $('#dKpiVisits').text(fmtNum(res.kpis.visits));
            $('#dKpiCompetitors').text(fmtNum(res.kpis.competitors));

            monthsCache = res.months || [];
            renderMonthsTable();

            const c = res.charts;
            drawBar('chartProspectsBranch', c.branch_labels, c.prospects_by_branch);
            drawBar('chartCustomersBranch', c.branch_labels, c.customers_by_branch);
            drawBar('chartProjectsBranch', c.branch_labels, c.projects_by_branch);
            drawBar('chartVisitsBranch', c.branch_labels, c.visits_by_branch);

            drawDoughnut(
                'chartVisitType',
                [L.followup, L.supply],
                [c.visit_types.followup || 0, c.visit_types.supply || 0],
                ['#b31b2c', '#1565c0']
            );
            drawDoughnut(
                'chartVisitStatus',
                [L.prospect, L.customer, L.other],
                [c.visit_statuses.prospect || 0, c.visit_statuses.customer || 0, c.visit_statuses.other || 0],
                ['#b31b2c', '#1565c0', '#2e7d32']
            );
        }, 'json');
    }

    $('.js-dash-branch').on('click', function () {
        const id = Number($(this).data('id'));
        if (selectedBranch === id) {
            selectedBranch = 0;
            $(this).removeClass('active');
        } else {
            selectedBranch = id;
            $('.js-dash-branch').removeClass('active');
            $(this).addClass('active');
        }
        loadDashboard();
    });

    $('#dashYear').on('change', loadDashboard);
    $('#dashMonthSearch').on('input', renderMonthsTable);
    $('#btnDashClear').on('click', function () {
        selectedBranch = 0;
        $('.js-dash-branch').removeClass('active');
        $('#dashMonthSearch').val('');
        loadDashboard();
    });

    loadDashboard();
})();
</script>
<?= $this->endSection() ?>