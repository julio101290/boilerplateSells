<?= $this->extend('julio101290\boilerplate\Views\layout\index') ?>

<?= $this->section('content') ?>

<style>
    .cc-banner {
        background: linear-gradient(135deg, #4b060d 0%, #6d141d 60%, #4b060d 100%);
        color: #fff;
        border-radius: 10px;
        padding: 26px 24px;
        text-align: center;
        margin-bottom: 18px;
    }
    .cc-banner h3 {
        margin: 0;
        font-weight: 700;
        letter-spacing: 0.3px;
    }
    .cc-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 22px 26px;
        margin-bottom: 20px;
    }
    .btn-crm-red { background: #a60d1e; border-color: #a60d1e; color: #fff; }
    .btn-crm-red:hover { background: #890a18; border-color: #890a18; color: #fff; }
    .cc-branch-block {
        margin-bottom: 28px;
    }
    .cc-branch-block:last-child {
        margin-bottom: 0;
    }
    .cc-branch-title {
        font-weight: 700;
        font-size: 1.05rem;
        color: #212529;
        margin-bottom: 10px;
    }
    .cc-table thead th {
        border-top: none;
        border-bottom: 1px solid #e9ecef;
        color: #6c757d;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        padding: 8px 6px;
    }
    .cc-table tbody td {
        border-top: 1px solid #f1f3f5;
        padding: 10px 6px;
        vertical-align: middle;
        font-size: 0.88rem;
    }
    .cc-table tbody tr:hover {
        background-color: #fafbfc;
    }
    .cc-page-btn {
        border: none;
        background: transparent;
        color: #495057;
        width: 30px;
        height: 30px;
        border-radius: 6px;
        font-size: 0.84rem;
        margin: 0 2px;
        cursor: pointer;
    }
    .cc-page-btn.active {
        background: #fdecee;
        color: #a60d1e;
        font-weight: 700;
    }
    .cc-page-btn:disabled {
        opacity: 0.35;
        cursor: default;
    }
    .cc-branch-pill {
        border: 1px solid #d4d8dd;
        color: #343a40;
        background: #fff;
        border-radius: 20px;
        padding: 5px 16px;
        font-size: 0.86rem;
        margin: 0 6px 8px 0;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cc-branch-pill:hover {
        border-color: #a60d1e;
        color: #a60d1e;
    }
    .cc-branch-pill.active {
        border: 1.5px solid #a60d1e;
        background: #fdecee;
        color: #a60d1e;
        font-weight: 600;
    }
    .cc-title-input {
        background: #f1f3f5;
        border: 1.5px solid #dee2e6;
        border-radius: 8px;
        padding: 10px 14px;
    }
    .cc-title-input:focus {
        background: #fff;
        border-color: #a60d1e;
        box-shadow: 0 0 0 0.15rem rgba(166, 13, 30, 0.15);
    }

    /* Audit log & user hover card */
    .log-diff-item { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; padding: 4px 0; border-bottom: 1px dashed #e9ecef; }
    .log-diff-item:last-child { border-bottom: none; }
    .log-field-label { font-weight: 600; color: #495057; min-width: 90px; }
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

<!-- Banner Header -->
<div class="cc-banner">
    <h3><?= lang('competitorCompanies.title') ?></h3>
</div>

<!-- Main Card -->
<div class="cc-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h5 class="mb-2 mb-md-0 font-weight-bold"><?= lang('competitorCompanies.listHeading') ?></h5>
        <div class="d-flex align-items-center" style="gap: 10px;">
            <div class="input-group input-group-sm" style="width: 240px;">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0"><i class="fas fa-search text-muted"></i></span>
                </div>
                <input type="text" id="ccSearch" class="form-control bg-light border-left-0" placeholder="<?= lang('competitorCompanies.search') ?>">
            </div>
            <button type="button" class="btn btn-crm-red btn-sm px-3 btnAddCompetitorCompany" data-toggle="modal" data-target="#modalCompetitorCompany">
                <i class="fas fa-plus mr-1"></i><?= lang('competitorCompanies.addShort') ?>
            </button>
        </div>
    </div>

    <!-- Grouped Branch Sections -->
    <div id="ccGroupsContainer">
        <div class="text-center text-muted py-5">
            <i class="fas fa-spinner fa-spin mr-1"></i><?= lang('competitorCompanies.msg.msg_loading') ?>
        </div>
    </div>
</div>

<!-- Modal: Add / Edit Competitor Company -->
<div class="modal fade" id="modalCompetitorCompany" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-0 pb-2">
                <h5 class="modal-title w-100 text-center font-weight-bold" id="modalCompetitorCompanyTitle">
                    <?= lang('competitorCompanies.add') ?>
                </h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formCompetitorCompany">
                <input type="hidden" name="id" id="ccId" value="0">
                <input type="hidden" name="branch_id" id="ccBranchId" value="0">

                <div class="modal-body pt-2">
                    <div class="form-group mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="font-weight-bold small mb-0"><?= lang('competitorCompanies.fields.branch') ?></label>
                            <small class="text-muted"><?= lang('competitorCompanies.required') ?></small>
                        </div>
                        <div id="ccBranchPills">
                            <?php foreach ($branches as $b) : ?>
                                <button type="button" class="cc-branch-pill js-cc-branch" data-id="<?= esc($b['id']) ?>">
                                    <?= esc($b['name']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="ccTitle" class="font-weight-bold small mb-0"><?= lang('competitorCompanies.fields.title') ?></label>
                            <small class="text-muted"><?= lang('competitorCompanies.required') ?></small>
                        </div>
                        <input
                            type="text"
                            name="title"
                            id="ccTitle"
                            maxlength="255"
                            class="form-control cc-title-input"
                            placeholder="<?= lang('competitorCompanies.fields.titlePlaceholder') ?>"
                            autocomplete="off"
                            required
                        >
                    </div>
                </div>

                <div class="modal-footer border-top-0 justify-content-start">
                    <button type="submit" class="btn btn-crm-red btn-sm px-4" id="btnSaveCompetitorCompany">
                        <?= lang('boilerplate.global.save') ?>
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-dismiss="modal">
                        <?= lang('boilerplate.global.close') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Modification Logs -->
<div class="modal fade" id="modalCompetitorCompanyLogs" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-history mr-1"></i><?= lang('competitorCompanies.logsTitle') ?>
                    <span class="badge badge-light border ml-2" id="ccLogsBadge"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:170px;"><?= lang('competitorCompanies.fields.date') ?></th>
                                <th style="width:190px;"><?= lang('competitorCompanies.fields.user') ?></th>
                                <th style="width:140px;"><?= lang('competitorCompanies.fields.action') ?></th>
                                <th><?= lang('competitorCompanies.fields.logDescription') ?></th>
                            </tr>
                        </thead>
                        <tbody id="ccLogsBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <?= lang('boilerplate.global.close') ?>
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
(function () {
    const BASE = '<?= base_url('admin/competitor-companies') ?>';
    const PER_PAGE = 20;
    const L = {
        add: '<?= esc(lang('competitorCompanies.add'), 'js') ?>',
        edit: '<?= esc(lang('competitorCompanies.edit'), 'js') ?>',
        colTitle: '<?= esc(lang('competitorCompanies.fields.title'), 'js') ?>',
        colProd: '<?= esc(lang('competitorCompanies.fields.prodCount'), 'js') ?>',
        colItems: '<?= esc(lang('competitorCompanies.fields.itemsCount'), 'js') ?>',
        colActions: '<?= esc(lang('competitorCompanies.fields.actions'), 'js') ?>',
        selectBranch: '<?= esc(lang('competitorCompanies.msg.msg_select_branch'), 'js') ?>',
        noRecords: '<?= esc(lang('competitorCompanies.msg.msg_no_records'), 'js') ?>',
        emptyBranch: '<?= esc(lang('competitorCompanies.msg.msg_empty_branch'), 'js') ?>',
        saveError: '<?= esc(lang('competitorCompanies.msg.msg_save_error'), 'js') ?>',
        deleted: '<?= esc(lang('competitorCompanies.msg.msg_delete'), 'js') ?>',
        emptyVal: '<?= esc(lang('competitorCompanies.msg.msg_empty_value'), 'js') ?>',
        noLogs: '<?= esc(lang('competitorCompanies.msg.msg_no_logs'), 'js') ?>',
        loadingLogs: '<?= esc(lang('competitorCompanies.msg.msg_loading_logs'), 'js') ?>',
        logsError: '<?= esc(lang('competitorCompanies.msg.msg_logs_error'), 'js') ?>',
        active: '<?= esc(lang('competitorCompanies.userCard.active'), 'js') ?>',
        inactive: '<?= esc(lang('competitorCompanies.userCard.inactive'), 'js') ?>',
        noEmail: '<?= esc(lang('competitorCompanies.userCard.noEmail'), 'js') ?>',
        memberSince: '<?= esc(lang('competitorCompanies.userCard.memberSince'), 'js') ?>',
        notFound: '<?= esc(lang('competitorCompanies.userCard.notFound'), 'js') ?>'
    };

    let groupsCache = [];
    const branchPages = {};
    let searchTimer = null;

    function escHtml(v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
    }

    function renderGroups() {
        if (!groupsCache.length) {
            $('#ccGroupsContainer').html(`<div class="text-center text-muted py-5">${escHtml(L.noRecords)}</div>`);
            return;
        }

        const html = groupsCache.map(group => {
            const bid = group.branch_id;
            const total = group.items.length;
            const totalPages = Math.max(1, Math.ceil(total / PER_PAGE));
            const page = Math.min(branchPages[bid] || 1, totalPages);
            branchPages[bid] = page;

            const start = (page - 1) * PER_PAGE;
            const slice = group.items.slice(start, start + PER_PAGE);

            const rowsHtml = slice.length
                ? slice.map(item => `
                    <tr>
                        <td class="font-weight-bold text-dark" style="width:54%;">${escHtml(item.title)}</td>
                        <td style="width:16%;">${item.prod_count}</td>
                        <td style="width:16%;">${item.items_count}</td>
                        <td class="text-right text-nowrap" style="width:14%;">
                            <div class="btn-group btn-group-xs">
                                <button type="button" class="btn btn-outline-info btn-xs btnViewLogs" data-id="${item.id}" data-toggle="modal" data-target="#modalCompetitorCompanyLogs">
                                    <i class="fas fa-history"></i>
                                </button>
                                <button type="button" class="btn btn-outline-warning btn-xs btnEditCompany" data-id="${item.id}" data-toggle="modal" data-target="#modalCompetitorCompany">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-xs btnDeleteCompany" data-id="${item.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>`).join('')
                : `<tr><td colspan="4" class="text-center text-muted py-3">${escHtml(L.emptyBranch)}</td></tr>`;

            let pagHtml = '';
            if (totalPages > 1) {
                pagHtml += `<div class="d-flex justify-content-center align-items-center mt-3">`;
                pagHtml += `<button type="button" class="cc-page-btn border js-cc-page" data-branch="${bid}" data-page="${page - 1}" ${page <= 1 ? 'disabled' : ''}><i class="fas fa-chevron-left"></i></button>`;
                for (let p = 1; p <= totalPages; p++) {
                    pagHtml += `<button type="button" class="cc-page-btn ${p === page ? 'active' : ''} js-cc-page" data-branch="${bid}" data-page="${p}">${p}</button>`;
                }
                pagHtml += `<button type="button" class="cc-page-btn border js-cc-page" data-branch="${bid}" data-page="${page + 1}" ${page >= totalPages ? 'disabled' : ''}><i class="fas fa-chevron-right"></i></button>`;
                pagHtml += `</div>`;
            }

            return `
                <div class="cc-branch-block">
                    <div class="cc-branch-title">${escHtml(group.branch_name)}</div>
                    <div class="table-responsive">
                        <table class="table cc-table mb-0">
                            <thead>
                                <tr>
                                    <th>${escHtml(L.colTitle)}</th>
                                    <th>${escHtml(L.colProd)}</th>
                                    <th>${escHtml(L.colItems)}</th>
                                    <th class="text-right">${escHtml(L.colActions)}</th>
                                </tr>
                            </thead>
                            <tbody>${rowsHtml}</tbody>
                        </table>
                    </div>
                    ${pagHtml}
                </div>`;
        }).join('');

        $('#ccGroupsContainer').html(html);
    }

    function loadList() {
        $.post(BASE + '/list-data', { search: $('#ccSearch').val() }, function (res) {
            if (res.status !== 'success') return;
            groupsCache = res.groups || [];
            renderGroups();
        }, 'json');
    }

    // Per-branch pagination
    $(document).on('click', '.js-cc-page', function () {
        const bid = Number($(this).data('branch'));
        const page = Number($(this).data('page'));
        if (page > 0) {
            branchPages[bid] = page;
            renderGroups();
        }
    });

    // Search
    $('#ccSearch').on('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            Object.keys(branchPages).forEach(k => branchPages[k] = 1);
            loadList();
        }, 250);
    });

    // Branch pill selector inside modal
    $(document).on('click', '.js-cc-branch', function () {
        $('.js-cc-branch').removeClass('active');
        $(this).addClass('active');
        $('#ccBranchId').val($(this).data('id'));
    });

    // Open Add Modal
    $(document).on('click', '.btnAddCompetitorCompany', function () {
        $('#modalCompetitorCompanyTitle').text(L.add);
        $('#formCompetitorCompany')[0].reset();
        $('#ccId').val('0');
        $('#ccBranchId').val('0');
        $('.js-cc-branch').removeClass('active');
        if ($('.js-cc-branch').length > 0) {
            $('.js-cc-branch').first().trigger('click');
        }
        setTimeout(() => $('#ccTitle').focus(), 250);
    });

    // Open Edit Modal
    $(document).on('click', '.btnEditCompany', function () {
        const id = $(this).data('id');
        $('#modalCompetitorCompanyTitle').text(L.edit);
        $.post(BASE + '/getCompetitorCompany', { id: id }, function (rec) {
            $('#ccId').val(rec.id || 0);
            $('#ccTitle').val(rec.title || '');
            $('#ccBranchId').val(rec.branch_id || 0);
            $('.js-cc-branch').removeClass('active').filter(`[data-id="${rec.branch_id}"]`).addClass('active');
            setTimeout(() => $('#ccTitle').focus(), 250);
        }, 'json');
    });

    // Save / Update
    $('#formCompetitorCompany').on('submit', function (e) {
        e.preventDefault();
        if (!Number($('#ccBranchId').val())) {
            Toast.fire({ icon: 'error', title: L.selectBranch });
            return;
        }
        $('#btnSaveCompetitorCompany').prop('disabled', true);
        $.post(BASE + '/save', $(this).serialize(), function (res) {
            if (res.status === 'success') {
                Toast.fire({ icon: 'success', title: res.message });
                $('#modalCompetitorCompany').modal('hide');
                loadList();
            } else {
                Toast.fire({ icon: 'error', title: res.message });
            }
        }, 'json').fail(() => {
            Toast.fire({ icon: 'error', title: L.saveError });
        }).always(() => {
            $('#btnSaveCompetitorCompany').prop('disabled', false);
        });
    });

    // Delete
    $(document).on('click', '.btnDeleteCompany', function () {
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
                    loadList();
                });
            }
        });
    });

    // Audit Logs + User Hover Card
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

    function disposePopovers() {
        $('#ccLogsBody [data-toggle="user-popover"]').popover('dispose');
        $('.user-hover-popover').remove();
    }

    $('#modalCompetitorCompanyLogs').on('hide.bs.modal', disposePopovers);

    $(document).on('click', '.btnViewLogs', function () {
        const id = $(this).data('id');
        disposePopovers();
        $('#ccLogsBody').html(`<tr><td colspan="4" class="text-center py-4"><i class="fas fa-spinner fa-spin mr-1"></i>${escHtml(L.loadingLogs)}</td></tr>`);
        $.post(BASE + '/getLogs', { id: id }, function (res) {
            if (res.record) $('#ccLogsBadge').text('#' + res.record.id + ' · ' + res.record.title);
            if (!res.data || !res.data.length) {
                $('#ccLogsBody').html(`<tr><td colspan="4" class="text-center text-muted py-4">${escHtml(L.noLogs)}</td></tr>`);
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
            $('#ccLogsBody').html(rows);
            $('#ccLogsBody [data-toggle="user-popover"]').popover({
                html: true, sanitize: false, trigger: 'hover', placement: 'right', boundary: 'window', container: 'body',
                template: '<div class="popover user-hover-popover shadow"><div class="arrow"></div><div class="popover-body p-0"></div></div>'
            });
        }, 'json').fail(() => $('#ccLogsBody').html(`<tr><td colspan="4" class="text-center text-danger py-4">${escHtml(L.logsError)}</td></tr>`));
    });

    loadList();
})();
</script>
<?= $this->endSection() ?>