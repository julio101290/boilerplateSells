<?= $this->include('julio101290\boilerplate\Views\load\select2') ?>
<?= $this->extend('julio101290\boilerplate\Views\layout\index') ?>

<?= $this->section('content') ?>

<style>
    .crm-hero-bar {
        background: linear-gradient(135deg, #4b060d 0%, #630812 100%);
        color: #fff;
        border-radius: 10px;
        padding: 18px 22px;
        margin-bottom: 18px;
    }
    .crm-pill-dark {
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
    .crm-pill-dark:hover, .crm-pill-dark.active {
        background: #ffffff;
        color: #630812;
        font-weight: 600;
        border-color: #ffffff;
    }
    .crm-pill-light {
        border: 1px solid #d4d8dd;
        color: #343a40;
        background: #fff;
        border-radius: 20px;
        padding: 5px 15px;
        font-size: 0.85rem;
        margin: 0 6px 6px 0;
        cursor: pointer;
        transition: all 0.15s;
    }
    .crm-pill-light.active {
        background: #a60d1e;
        color: #fff;
        border-color: #a60d1e;
        font-weight: 600;
    }
    .crm-dark-input {
        background: rgba(255, 255, 255, 0.14) !important;
        border: 1px solid rgba(255, 255, 255, 0.28) !important;
        color: #fff !important;
        border-radius: 6px;
    }
    .crm-dark-input option { color: #212529; background: #fff; }
    .crm-kpi-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 16px 18px;
        height: 100%;
    }
    .crm-kpi-title { font-size: 0.82rem; color: #6c757d; font-weight: 600; }
    .crm-kpi-value { font-size: 1.75rem; font-weight: 700; color: #212529; line-height: 1.2; margin: 4px 0; }
    .crm-kpi-sub { font-size: 0.78rem; color: #6c757d; }
    .btn-crm-red { background: #a60d1e; border-color: #a60d1e; color: #fff; }
    .btn-crm-red:hover { background: #890a18; border-color: #890a18; color: #fff; }
    .crm-tabs .nav-link { color: #6c757d; font-weight: 600; border: none; border-bottom: 3px solid transparent; padding: 12px 20px; }
    .crm-tabs .nav-link.active { color: #a60d1e; border-bottom-color: #a60d1e; background: transparent; }
    .badge-branch { background: #fdecee; color: #a60d1e; font-weight: 600; border-radius: 12px; padding: 4px 10px; }
    .badge-seller { background: #e3f2fd; color: #0d47a1; font-weight: 600; border-radius: 12px; padding: 4px 10px; }
    .badge-segment { background: #e8f5e9; color: #2e7d32; font-weight: 600; border-radius: 12px; padding: 4px 10px; }
    .crm-modal-red-box { background: #a60d1e; color: #fff; padding: 14px 18px; }
    .crm-section-box { border: 1px solid #e9ecef; border-radius: 10px; padding: 16px; margin-bottom: 14px; }
    .crm-loc-banner { background: #e6f4ea; color: #137333; border-radius: 8px; padding: 10px 14px; cursor: pointer; font-weight: 600; }
    .crm-loc-banner.pending { background: #f8f9fa; color: #495057; border: 1px dashed #ced4da; }
    /* Audit log styles */
    .log-diff-item { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; padding: 4px 0; border-bottom: 1px dashed #e9ecef; }
    .log-diff-item:last-child { border-bottom: none; }
    .log-field-label { font-weight: 600; color: #495057; min-width: 110px; }
    .log-val-old { background: #fdecea; color: #b71c1c; padding: 2px 8px; border-radius: 4px; text-decoration: line-through; font-size: .88rem; }
    .log-val-new { background: #e8f5e9; color: #1b5e20; padding: 2px 8px; border-radius: 4px; font-weight: 600; font-size: .88rem; }
    .log-val-neutral { background: #f1f3f5; color: #212529; padding: 2px 8px; border-radius: 4px; font-size: .88rem; }
    .user-log-trigger { display: inline-flex; align-items: center; gap: 8px; cursor: pointer; padding: 3px 6px; border-radius: 20px; }
    .user-log-trigger:hover { background: #eef2f7; }
    .user-log-name { font-weight: 600; color: #0056b3; border-bottom: 1px dotted #0056b3; }
    .user-mini-avatar, .user-mini-initials { width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0; }
    .user-mini-avatar { object-fit: cover; border: 1px solid #dee2e6; }
    .user-mini-initials { background: #3c8dbc; color: #fff; font-size: .72rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; }
    .user-hover-popover { z-index: 1080 !important; min-width: 260px; max-width: 310px; border-radius: 8px; overflow: hidden; }
    .user-card-body { padding: 12px 14px; background: #fff; }
    .user-card-header { display: flex; align-items: center; gap: 12px; padding-bottom: 10px; border-bottom: 1px solid #f0f0f0; }
    .user-card-avatar, .user-card-initials { width: 52px; height: 52px; border-radius: 50%; flex-shrink: 0; }
    .user-card-avatar { object-fit: cover; border: 2px solid #e9ecef; }
    .user-card-initials { background: #3c8dbc; color: #fff; font-size: 1.1rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }
    .user-card-meta { padding-top: 8px; font-size: .82rem; color: #495057; }
</style>

<!-- Filter Hero Bar -->
<div class="crm-hero-bar">
    <div class="mb-3">
        <button type="button" class="crm-pill-dark js-date-preset" data-preset="today"><?= lang('prospects.filters.today') ?></button>
        <button type="button" class="crm-pill-dark js-date-preset" data-preset="week"><?= lang('prospects.filters.thisWeek') ?></button>
        <button type="button" class="crm-pill-dark js-date-preset" data-preset="month"><?= lang('prospects.filters.thisMonth') ?></button>
        <button type="button" class="crm-pill-dark js-date-preset" data-preset="year"><?= lang('prospects.filters.thisYear') ?></button>
        <button type="button" class="crm-pill-dark active js-date-preset" data-preset="all"><?= lang('prospects.filters.custom') ?></button>
    </div>

    <div class="row">
        <div class="col-md-3 mb-2">
            <label class="small mb-1"><?= lang('prospects.filters.startDate') ?></label>
            <input type="date" id="filterDateFrom" class="form-control form-control-sm crm-dark-input">
        </div>
        <div class="col-md-3 mb-2">
            <label class="small mb-1"><?= lang('prospects.filters.endDate') ?></label>
            <input type="date" id="filterDateTo" class="form-control form-control-sm crm-dark-input">
        </div>
        <?php if ($canViewAll) : ?>
            <div class="col-md-4 mb-2">
                <label class="small mb-1"><?= lang('prospects.filters.seller') ?></label>
                <select id="filterSeller" class="form-control form-control-sm crm-dark-input">
                    <option value="0"><?= lang('prospects.filters.allSeller') ?></option>
                    <?php foreach ($sellers as $seller) : ?>
                        <option value="<?= esc($seller['id']) ?>">
                            <?= esc($seller['full_name'] . ' (@' . $seller['username'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div class="col-md-2 d-flex align-items-end mb-2">
            <button type="button" id="btnClearFilters" class="btn btn-crm-red btn-sm btn-block">
                <i class="fas fa-broom mr-1"></i><?= lang('prospects.clearFilters') ?>
            </button>
        </div>
    </div>

    <div class="mt-2">
        <div class="small mb-1"><?= lang('prospects.filters.branch') ?></div>
        <div id="filterBranchPills">
            <?php foreach ($branches as $b) : ?>
                <button type="button" class="crm-pill-dark js-branch-filter" data-id="<?= esc($b['id']) ?>">
                    <?= esc($b['name']) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- KPI Cards + Export -->
<div class="row mb-3 align-items-stretch">
    <div class="col-md-3 col-sm-6 mb-2">
        <div class="crm-kpi-card">
            <div class="crm-kpi-title"><?= lang('prospects.kpis.createdProspects') ?></div>
            <div class="crm-kpi-value" id="kpiCreated">0</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-2">
        <div class="crm-kpi-card">
            <div class="crm-kpi-title"><?= lang('prospects.kpis.activeProspects') ?></div>
            <div class="crm-kpi-value" id="kpiActive">0</div>
            <div class="crm-kpi-sub" id="kpiActiveCoords">0 / 0 <?= lang('prospects.kpis.withCoords') ?></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-2">
        <div class="crm-kpi-card">
            <div class="crm-kpi-title"><?= lang('prospects.kpis.closedCustomers') ?></div>
            <div class="crm-kpi-value" id="kpiClosed">0</div>
            <div class="crm-kpi-sub" id="kpiClosedCoords">0 / 0 <?= lang('prospects.kpis.withCoords') ?></div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-2">
        <div class="crm-kpi-card d-flex flex-column justify-content-between">
            <div>
                <div class="crm-kpi-title"><?= lang('prospects.kpis.projects') ?></div>
                <div class="crm-kpi-value" id="kpiProjects">0</div>
                <div class="crm-kpi-sub" id="kpiProjectsCoords">0 / 0 <?= lang('prospects.kpis.withCoords') ?></div>
            </div>
            <div class="mt-2 text-right">
                <a href="<?= base_url('admin/prospects/dashboard') ?>" class="btn btn-outline-secondary btn-xs mr-1">
                    <i class="fas fa-chart-bar"></i> Dashboard
                </a>
                <button type="button" id="btnExportCsv" class="btn btn-crm-red btn-xs">
                    <i class="fas fa-file-csv mr-1"></i><?= lang('prospects.export') ?>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Main Card with Tabs -->
<div class="card">
    <div class="card-header bg-white p-0 border-bottom">
        <ul class="nav nav-tabs crm-tabs justify-content-around" id="prospectsTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#tabProspects" role="tab">
                    <i class="far fa-clock mr-1"></i><?= lang('prospects.tabs.activeProspects') ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#tabCustomers" role="tab">
                    <i class="fas fa-users mr-1"></i><?= lang('prospects.tabs.customers') ?>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#tabProjects" role="tab">
                    <i class="fas fa-hard-hat mr-1"></i><?= lang('prospects.tabs.projects') ?>
                </a>
            </li>
        </ul>
    </div>

    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <h5 class="mb-2 mb-md-0 font-weight-bold"><?= lang('prospects.title') ?></h5>
            <div class="d-flex align-items-center" style="gap: 8px;">
                <div class="input-group input-group-sm" style="width: 240px;">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-light border-right-0"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    <input type="text" id="filterSearch" class="form-control bg-light border-left-0" placeholder="<?= lang('prospects.filters.search') ?>">
                </div>
                <button type="button" class="btn btn-crm-red btn-sm btnAddProspect" data-toggle="modal" data-target="#modalProspect">
                    <i class="fas fa-plus mr-1"></i><?= lang('prospects.add') ?>
                </button>
            </div>
        </div>

        <div class="tab-content">
            <!-- Tab 1: Active Prospects -->
            <div class="tab-pane fade show active" id="tabProspects" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle">
                        <thead class="text-muted small text-uppercase">
                            <tr>
                                <th style="width:36px;"><i class="fas fa-map-pin text-danger"></i></th>
                                <th><?= lang('prospects.fields.business_name') ?></th>
                                <th><?= lang('prospects.fields.branch') ?></th>
                                <th><?= lang('prospects.fields.assigned_user') ?></th>
                                <th><?= lang('prospects.fields.segment') ?></th>
                                <th class="text-center"><?= lang('prospects.fields.projects_count') ?></th>
                                <th class="text-center"><?= lang('prospects.fields.visits_count') ?></th>
                                <th class="text-center"><?= lang('prospects.fields.week_visits') ?></th>
                                <th class="text-right"><?= lang('prospects.fields.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody id="tbodyProspects"></tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 2: Converted Customers -->
            <div class="tab-pane fade" id="tabCustomers" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle">
                        <thead class="text-muted small text-uppercase">
                            <tr>
                                <th style="width:36px;"><i class="fas fa-map-pin text-danger"></i></th>
                                <th><?= lang('prospects.fields.business_name') ?></th>
                                <th><?= lang('prospects.fields.branch') ?></th>
                                <th><?= lang('prospects.fields.assigned_user') ?></th>
                                <th><?= lang('prospects.fields.segment') ?></th>
                                <th class="text-center"><?= lang('prospects.fields.projects_count') ?></th>
                                <th class="text-center"><?= lang('prospects.fields.visits_count') ?></th>
                                <th class="text-center"><?= lang('prospects.fields.week_visits') ?></th>
                                <th class="text-right"><?= lang('prospects.fields.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody id="tbodyCustomers"></tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 3: Projects -->
            <div class="tab-pane fade" id="tabProjects" role="tabpanel">
                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle">
                        <thead class="text-muted small text-uppercase">
                            <tr>
                                <th style="width:36px;"><i class="fas fa-map-pin text-danger"></i></th>
                                <th><?= lang('prospects.fields.title') ?></th>
                                <th><?= lang('prospects.fields.business_name') ?></th>
                                <th><?= lang('prospects.fields.branch') ?></th>
                                <th class="text-right">m³</th>
                                <th class="text-right">Bloques</th>
                                <th class="text-center"><?= lang('prospects.fields.visits_count') ?></th>
                                <th class="text-center"><?= lang('prospects.fields.week_visits') ?></th>
                            </tr>
                        </thead>
                        <tbody id="tbodyProjects"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add / Edit Prospect -->
<div class="modal fade" id="modalProspect" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content overflow-hidden">
            <div class="modal-header py-3">
                <h5 class="modal-title w-100 text-center font-weight-bold" id="modalProspectTitle"><?= lang('prospects.add') ?></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formProspect">
                <input type="hidden" name="id" id="prospectId" value="0">
                <input type="hidden" name="branch_id" id="prospectBranchId" value="0">
                <input type="hidden" name="market_segmentation_id" id="prospectSegmentId" value="0">
                <input type="hidden" name="sales_channel_id" id="prospectChannelId" value="0">
                <input type="hidden" name="latitude" id="prospectLat" value="">
                <input type="hidden" name="longitude" id="prospectLng" value="">

                <!-- Branch red header -->
                <div class="crm-modal-red-box">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <small class="text-uppercase font-weight-bold" style="opacity:.85;"><?= lang('prospects.onlyAdmin') ?></small>
                        <small><?= lang('prospects.required') ?></small>
                    </div>
                    <div class="font-weight-bold mb-2"><?= lang('prospects.fields.branch') ?></div>
                    <div id="modalBranchPills">
                        <?php foreach ($branches as $b) : ?>
                            <button type="button" class="crm-pill-dark js-select-branch" data-id="<?= esc($b['id']) ?>">
                                <?= esc($b['name']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <label class="font-weight-bold small"><?= lang('prospects.fields.business_name') ?></label>
                            <small class="text-muted"><?= lang('prospects.required') ?></small>
                        </div>
                        <input type="text" name="business_name" id="prospectBusinessName" class="form-control bg-light" required>
                    </div>

                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <label class="font-weight-bold small"><?= lang('prospects.fields.segment') ?></label>
                            <small class="text-muted"><?= lang('prospects.required') ?></small>
                        </div>
                        <div id="modalSegmentPills">
                            <?php foreach ($segments as $seg) : ?>
                                <button type="button" class="crm-pill-light js-select-segment" data-id="<?= esc($seg['id']) ?>">
                                    <?= esc($seg['description']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <label class="font-weight-bold small"><?= lang('prospects.fields.channel') ?></label>
                            <small class="text-muted"><?= lang('prospects.required') ?></small>
                        </div>
                        <div id="modalChannelPills">
                            <?php foreach ($channels as $ch) : ?>
                                <button type="button" class="crm-pill-light js-select-channel" data-id="<?= esc($ch['id']) ?>">
                                    <?= esc($ch['description']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="crm-section-box">
                        <h6 class="text-center font-weight-bold mb-3"><?= lang('prospects.contactSection') ?></h6>
                        <div class="form-group">
                            <div class="d-flex justify-content-between">
                                <label class="small font-weight-bold"><?= lang('prospects.fields.contact_name') ?></label>
                                <small class="text-muted"><?= lang('prospects.required') ?></small>
                            </div>
                            <input type="text" name="contact_name" id="prospectContactName" class="form-control bg-light" required>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.contact_email') ?></label>
                            <input type="email" name="contact_email" id="prospectContactEmail" class="form-control bg-light">
                        </div>
                        <div class="form-group mb-0">
                            <div class="d-flex justify-content-between">
                                <label class="small font-weight-bold"><?= lang('prospects.fields.contact_phone') ?></label>
                                <small class="text-muted"><?= lang('prospects.required') ?></small>
                            </div>
                            <input type="text" name="contact_phone" id="prospectContactPhone" class="form-control bg-light" required>
                        </div>
                    </div>

                    <div class="crm-section-box">
                        <h6 class="text-center font-weight-bold mb-3"><?= lang('prospects.purchasingSection') ?></h6>
                        <div class="form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.contact_name') ?></label>
                            <input type="text" name="purchasing_name" id="prospectPurchasingName" class="form-control bg-light">
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.contact_email') ?></label>
                            <input type="email" name="purchasing_email" id="prospectPurchasingEmail" class="form-control bg-light">
                        </div>
                        <div class="form-group mb-0">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.contact_phone') ?></label>
                            <input type="text" name="purchasing_phone" id="prospectPurchasingPhone" class="form-control bg-light">
                        </div>
                    </div>

                    <div id="btnShareProspectLocation" class="crm-loc-banner pending d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-map-marker-alt mr-2"></i><span id="prospectLocText"><?= lang('prospects.shareLocation') ?></span></span>
                        <small id="prospectCoordsLabel"></small>
                    </div>
                </div>

                <div class="modal-footer justify-content-start">
                    <button type="submit" class="btn btn-crm-red btn-sm px-4" id="btnSaveProspect"><?= lang('boilerplate.global.save') ?></button>
                    <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-dismiss="modal"><?= lang('boilerplate.global.close') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Modification Logs -->
<div class="modal fade" id="modalProspectLogs" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-history mr-1"></i><?= lang('prospects.logsTitle') ?>
                    <span class="badge badge-light border ml-2" id="logsRecordBadge"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:170px;"><?= lang('prospects.fields.date') ?></th>
                                <th style="width:190px;"><?= lang('prospects.fields.user') ?></th>
                                <th style="width:160px;"><?= lang('prospects.fields.action') ?></th>
                                <th><?= lang('prospects.fields.logDescription') ?></th>
                            </tr>
                        </thead>
                        <tbody id="prospectLogsBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><?= lang('boilerplate.global.close') ?></button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
(function () {
    const BASE = '<?= base_url('admin/prospects') ?>';
    const LANG = {
        add: '<?= esc(lang('prospects.add'), 'js') ?>',
        edit: '<?= esc(lang('prospects.edit'), 'js') ?>',
        withCoords: '<?= esc(lang('prospects.kpis.withCoords'), 'js') ?>',
        shareLocation: '<?= esc(lang('prospects.shareLocation'), 'js') ?>',
        locationShared: '<?= esc(lang('prospects.locationShared'), 'js') ?>',
        geoUnsupported: '<?= esc(lang('prospects.msg.msg_geo_unsupported'), 'js') ?>',
        geoError: '<?= esc(lang('prospects.msg.msg_geo_error'), 'js') ?>',
        emptyVal: '<?= esc(lang('prospects.msg.msg_empty_value'), 'js') ?>',
        noLogs: '<?= esc(lang('prospects.msg.msg_no_logs'), 'js') ?>',
        loadingLogs: '<?= esc(lang('prospects.msg.msg_loading_logs'), 'js') ?>',
        logsError: '<?= esc(lang('prospects.msg.msg_logs_error'), 'js') ?>',
        active: '<?= esc(lang('prospects.userCard.active'), 'js') ?>',
        inactive: '<?= esc(lang('prospects.userCard.inactive'), 'js') ?>',
        noEmail: '<?= esc(lang('prospects.userCard.noEmail'), 'js') ?>',
        memberSince: '<?= esc(lang('prospects.userCard.memberSince'), 'js') ?>',
        notFound: '<?= esc(lang('prospects.userCard.notFound'), 'js') ?>',
        deleted: '<?= esc(lang('prospects.msg.msg_delete'), 'js') ?>'
    };

    let selectedFilterBranch = 0;
    let searchTimer = null;

    function escHtml(v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
    }

    function fmtDate(d) {
        return d.toISOString().slice(0, 10);
    }

    function loadList() {
        const params = {
            branch_id: selectedFilterBranch,
            seller_id: $('#filterSeller').length ? $('#filterSeller').val() : 0,
            date_from: $('#filterDateFrom').val(),
            date_to: $('#filterDateTo').val(),
            search: $('#filterSearch').val()
        };

        $.post(BASE + '/list-data', params, function (res) {
            if (res.status !== 'success') return;
            const k = res.kpis;
            $('#kpiCreated').text(k.created_total);
            $('#kpiActive').text(k.active_total);
            $('#kpiActiveCoords').text(`${k.active_with_coords} / ${k.active_total} ${LANG.withCoords}`);
            $('#kpiClosed').text(k.closed_total);
            $('#kpiClosedCoords').text(`${k.closed_with_coords} / ${k.closed_total} ${LANG.withCoords}`);
            $('#kpiProjects').text(k.projects_total);
            $('#kpiProjectsCoords').text(`${k.projects_with_coords} / ${k.projects_total} ${LANG.withCoords}`);

            renderProspectRows('#tbodyProspects', res.prospects, false);
            renderProspectRows('#tbodyCustomers', res.customers, true);
            renderProjectRows('#tbodyProjects', res.projects);
        }, 'json');
    }

    function renderProspectRows(selector, rows, isCustomer) {
        if (!rows || rows.length === 0) {
            $(selector).html('<tr><td colspan="9" class="text-center text-muted py-4">—</td></tr>');
            return;
        }
        const html = rows.map(r => {
            const coordIcon = r.has_coords
                ? '<i class="fas fa-check text-danger"></i>'
                : '<i class="fas fa-times text-muted"></i>';
            const badgeCust = isCustomer && r.customer_id
                ? `<span class="badge badge-success ml-1">#${escHtml(r.customer_id)}</span>`
                : '';
            return `
                <tr>
                    <td class="text-center">${coordIcon}</td>
                    <td>
                        <a href="${BASE}/show/${r.id}" class="font-weight-bold text-dark">${escHtml(r.business_name)}</a>${badgeCust}
                    </td>
                    <td><span class="badge-branch">${escHtml(r.branch_name)}</span></td>
                    <td><span class="badge-seller">${escHtml(r.assigned_user)}</span></td>
                    <td><span class="badge-segment">${escHtml(r.segment_name)}</span></td>
                    <td class="text-center">${r.projects_count}</td>
                    <td class="text-center">${r.visits_count}</td>
                    <td class="text-center">${r.week_visits}</td>
                    <td class="text-right text-nowrap">
                        <div class="btn-group btn-group-xs">
                            <a href="${BASE}/show/${r.id}" class="btn btn-outline-primary btn-xs"><i class="fas fa-eye"></i></a>
                            <button type="button" class="btn btn-outline-info btn-xs btnViewLogs" data-id="${r.id}" data-toggle="modal" data-target="#modalProspectLogs"><i class="fas fa-history"></i></button>
                            <button type="button" class="btn btn-outline-warning btn-xs btnEditProspect" data-id="${r.id}" data-toggle="modal" data-target="#modalProspect"><i class="fas fa-edit"></i></button>
                            <button type="button" class="btn btn-outline-danger btn-xs btnDeleteProspect" data-id="${r.id}"><i class="fas fa-trash"></i></button>
                        </div>
                    </td>
                </tr>`;
        }).join('');
        $(selector).html(html);
    }

    function renderProjectRows(selector, rows) {
        if (!rows || rows.length === 0) {
            $(selector).html('<tr><td colspan="8" class="text-center text-muted py-4">—</td></tr>');
            return;
        }
        const html = rows.map(r => `
            <tr>
                <td class="text-center">${r.has_coords ? '<i class="fas fa-check text-danger"></i>' : '<i class="fas fa-times text-muted"></i>'}</td>
                <td><a href="${BASE}/show/${r.prospect_id}" class="font-weight-bold text-dark">${escHtml(r.title)}</a></td>
                <td>${escHtml(r.business_name)}</td>
                <td><span class="badge-branch">${escHtml(r.branch_name)}</span></td>
                <td class="text-right">${r.potential_m3 ?? '-'}</td>
                <td class="text-right">${r.potential_blocks ?? '-'}</td>
                <td class="text-center">${r.visits_count}</td>
                <td class="text-center">${r.week_visits}</td>
            </tr>`).join('');
        $(selector).html(html);
    }

    // Filter events
    $('.js-date-preset').on('click', function () {
        $('.js-date-preset').removeClass('active');
        $(this).addClass('active');
        const preset = $(this).data('preset');
        const now = new Date();
        let from = '', to = fmtDate(now);

        if (preset === 'today') {
            from = to;
        } else if (preset === 'week') {
            const d = new Date(now);
            const diff = d.getDay() === 0 ? 6 : d.getDay() - 1;
            d.setDate(d.getDate() - diff);
            from = fmtDate(d);
        } else if (preset === 'month') {
            from = fmtDate(new Date(now.getFullYear(), now.getMonth(), 1));
        } else if (preset === 'year') {
            from = fmtDate(new Date(now.getFullYear(), 0, 1));
        } else {
            from = ''; to = '';
        }
        $('#filterDateFrom').val(from);
        $('#filterDateTo').val(to);
        loadList();
    });

    $('.js-branch-filter').on('click', function () {
        const id = Number($(this).data('id'));
        if (selectedFilterBranch === id) {
            selectedFilterBranch = 0;
            $(this).removeClass('active');
        } else {
            selectedFilterBranch = id;
            $('.js-branch-filter').removeClass('active');
            $(this).addClass('active');
        }
        loadList();
    });

    $('#filterDateFrom, #filterDateTo, #filterSeller').on('change', loadList);
    $('#filterSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(loadList, 300);
    });

    $('#btnClearFilters').on('click', function () {
        selectedFilterBranch = 0;
        $('.js-branch-filter').removeClass('active');
        $('.js-date-preset').removeClass('active').filter('[data-preset="all"]').addClass('active');
        $('#filterDateFrom, #filterDateTo, #filterSearch').val('');
        if ($('#filterSeller').length) $('#filterSeller').val('0');
        loadList();
    });

    $('#btnExportCsv').on('click', function () {
        const qs = $.param({
            branch_id: selectedFilterBranch,
            seller_id: $('#filterSeller').length ? $('#filterSeller').val() : 0,
            date_from: $('#filterDateFrom').val(),
            date_to: $('#filterDateTo').val(),
            search: $('#filterSearch').val()
        });
        window.location.href = BASE + '/export?' + qs;
    });

    // Modal pill selectors
    $(document).on('click', '.js-select-branch', function () {
        $('.js-select-branch').removeClass('active');
        $(this).addClass('active');
        $('#prospectBranchId').val($(this).data('id'));
    });
    $(document).on('click', '.js-select-segment', function () {
        $('.js-select-segment').removeClass('active');
        $(this).addClass('active');
        $('#prospectSegmentId').val($(this).data('id'));
    });
    $(document).on('click', '.js-select-channel', function () {
        $('.js-select-channel').removeClass('active');
        $(this).addClass('active');
        $('#prospectChannelId').val($(this).data('id'));
    });

    function updateLocUI(lat, lng) {
        $('#prospectLat').val(lat || '');
        $('#prospectLng').val(lng || '');
        if (lat && lng) {
            $('#btnShareProspectLocation').removeClass('pending');
            $('#prospectLocText').text(LANG.locationShared);
            $('#prospectCoordsLabel').text(`${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`);
        } else {
            $('#btnShareProspectLocation').addClass('pending');
            $('#prospectLocText').text(LANG.shareLocation);
            $('#prospectCoordsLabel').text('');
        }
    }

    $('#btnShareProspectLocation').on('click', function () {
        if (!navigator.geolocation) {
            Toast.fire({ icon: 'error', title: LANG.geoUnsupported });
            return;
        }
        navigator.geolocation.getCurrentPosition(
            pos => updateLocUI(pos.coords.latitude, pos.coords.longitude),
            () => Toast.fire({ icon: 'error', title: LANG.geoError }),
            { enableHighAccuracy: true, timeout: 10000 }
        );
    });

    $('.btnAddProspect').on('click', function () {
        $('#modalProspectTitle').text(LANG.add);
        $('#formProspect')[0].reset();
        $('#prospectId').val('0');
        $('#prospectBranchId, #prospectSegmentId, #prospectChannelId').val('0');
        $('.js-select-branch, .js-select-segment, .js-select-channel').removeClass('active');
        if ($('.js-select-branch').length === 1) {
            $('.js-select-branch').first().trigger('click');
        }
        updateLocUI('', '');
    });

    $(document).on('click', '.btnEditProspect', function () {
        const id = $(this).data('id');
        $('#modalProspectTitle').text(LANG.edit);
        $.post(BASE + '/getProspect', { id: id }, function (p) {
            $('#prospectId').val(p.id);
            $('#prospectBusinessName').val(p.business_name);
            $('#prospectContactName').val(p.contact_name);
            $('#prospectContactEmail').val(p.contact_email || '');
            $('#prospectContactPhone').val(p.contact_phone);
            $('#prospectPurchasingName').val(p.purchasing_name || '');
            $('#prospectPurchasingEmail').val(p.purchasing_email || '');
            $('#prospectPurchasingPhone').val(p.purchasing_phone || '');

            $('.js-select-branch').removeClass('active').filter(`[data-id="${p.branch_id}"]`).addClass('active');
            $('.js-select-segment').removeClass('active').filter(`[data-id="${p.market_segmentation_id}"]`).addClass('active');
            $('.js-select-channel').removeClass('active').filter(`[data-id="${p.sales_channel_id}"]`).addClass('active');
            $('#prospectBranchId').val(p.branch_id);
            $('#prospectSegmentId').val(p.market_segmentation_id);
            $('#prospectChannelId').val(p.sales_channel_id);
            updateLocUI(p.latitude, p.longitude);
        }, 'json');
    });

    $('#formProspect').on('submit', function (e) {
        e.preventDefault();
        $('#btnSaveProspect').prop('disabled', true);
        $.post(BASE + '/save', $(this).serialize(), function (res) {
            if (res.status === 'success') {
                Toast.fire({ icon: 'success', title: res.message });
                $('#modalProspect').modal('hide');
                loadList();
            } else {
                Toast.fire({ icon: 'error', title: res.message });
            }
        }, 'json').always(() => $('#btnSaveProspect').prop('disabled', false));
    });

    $(document).on('click', '.btnDeleteProspect', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: '<?= esc(lang('boilerplate.global.sweet.title'), 'js') ?>',
            text: '<?= esc(lang('boilerplate.global.sweet.text'), 'js') ?>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '<?= esc(lang('boilerplate.global.sweet.confirm_delete'), 'js') ?>'
        }).then(r => {
            if (r.value) {
                $.ajax({ url: BASE + '/' + id, method: 'DELETE' }).done(() => {
                    Toast.fire({ icon: 'success', title: LANG.deleted });
                    loadList();
                });
            }
        });
    });

    // Audit log with User Hover Card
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
        const badge = u.active === true ? `<span class="badge badge-success mt-1">${escHtml(LANG.active)}</span>` : (u.active === false ? `<span class="badge badge-secondary mt-1">${escHtml(LANG.inactive)}</span>` : '');
        const meta = u.found
            ? `<div><i class="far fa-envelope mr-1"></i>${u.email ? escHtml(u.email) : `<em>${escHtml(LANG.noEmail)}</em>`}</div>`
              + (u.created_at ? `<div><i class="far fa-calendar-alt mr-1"></i>${escHtml(LANG.memberSince)}: ${escHtml(u.created_at)}</div>` : '')
            : `<em class="text-muted">${escHtml(LANG.notFound)}</em>`;
        return `<div class="user-card-body"><div class="user-card-header">${av}<div><div class="font-weight-bold">${escHtml(name)}</div><div class="small text-muted">@${escHtml(u.username || '-')}</div>${badge}</div></div><div class="user-card-meta">${meta}</div></div>`;
    }

    function renderLogDetail(item) {
        if (item.changes && item.changes.length) {
            return item.changes.map(c => `<div class="log-diff-item"><span class="log-field-label">${escHtml(c.label)}:</span><span class="log-val-old">${escHtml(c.old || LANG.emptyVal)}</span><i class="fas fa-arrow-right text-muted small"></i><span class="log-val-new">${escHtml(c.new || LANG.emptyVal)}</span></div>`).join('');
        }
        if (item.fields && item.fields.length) {
            return item.fields.map(f => `<div class="log-diff-item"><span class="log-field-label">${escHtml(f.label)}:</span><span class="log-val-neutral">${escHtml(f.value || LANG.emptyVal)}</span></div>`).join('');
        }
        return `<span class="text-muted font-italic">${escHtml(item.message || '')}</span>`;
    }

    function disposePopovers() {
        $('#prospectLogsBody [data-toggle="user-popover"]').popover('dispose');
        $('.user-hover-popover').remove();
    }

    $('#modalProspectLogs').on('hide.bs.modal', disposePopovers);

    $(document).on('click', '.btnViewLogs', function () {
        const id = $(this).data('id');
        disposePopovers();
        $('#prospectLogsBody').html(`<tr><td colspan="4" class="text-center py-4"><i class="fas fa-spinner fa-spin mr-1"></i>${escHtml(LANG.loadingLogs)}</td></tr>`);
        $.post(BASE + '/getLogs', { id: id }, function (res) {
            if (res.record) $('#logsRecordBadge').text('#' + res.record.id + ' · ' + res.record.business_name);
            if (!res.data || !res.data.length) {
                $('#prospectLogsBody').html(`<tr><td colspan="4" class="text-center text-muted py-4">${escHtml(LANG.noLogs)}</td></tr>`);
                return;
            }
            const rows = res.data.map(item => {
                const u = item.user_info || { username: item.user, full_name: item.user, found: false };
                const ini = initials(u.full_name || u.username);
                const mini = u.avatar_url
                    ? `<img src="${escHtml(u.avatar_url)}" class="user-mini-avatar" onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';"><span class="user-mini-initials" style="display:none;">${escHtml(ini)}</span>`
                    : `<span class="user-mini-initials">${escHtml(ini)}</span>`;
                return `
                    <tr>
                        <td class="align-middle text-nowrap"><i class="far fa-clock text-muted mr-1"></i>${escHtml(item.created_at)}</td>
                        <td class="align-middle text-nowrap">
                            <span class="user-log-trigger" data-toggle="user-popover" data-content="${escHtml(buildUserCard(u))}">${mini}<span class="user-log-name">${escHtml(item.user)}</span></span>
                        </td>
                        <td class="align-middle text-nowrap"><span class="badge ${escHtml(item.badge_class)} px-2 py-1"><i class="${escHtml(item.icon_class)} mr-1"></i>${escHtml(item.action_label)}</span></td>
                        <td class="align-middle">${renderLogDetail(item)}</td>
                    </tr>`;
            }).join('');
            $('#prospectLogsBody').html(rows);
            $('#prospectLogsBody [data-toggle="user-popover"]').popover({
                html: true, sanitize: false, trigger: 'hover', placement: 'right', boundary: 'window', container: 'body',
                template: '<div class="popover user-hover-popover shadow"><div class="arrow"></div><div class="popover-body p-0"></div></div>'
            });
        }, 'json').fail(() => $('#prospectLogsBody').html(`<tr><td colspan="4" class="text-center text-danger py-4">${escHtml(LANG.logsError)}</td></tr>`));
    });

    loadList();
})();
</script>
<?= $this->endSection() ?>