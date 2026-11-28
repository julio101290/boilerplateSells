<?= $this->extend('julio101290\boilerplate\Views\layout\index') ?>

<?= $this->section('content') ?>

<style>
    .cr-hero {
        background: linear-gradient(135deg, #4b060d 0%, #630812 100%);
        color: #fff;
        border-radius: 10px;
        padding: 18px 22px;
        margin-bottom: 18px;
    }
    .cr-pill-dark {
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
    .cr-pill-dark:hover, .cr-pill-dark.active {
        background: #fff;
        color: #630812;
        font-weight: 600;
        border-color: #fff;
    }
    .cr-dark-input {
        background: rgba(255, 255, 255, 0.14) !important;
        border: 1px solid rgba(255, 255, 255, 0.28) !important;
        color: #fff !important;
        border-radius: 6px;
    }
    .cr-dark-input option { color: #212529; background: #fff; }
    .btn-crm-red { background: #a60d1e; border-color: #a60d1e; color: #fff; }
    .btn-crm-red:hover { background: #890a18; border-color: #890a18; color: #fff; }
    .cr-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 18px 20px;
        margin-bottom: 18px;
    }
    .cr-icon-badge {
        width: 24px;
        height: 24px;
        border-radius: 5px;
        background: #1b6e24;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
    }
    .cr-row { cursor: pointer; }
    .cr-row:hover { background-color: #fafbfc; }
    .cr-pill {
        border-radius: 12px;
        padding: 3px 10px;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-block;
    }
    .cr-user-pill {
        background: #e3f2fd;
        color: #0d47a1;
        border-radius: 12px;
        padding: 3px 10px;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-block;
        cursor: pointer;
    }
    .cr-page-btn {
        border: none;
        background: transparent;
        color: #495057;
        width: 30px;
        height: 30px;
        border-radius: 6px;
        font-size: 0.85rem;
        margin: 0 2px;
        cursor: pointer;
    }
    .cr-page-btn.active { background: #fdecee; color: #a60d1e; font-weight: 700; }
    .cr-page-btn:disabled { opacity: 0.4; cursor: default; }
    .cr-dropzone {
        border: 1.5px dashed #ced4da;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        background: #fafafa;
    }
    .cr-dropzone:hover { border-color: #a60d1e; background: #fff5f6; }
    .cr-thumb { width: 64px; height: 64px; object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6; margin: 4px; }

    /* Audit log & user hover card */
    .log-diff-item { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; padding: 4px 0; border-bottom: 1px dashed #e9ecef; }
    .log-diff-item:last-child { border-bottom: none; }
    .log-field-label { font-weight: 600; color: #495057; min-width: 120px; }
    .log-val-old { background: #fdecea; color: #b71c1c; padding: 2px 8px; border-radius: 4px; text-decoration: line-through; font-size: .88rem; }
    .log-val-new { background: #e8f5e9; color: #1b5e20; padding: 2px 8px; border-radius: 4px; font-weight: 600; font-size: .88rem; }
    .log-val-neutral { background: #f1f3f5; color: #212529; padding: 2px 8px; border-radius: 4px; font-size: .88rem; }
    .user-log-trigger { display: inline-flex; align-items: center; gap: 8px; cursor: pointer; padding: 3px 6px; border-radius: 20px; }
    .user-log-trigger:hover { background: #eef2f7; }
    .user-log-name { font-weight: 600; color: #0056b3; border-bottom: 1px dotted #0056b3; }
    .user-mini-avatar, .user-mini-initials { width: 26px; height: 26px; border-radius: 50%; flex-shrink: 0; }
    .user-mini-avatar { object-fit: cover; border: 1px solid #dee2e6; }
    .user-mini-initials { background: #a60d1e; color: #fff; font-size: .72rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; }
    .user-hover-popover { z-index: 1080 !important; min-width: 260px; max-width: 310px; border-radius: 8px; overflow: hidden; }
    .user-card-body { padding: 12px 14px; background: #fff; }
    .user-card-header { display: flex; align-items: center; gap: 12px; padding-bottom: 10px; border-bottom: 1px solid #f0f0f0; }
    .user-card-avatar, .user-card-initials { width: 50px; height: 50px; border-radius: 50%; flex-shrink: 0; }
    .user-card-avatar { object-fit: cover; border: 2px solid #e9ecef; }
    .user-card-initials { background: #a60d1e; color: #fff; font-size: 1rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }
    .user-card-meta { padding-top: 8px; font-size: .82rem; color: #495057; }
</style>

<!-- Filter Hero Bar -->
<div class="cr-hero">
    <div class="mb-3">
        <button type="button" class="cr-pill-dark js-cr-preset" data-preset="today"><?= lang('competitorRecords.filters.today') ?></button>
        <button type="button" class="cr-pill-dark js-cr-preset" data-preset="week"><?= lang('competitorRecords.filters.thisWeek') ?></button>
        <button type="button" class="cr-pill-dark js-cr-preset" data-preset="month"><?= lang('competitorRecords.filters.thisMonth') ?></button>
        <button type="button" class="cr-pill-dark js-cr-preset" data-preset="year"><?= lang('competitorRecords.filters.thisYear') ?></button>
        <button type="button" class="cr-pill-dark active js-cr-preset" data-preset="all"><?= lang('competitorRecords.filters.custom') ?></button>
    </div>

    <div class="row">
        <div class="col-md-3 mb-2">
            <label class="small mb-1"><?= lang('competitorRecords.filters.startDate') ?></label>
            <input type="date" id="crDateFrom" class="form-control form-control-sm cr-dark-input">
        </div>
        <div class="col-md-3 mb-2">
            <label class="small mb-1"><?= lang('competitorRecords.filters.endDate') ?></label>
            <input type="date" id="crDateTo" class="form-control form-control-sm cr-dark-input">
        </div>
        <?php if ($canViewAll) : ?>
            <div class="col-md-4 mb-2">
                <label class="small mb-1"><?= lang('competitorRecords.filters.seller') ?></label>
                <select id="crSeller" class="form-control form-control-sm cr-dark-input">
                    <option value="0"><?= lang('competitorRecords.filters.allSellers') ?></option>
                    <?php foreach ($sellers as $s) : ?>
                        <option value="<?= esc($s['id']) ?>">
                            <?= esc($s['full_name'] . ' (@' . $s['username'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div class="col-md-2 d-flex align-items-end mb-2">
            <button type="button" id="crBtnClear" class="btn btn-crm-red btn-sm btn-block">
                <i class="fas fa-broom mr-1"></i><?= lang('competitorRecords.clearFilters') ?>
            </button>
        </div>
    </div>

    <div class="mt-2">
        <div class="small mb-1"><?= lang('competitorRecords.filters.branch') ?></div>
        <div>
            <?php foreach ($branches as $b) : ?>
                <button type="button" class="cr-pill-dark js-cr-branch" data-id="<?= esc($b['id']) ?>">
                    <?= esc($b['name']) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="cr-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h5 class="mb-2 mb-md-0 font-weight-bold">
            <?= lang('competitorRecords.title') ?> (<span id="crTotalCount">0</span>)
        </h5>
        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
            <div class="input-group input-group-sm" style="width: 230px;">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0"><i class="fas fa-search text-muted"></i></span>
                </div>
                <input type="text" id="crSearch" class="form-control bg-light border-left-0" placeholder="<?= lang('competitorRecords.filters.search') ?>">
            </div>

            <div class="dropdown">
                <button class="btn btn-light btn-sm border dropdown-toggle" type="button" data-toggle="dropdown">
                    <i class="fas fa-filter mr-1 text-muted"></i><?= lang('competitorRecords.filters.filterBtn') ?>
                </button>
                <div class="dropdown-menu dropdown-menu-right p-3 shadow" style="min-width: 250px;" onclick="event.stopPropagation();">
                    <div class="form-group mb-2">
                        <label class="small font-weight-bold mb-1"><?= lang('competitorRecords.fields.provider') ?></label>
                        <select id="crFilterCompany" class="form-control form-control-sm">
                            <option value="0"><?= lang('competitorRecords.filters.all') ?></option>
                            <?php foreach ($competitorCompanies as $cc) : ?>
                                <option value="<?= esc($cc['id']) ?>"><?= esc($cc['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold mb-1"><?= lang('competitorRecords.fields.product') ?></label>
                        <select id="crFilterProduct" class="form-control form-control-sm">
                            <option value="0"><?= lang('competitorRecords.filters.all') ?></option>
                            <?php foreach ($competitorProducts as $cp) : ?>
                                <option value="<?= esc($cp['id']) ?>"><?= esc($cp['description']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-crm-red btn-sm" id="btnOpenAddCompRecord">
                <i class="fas fa-plus mr-1"></i><?= lang('competitorRecords.add') ?>
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-sm mb-0 align-middle">
            <thead class="text-muted small text-uppercase">
                <tr>
                    <th style="width:36px;"></th>
                    <th><?= lang('competitorRecords.fields.date') ?></th>
                    <th><?= lang('competitorRecords.fields.prospectClient') ?></th>
                    <th><?= lang('competitorRecords.fields.provider') ?></th>
                    <th><?= lang('competitorRecords.fields.product') ?></th>
                    <th class="text-center"><?= lang('competitorRecords.fields.itemsCount') ?></th>
                    <th><?= lang('competitorRecords.fields.user') ?></th>
                    <th class="text-right"><?= lang('competitorRecords.fields.actions') ?></th>
                </tr>
            </thead>
            <tbody id="crTableBody">
                <tr><td colspan="8" class="text-center text-muted py-4">—</td></tr>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center align-items-center mt-3" id="crPagination"></div>
</div>

<!-- Modal: Add / Edit Competitor Product Record + Invoice Image -->
<div class="modal fade" id="modalAddCompetitorRecord" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold" id="crModalTitle"><?= lang('competitorRecords.addTitle') ?></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formAddCompetitorRecord" enctype="multipart/form-data">
                <input type="hidden" name="id" id="crModalId" value="0">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold"><?= lang('competitorRecords.fields.prospectClient') ?> *</label>
                            <select name="prospect_id" id="crModalProspect" class="form-control bg-light" required>
                                <option value="">-- <?= lang('competitorRecords.selectOption') ?> --</option>
                                <?php foreach ($prospects as $p) : ?>
                                    <option value="<?= esc($p['id']) ?>" data-branch="<?= esc($p['branch_id']) ?>">
                                        <?= esc($p['business_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold"><?= lang('competitorRecords.fields.date') ?> *</label>
                            <input type="datetime-local" name="record_date" id="crModalDate" class="form-control bg-light" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold"><?= lang('competitorRecords.fields.provider') ?> *</label>
                            <select name="competitor_company_id" id="crModalCompany" class="form-control bg-light" required>
                                <option value="">-- <?= lang('competitorRecords.selectOption') ?> --</option>
                                <?php foreach ($competitorCompanies as $cc) : ?>
                                    <option value="<?= esc($cc['id']) ?>" data-branch="<?= esc($cc['branch_id']) ?>">
                                        <?= esc($cc['title']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold"><?= lang('competitorRecords.fields.product') ?> *</label>
                            <select name="competitor_product_id" id="crModalProduct" class="form-control bg-light" required>
                                <option value="">-- <?= lang('competitorRecords.selectOption') ?> --</option>
                                <?php foreach ($competitorProducts as $cp) : ?>
                                    <option value="<?= esc($cp['id']) ?>">
                                        <?= esc($cp['code'] . ' - ' . $cp['description']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('competitorRecords.fields.price') ?> *</label>
                            <input type="number" step="0.01" min="0" name="price" id="crModalPrice" class="form-control bg-light" placeholder="3044" required>
                        </div>
                        <div class="col-md-5 form-group">
                            <label class="small font-weight-bold"><?= lang('competitorRecords.fields.priceDetail') ?></label>
                            <input type="text" name="price_detail" id="crModalPriceDetail" maxlength="120" class="form-control bg-light" placeholder="<?= lang('competitorRecords.fields.priceDetailPlaceholder') ?>">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold"><?= lang('competitorRecords.fields.itemsCount') ?> *</label>
                            <input type="number" min="0" name="items_count" id="crModalItemsCount" class="form-control bg-light" value="1" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="small font-weight-bold"><?= lang('competitorRecords.fields.ourOffer') ?></label>
                        <input type="text" name="our_offer" id="crModalOurOffer" maxlength="255" class="form-control bg-light" placeholder="<?= lang('competitorRecords.fields.ourOfferPlaceholder') ?>">
                    </div>

                    <div class="form-group mb-0">
                        <label class="small font-weight-bold"><?= lang('competitorRecords.fields.invoiceImages') ?></label>
                        <div class="cr-dropzone" onclick="$('#crInvoiceInput').click();">
                            <i class="fas fa-file-invoice fa-2x text-danger mb-2"></i>
                            <div class="small text-muted"><?= lang('competitorRecords.uploadInvoiceHint') ?></div>
                        </div>
                        <input type="file" name="images[]" id="crInvoiceInput" class="d-none" accept="image/*,.pdf" multiple>
                        <div id="crInvoicePreview" class="mt-2 d-flex flex-wrap"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal"><?= lang('boilerplate.global.close') ?></button>
                    <button type="submit" class="btn btn-crm-red btn-sm px-4" id="btnSaveCompRecord"><?= lang('boilerplate.global.save') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Bitácora / Modification Logs -->
<div class="modal fade" id="modalCompetitorRecordLogs" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-history mr-1"></i><?= lang('competitorRecords.logsTitle') ?>
                    <span class="badge badge-light border ml-2" id="crLogsBadge"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:170px;"><?= lang('competitorRecords.fields.date') ?></th>
                                <th style="width:190px;"><?= lang('competitorRecords.fields.user') ?></th>
                                <th style="width:160px;"><?= lang('competitorRecords.fields.action') ?></th>
                                <th><?= lang('competitorRecords.fields.logDescription') ?></th>
                            </tr>
                        </thead>
                        <tbody id="crLogsBody"></tbody>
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
    const BASE = '<?= base_url('admin/competitor-records') ?>';
    const L = {
        addTitle: '<?= esc(lang('competitorRecords.addTitle'), 'js') ?>',
        editTitle: '<?= esc(lang('competitorRecords.editTitle'), 'js') ?>',
        viewLogs: '<?= esc(lang('competitorRecords.viewLogs'), 'js') ?>',
        noRecords: '<?= esc(lang('competitorRecords.msg.no_records'), 'js') ?>',
        saveError: '<?= esc(lang('competitorRecords.msg.save_error'), 'js') ?>',
        deleted: '<?= esc(lang('competitorRecords.msg.deleted'), 'js') ?>',
        emptyVal: '<?= esc(lang('competitorRecords.msg.empty_value'), 'js') ?>',
        noLogs: '<?= esc(lang('competitorRecords.msg.no_logs'), 'js') ?>',
        loadingLogs: '<?= esc(lang('competitorRecords.msg.loading_logs'), 'js') ?>',
        logsError: '<?= esc(lang('competitorRecords.msg.logs_error'), 'js') ?>',
        active: '<?= esc(lang('competitorRecords.userCard.active'), 'js') ?>',
        inactive: '<?= esc(lang('competitorRecords.userCard.inactive'), 'js') ?>',
        noEmail: '<?= esc(lang('competitorRecords.userCard.noEmail'), 'js') ?>',
        memberSince: '<?= esc(lang('competitorRecords.userCard.memberSince'), 'js') ?>',
        notFound: '<?= esc(lang('competitorRecords.userCard.notFound'), 'js') ?>'
    };

    const BADGE_PALETTE = [
        { bg: '#e8f5e9', fg: '#2e7d32' },
        { bg: '#e3f2fd', fg: '#1565c0' },
        { bg: '#fdecee', fg: '#a60d1e' },
        { bg: '#e0f2f1', fg: '#00695c' },
        { bg: '#fff8e1', fg: '#8d6e00' },
        { bg: '#f3e5f5', fg: '#6a1b9a' }
    ];

    let selectedBranch = 0;
    let currentPage = 1;
    let searchTimer = null;

    function escHtml(v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
    }

    function fmtDate(d) { return d.toISOString().slice(0, 10); }

    function pillStyle(text) {
        let hash = 0;
        const s = String(text || '');
        for (let i = 0; i < s.length; i++) hash = ((hash << 5) - hash) + s.charCodeAt(i);
        const c = BADGE_PALETTE[Math.abs(hash) % BADGE_PALETTE.length];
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

    function renderLogDetail(item) {
        if (item.changes && item.changes.length) {
            return item.changes.map(c => `<div class="log-diff-item"><span class="log-field-label">${escHtml(c.label)}:</span><span class="log-val-old">${escHtml(c.old || L.emptyVal)}</span><i class="fas fa-arrow-right text-muted small"></i><span class="log-val-new">${escHtml(c.new || L.emptyVal)}</span></div>`).join('');
        }
        if (item.fields && item.fields.length) {
            return item.fields.map(f => `<div class="log-diff-item"><span class="log-field-label">${escHtml(f.label)}:</span><span class="log-val-neutral">${escHtml(f.value || L.emptyVal)}</span></div>`).join('');
        }
        return `<span class="text-muted font-italic">${escHtml(item.message || '')}</span>`;
    }

    function disposePopovers(scope) {
        $(scope + ' [data-toggle="user-popover"]').popover('dispose');
        $('.user-hover-popover').remove();
    }

    function renderPagination(page, totalPages) {
        if (totalPages <= 1) {
            $('#crPagination').empty();
            return;
        }
        let html = `<button class="cr-page-btn border js-cr-page" data-page="${page - 1}" ${page <= 1 ? 'disabled' : ''}><i class="fas fa-chevron-left"></i></button>`;
        for (let p = 1; p <= totalPages; p++) {
            html += `<button class="cr-page-btn ${p === page ? 'active' : ''} js-cr-page" data-page="${p}">${p}</button>`;
        }
        html += `<button class="cr-page-btn border js-cr-page" data-page="${page + 1}" ${page >= totalPages ? 'disabled' : ''}><i class="fas fa-chevron-right"></i></button>`;
        $('#crPagination').html(html);
    }

    function loadRecords(page = 1) {
        currentPage = page;
        disposePopovers('#crTableBody');

        const params = {
            branch_id: selectedBranch,
            seller_id: $('#crSeller').length ? $('#crSeller').val() : 0,
            date_from: $('#crDateFrom').val(),
            date_to: $('#crDateTo').val(),
            search: $('#crSearch').val(),
            competitor_company_id: $('#crFilterCompany').val(),
            competitor_product_id: $('#crFilterProduct').val(),
            page: currentPage,
            per_page: 20
        };

        $.post(BASE + '/list-data', params, function (res) {
            if (res.status !== 'success') return;
            $('#crTotalCount').text(res.total);

            if (!res.rows || !res.rows.length) {
                $('#crTableBody').html(`<tr><td colspan="8" class="text-center text-muted py-4">${escHtml(L.noRecords)}</td></tr>`);
            } else {
                const html = res.rows.map(r => {
                    const uCard = buildUserCard(r.user_info || { full_name: r.user_name, username: r.user_name, found: false });
                    const invIcon = r.images_count > 0 ? '<i class="fas fa-file-invoice"></i>' : '<i class="fas fa-tag"></i>';
                    return `
                        <tr class="cr-row" data-url="${BASE}/show/${r.id}">
                            <td class="align-middle"><span class="cr-icon-badge">${invIcon}</span></td>
                            <td class="align-middle font-weight-bold text-nowrap">${escHtml(r.formatted_date)}</td>
                            <td class="align-middle text-uppercase">${escHtml(r.business_name)}</td>
                            <td class="align-middle text-nowrap"><span class="cr-pill" style="${pillStyle(r.provider_name)}">${escHtml(r.provider_name)}</span></td>
                            <td class="align-middle text-nowrap"><span class="cr-pill" style="${pillStyle(r.product_name)}">${escHtml(r.product_name)}</span></td>
                            <td class="align-middle text-center">${r.items_count}</td>
                            <td class="align-middle text-nowrap">
                                <span class="cr-user-pill" data-toggle="user-popover" data-content="${escHtml(uCard)}">
                                    ${escHtml(r.user_name)}
                                </span>
                            </td>
                            <td class="align-middle text-right text-nowrap cr-actions-cell">
                                <div class="btn-group btn-group-xs">
                                    <button type="button" class="btn btn-outline-info btn-xs btnViewLogs" data-id="${r.id}" title="${escHtml(L.viewLogs)}">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-warning btn-xs btnEditRecord" data-id="${r.id}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger btn-xs btnDeleteRecord" data-id="${r.id}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>`;
                }).join('');
                $('#crTableBody').html(html);

                $('#crTableBody [data-toggle="user-popover"]').popover({
                    html: true, sanitize: false, trigger: 'hover', placement: 'left', boundary: 'window', container: 'body',
                    template: '<div class="popover user-hover-popover shadow"><div class="arrow"></div><div class="popover-body p-0"></div></div>'
                });
            }

            renderPagination(res.page, res.totalPages);
        }, 'json');
    }

    // Row click -> detail view (ignoring action buttons and user popover)
    $(document).on('click', '.cr-row', function (e) {
        if ($(e.target).closest('button, a, .cr-actions-cell, .cr-user-pill').length) {
            return;
        }
        window.location.href = $(this).data('url');
    });

    $(document).on('click', '.js-cr-page', function () {
        const p = Number($(this).data('page'));
        if (p > 0) loadRecords(p);
    });

    // Date presets
    $('.js-cr-preset').on('click', function () {
        $('.js-cr-preset').removeClass('active');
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

        $('#crDateFrom').val(from);
        $('#crDateTo').val(to);
        loadRecords(1);
    });

    $('.js-cr-branch').on('click', function () {
        const id = Number($(this).data('id'));
        if (selectedBranch === id) {
            selectedBranch = 0;
            $(this).removeClass('active');
        } else {
            selectedBranch = id;
            $('.js-cr-branch').removeClass('active');
            $(this).addClass('active');
        }
        loadRecords(1);
    });

    $('#crDateFrom, #crDateTo, #crSeller, #crFilterCompany, #crFilterProduct').on('change', () => loadRecords(1));
    $('#crSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadRecords(1), 300);
    });

    $('#crBtnClear').on('click', function () {
        selectedBranch = 0;
        $('.js-cr-branch').removeClass('active');
        $('.js-cr-preset').removeClass('active').filter('[data-preset="all"]').addClass('active');
        $('#crDateFrom, #crDateTo, #crSearch').val('');
        $('#crFilterCompany, #crFilterProduct').val('0');
        if ($('#crSeller').length) $('#crSeller').val('0');
        loadRecords(1);
    });

    function filterCompanyOptionsByBranch(branchId) {
        $('#crModalCompany option').each(function () {
            const optBranch = $(this).data('branch');
            if (!optBranch || !branchId || Number(optBranch) === Number(branchId)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }

    $('#crModalProspect').on('change', function () {
        const branchId = $(this).find(':selected').data('branch');
        filterCompanyOptionsByBranch(branchId);
        $('#crModalCompany').val('');
    });

    // Open Add Modal
    $('#btnOpenAddCompRecord').on('click', function () {
        $('#crModalTitle').text(L.addTitle);
        $('#formAddCompetitorRecord')[0].reset();
        $('#crModalId').val('0');
        $('#crInvoicePreview').empty();
        filterCompanyOptionsByBranch(null);
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        $('#crModalDate').val(now.toISOString().slice(0, 16));
        $('#modalAddCompetitorRecord').modal('show');
    });

    // Open Edit Modal
    $(document).on('click', '.btnEditRecord', function () {
        const id = $(this).data('id');
        $('#crModalTitle').text(L.editTitle);
        $('#formAddCompetitorRecord')[0].reset();
        $('#crInvoicePreview').empty();
        $('#modalAddCompetitorRecord').modal('show');

        $.post(BASE + '/getRecord', { id: id }, function (rec) {
            $('#crModalId').val(rec.id || 0);
            $('#crModalProspect').val(rec.prospect_id || '');
            filterCompanyOptionsByBranch(rec.branch_id);
            $('#crModalCompany').val(rec.competitor_company_id || '');
            $('#crModalProduct').val(rec.competitor_product_id || '');
            $('#crModalPrice').val(rec.price || 0);
            $('#crModalPriceDetail').val(rec.price_detail || '');
            $('#crModalItemsCount').val(rec.items_count ?? 0);
            $('#crModalOurOffer').val(rec.our_offer || '');

            if (rec.record_date) {
                $('#crModalDate').val(String(rec.record_date).replace(' ', 'T').slice(0, 16));
            }
        }, 'json');
    });

    // Delete record
    $(document).on('click', '.btnDeleteRecord', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: '<?= esc(lang('boilerplate.global.sweet.title'), 'js') ?>',
            text: '<?= esc(lang('boilerplate.global.sweet.text'), 'js') ?>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '<?= esc(lang('boilerplate.global.sweet.confirm_delete'), 'js') ?>'
        }).then(r => {
            if (r.value) {
                $.ajax({ url: BASE + '/' + id, method: 'DELETE' }).done(() => {
                    Toast.fire({ icon: 'success', title: L.deleted });
                    loadRecords(currentPage);
                });
            }
        });
    });

    // View Bitácora / Logs
    $('#modalCompetitorRecordLogs').on('hide.bs.modal', () => disposePopovers('#crLogsBody'));

    $(document).on('click', '.btnViewLogs', function () {
        const id = $(this).data('id');
        disposePopovers('#crLogsBody');
        $('#crLogsBadge').text('#' + id);
        $('#crLogsBody').html(`<tr><td colspan="4" class="text-center py-4"><i class="fas fa-spinner fa-spin mr-1"></i>${escHtml(L.loadingLogs)}</td></tr>`);
        $('#modalCompetitorRecordLogs').modal('show');

        $.post(BASE + '/getLogs', { id: id }, function (res) {
            if (res.record) {
                $('#crLogsBadge').text(`#${res.record.id} · ${res.record.product_name} (${res.record.provider_name})`);
            }
            if (!res.data || !res.data.length) {
                $('#crLogsBody').html(`<tr><td colspan="4" class="text-center text-muted py-4">${escHtml(L.noLogs)}</td></tr>`);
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

            $('#crLogsBody').html(rows);
            $('#crLogsBody [data-toggle="user-popover"]').popover({
                html: true, sanitize: false, trigger: 'hover', placement: 'right', boundary: 'window', container: 'body',
                template: '<div class="popover user-hover-popover shadow"><div class="arrow"></div><div class="popover-body p-0"></div></div>'
            });
        }, 'json').fail(() => {
            $('#crLogsBody').html(`<tr><td colspan="4" class="text-center text-danger py-4">${escHtml(L.logsError)}</td></tr>`);
        });
    });

    // Local preview of invoice images before upload
    $('#crInvoiceInput').on('change', function () {
        $('#crInvoicePreview').empty();
        Array.from(this.files || []).forEach(file => {
            if (file.type === 'application/pdf') {
                $('#crInvoicePreview').append(`<span class="badge badge-danger p-2 m-1"><i class="far fa-file-pdf mr-1"></i>${escHtml(file.name)}</span>`);
                return;
            }
            const reader = new FileReader();
            reader.onload = e => $('#crInvoicePreview').append(`<img src="${e.target.result}" class="cr-thumb">`);
            reader.readAsDataURL(file);
        });
    });

    // Submit Create / Update
    $('#formAddCompetitorRecord').on('submit', function (e) {
        e.preventDefault();
        $('#btnSaveCompRecord').prop('disabled', true);
        $.ajax({
            url: BASE + '/save',
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(res => {
            if (res.status === 'success') {
                Toast.fire({ icon: 'success', title: res.message });
                $('#modalAddCompetitorRecord').modal('hide');
                loadRecords(currentPage);
            } else {
                Toast.fire({ icon: 'error', title: res.message });
            }
        }).fail(() => {
            Toast.fire({ icon: 'error', title: L.saveError });
        }).always(() => {
            $('#btnSaveCompRecord').prop('disabled', false);
        });
    });

    loadRecords(1);
})();
</script>
<?= $this->endSection() ?>