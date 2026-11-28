<?= $this->include('julio101290\boilerplate\Views\load\select2') ?>
<?= $this->include('julio101290\boilerplate\Views\load\datatables') ?>
<?= $this->include('julio101290\boilerplate\Views\load\nestable') ?>

<?= $this->extend('julio101290\boilerplate\Views\layout\index') ?>

<?= $this->section('content') ?>

<style>
    .log-diff-item {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        padding: 4px 0;
        border-bottom: 1px dashed #e9ecef;
    }
    .log-diff-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .log-field-label {
        font-weight: 600;
        color: #495057;
        min-width: 110px;
    }
    .log-val-old {
        background-color: #fdecea;
        color: #b71c1c;
        padding: 2px 8px;
        border-radius: 4px;
        text-decoration: line-through;
        font-size: 0.9rem;
    }
    .log-val-new {
        background-color: #e8f5e9;
        color: #1b5e20;
        padding: 2px 8px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .log-val-neutral {
        background-color: #f1f3f5;
        color: #212529;
        padding: 2px 8px;
        border-radius: 4px;
        font-size: 0.9rem;
    }
    .log-arrow {
        color: #6c757d;
        font-size: 0.8rem;
    }

    /* User hover trigger & profile popover card */
    .user-log-trigger {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        padding: 3px 6px;
        border-radius: 20px;
        transition: background-color 0.15s ease-in-out;
    }
    .user-log-trigger:hover {
        background-color: #eef2f7;
    }
    .user-log-name {
        font-weight: 600;
        color: #0056b3;
        border-bottom: 1px dotted #0056b3;
        line-height: 1.2;
    }
    .user-mini-avatar {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #dee2e6;
        flex-shrink: 0;
    }
    .user-mini-initials {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3c8dbc, #0056b3);
        color: #ffffff;
        font-size: 0.72rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .user-hover-popover {
        z-index: 1080 !important;
        max-width: 310px;
        min-width: 260px;
        border: 1px solid rgba(0, 0, 0, 0.12);
        border-radius: 8px;
        overflow: hidden;
    }
    .user-card-body {
        padding: 12px 14px;
        background: #ffffff;
    }
    .user-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f0f0f0;
    }
    .user-card-avatar {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e9ecef;
        flex-shrink: 0;
    }
    .user-card-initials {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        background: linear-gradient(135deg, #3c8dbc, #0056b3);
        color: #ffffff;
        font-size: 1.15rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .user-card-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: #212529;
        line-height: 1.25;
        word-break: break-word;
    }
    .user-card-username {
        font-size: 0.8rem;
        color: #6c757d;
    }
    .user-card-meta {
        padding-top: 8px;
        font-size: 0.82rem;
        color: #495057;
    }
    .user-card-meta-row {
        display: flex;
        align-items: center;
        gap: 7px;
        margin-bottom: 4px;
        word-break: break-all;
    }
    .user-card-meta-row:last-child {
        margin-bottom: 0;
    }
    .user-card-meta-row i {
        width: 14px;
        text-align: center;
        color: #6c757d;
        flex-shrink: 0;
    }
</style>

<!-- Competitor Product Create/Edit Modal -->
<div class="modal fade" id="modalAddCompetitorProduct" tabindex="-1" role="dialog" aria-labelledby="modalAddCompetitorProductLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAddCompetitorProductLabel">
                    <?= lang('competitorProducts.createEdit') ?>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-competitor-products" class="form-horizontal">
                    <input type="hidden" id="idCompetitorProduct" name="id" value="0">

                    <div class="form-group row">
                        <label for="company_id" class="col-sm-2 col-form-label">
                            <?= lang('competitorProducts.fields.company') ?>
                        </label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                                </div>
                                <select class="form-control" name="company_id" id="company_id" style="width:80%;">
                                    <option value="0"><?= lang('competitorProducts.selectCompany') ?></option>
                                    <?php foreach ($companies as $company) : ?>
                                        <option value="<?= esc($company['id']) ?>">
                                            <?= esc($company['id'] . ' - ' . $company['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="code" class="col-sm-2 col-form-label">
                            <?= lang('competitorProducts.fields.code') ?>
                        </label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                                </div>
                                <input
                                    type="text"
                                    name="code"
                                    id="code"
                                    maxlength="16"
                                    class="form-control <?= session('error.code') ? 'is-invalid' : '' ?>"
                                    value="<?= old('code') ?>"
                                    placeholder="<?= lang('competitorProducts.fields.code') ?>"
                                    autocomplete="off"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="description" class="col-sm-2 col-form-label">
                            <?= lang('competitorProducts.fields.description') ?>
                        </label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-pencil-alt"></i></span>
                                </div>
                                <input
                                    type="text"
                                    name="description"
                                    id="description"
                                    maxlength="128"
                                    class="form-control <?= session('error.description') ? 'is-invalid' : '' ?>"
                                    value="<?= old('description') ?>"
                                    placeholder="<?= lang('competitorProducts.fields.description') ?>"
                                    autocomplete="off"
                                >
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">
                    <?= lang('boilerplate.global.close') ?>
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="btnSaveCompetitorProduct">
                    <?= lang('boilerplate.global.save') ?>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modification Log Modal -->
<div class="modal fade" id="modalCompetitorProductLogs" tabindex="-1" role="dialog" aria-labelledby="modalCompetitorProductLogsLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCompetitorProductLogsLabel">
                    <i class="fas fa-history mr-1"></i>
                    <?= lang('competitorProducts.logsTitle') ?>
                    <span class="badge badge-light border ml-2" id="logsRecordBadge"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="tableCompetitorProductLogs">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 170px;"><?= lang('competitorProducts.fields.date') ?></th>
                                <th style="width: 190px;"><?= lang('competitorProducts.fields.user') ?></th>
                                <th style="width: 140px;"><?= lang('competitorProducts.fields.action') ?></th>
                                <th><?= lang('competitorProducts.fields.logDescription') ?></th>
                            </tr>
                        </thead>
                        <tbody id="competitorProductLogsBody">
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <?= lang('competitorProducts.msg.msg_no_logs') ?>
                                </td>
                            </tr>
                        </tbody>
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

<!-- Main Card -->
<div class="card card-default">
    <div class="card-header">
        <div class="float-right">
            <div class="btn-group">
                <button class="btn btn-primary btnAddCompetitorProduct" data-toggle="modal" data-target="#modalAddCompetitorProduct">
                    <i class="fa fa-plus"></i>
                    <?= lang('competitorProducts.add') ?>
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table id="tableCompetitorProducts" class="table table-striped table-hover va-middle tableCompetitorProducts">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?= lang('competitorProducts.fields.company') ?></th>
                                <th><?= lang('competitorProducts.fields.code') ?></th>
                                <th><?= lang('competitorProducts.fields.description') ?></th>
                                <th><?= lang('competitorProducts.fields.created_at') ?></th>
                                <th><?= lang('competitorProducts.fields.updated_at') ?></th>
                                <th><?= lang('competitorProducts.fields.deleted_at') ?></th>
                                <th><?= lang('competitorProducts.fields.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    const EMPTY_VALUE_LABEL = '<?= esc(lang('competitorProducts.msg.msg_empty_value'), 'js') ?>';
    const USER_CARD_LANG = {
        active: '<?= esc(lang('competitorProducts.userCard.active'), 'js') ?>',
        inactive: '<?= esc(lang('competitorProducts.userCard.inactive'), 'js') ?>',
        noEmail: '<?= esc(lang('competitorProducts.userCard.noEmail'), 'js') ?>',
        memberSince: '<?= esc(lang('competitorProducts.userCard.memberSince'), 'js') ?>',
        notFound: '<?= esc(lang('competitorProducts.userCard.notFound'), 'js') ?>'
    };

    function escapeHtml(text) {
        if (text === null || text === undefined) {
            return '';
        }
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getUserInitials(name) {
        var clean = String(name || '?').trim();
        var parts = clean.split(/\s+/).filter(Boolean);
        if (parts.length >= 2) {
            return (parts[0][0] + parts[1][0]).toUpperCase();
        }
        return clean.substring(0, 2).toUpperCase();
    }

    function buildUserHoverCardHtml(userInfo) {
        var displayName = userInfo.full_name || userInfo.username || '-';
        var initials    = getUserInitials(displayName);
        var avatarHtml  = userInfo.avatar_url
            ? `<img src="${escapeHtml(userInfo.avatar_url)}" alt="${escapeHtml(displayName)}" class="user-card-avatar" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
               <div class="user-card-initials" style="display:none;">${escapeHtml(initials)}</div>`
            : `<div class="user-card-initials">${escapeHtml(initials)}</div>`;

        var statusBadge = '';
        if (userInfo.active === true) {
            statusBadge = `<span class="badge badge-success mt-1">${escapeHtml(USER_CARD_LANG.active)}</span>`;
        } else if (userInfo.active === false) {
            statusBadge = `<span class="badge badge-secondary mt-1">${escapeHtml(USER_CARD_LANG.inactive)}</span>`;
        }

        var metaRows = '';
        if (userInfo.found) {
            var emailText = userInfo.email
                ? escapeHtml(userInfo.email)
                : `<em class="text-muted">${escapeHtml(USER_CARD_LANG.noEmail)}</em>`;

            metaRows += `
                <div class="user-card-meta-row">
                    <i class="far fa-envelope"></i>
                    <span>${emailText}</span>
                </div>`;

            if (userInfo.id) {
                metaRows += `
                    <div class="user-card-meta-row">
                        <i class="far fa-id-badge"></i>
                        <span>ID #${escapeHtml(userInfo.id)}</span>
                    </div>`;
            }

            if (userInfo.created_at) {
                metaRows += `
                    <div class="user-card-meta-row">
                        <i class="far fa-calendar-alt"></i>
                        <span>${escapeHtml(USER_CARD_LANG.memberSince)}: ${escapeHtml(userInfo.created_at)}</span>
                    </div>`;
            }
        } else {
            metaRows = `
                <div class="user-card-meta-row text-muted font-italic">
                    <i class="fas fa-info-circle"></i>
                    <span>${escapeHtml(USER_CARD_LANG.notFound)}</span>
                </div>`;
        }

        return `
            <div class="user-card-body">
                <div class="user-card-header">
                    ${avatarHtml}
                    <div>
                        <div class="user-card-title">${escapeHtml(displayName)}</div>
                        <div class="user-card-username">@${escapeHtml(userInfo.username || '-')}</div>
                        ${statusBadge}
                    </div>
                </div>
                <div class="user-card-meta">
                    ${metaRows}
                </div>
            </div>`;
    }

    function renderUserTriggerCell(item) {
        var userInfo    = item.user_info || { username: item.user, full_name: item.user, avatar_url: '', found: false };
        var displayName = userInfo.full_name || userInfo.username || '-';
        var initials    = getUserInitials(displayName);
        var miniAvatar  = userInfo.avatar_url
            ? `<img src="${escapeHtml(userInfo.avatar_url)}" alt="${escapeHtml(displayName)}" class="user-mini-avatar" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
               <span class="user-mini-initials" style="display:none;">${escapeHtml(initials)}</span>`
            : `<span class="user-mini-initials">${escapeHtml(initials)}</span>`;

        var cardHtml = buildUserHoverCardHtml(userInfo);

        return `
            <span class="user-log-trigger" data-toggle="user-popover" data-content="${escapeHtml(cardHtml)}">
                ${miniAvatar}
                <span class="user-log-name">${escapeHtml(item.user)}</span>
            </span>`;
    }

    function disposeUserPopovers() {
        $('#competitorProductLogsBody [data-toggle="user-popover"]').popover('dispose');
        $('.user-hover-popover').remove();
    }

    function initUserPopovers() {
        $('#competitorProductLogsBody [data-toggle="user-popover"]').popover({
            html: true,
            sanitize: false,
            trigger: 'hover',
            placement: 'right',
            boundary: 'window',
            container: 'body',
            template: '<div class="popover user-hover-popover shadow" role="tooltip"><div class="arrow"></div><div class="popover-body p-0"></div></div>'
        });
    }

    function formatDisplayValue(val) {
        if (val === null || val === undefined || String(val).trim() === '') {
            return `<em class="text-muted">${escapeHtml(EMPTY_VALUE_LABEL)}</em>`;
        }
        return escapeHtml(val);
    }

    function renderLogDetail(item) {
        if (item.action === 'updated' && Array.isArray(item.changes) && item.changes.length > 0) {
            return item.changes.map(function (change) {
                return `
                    <div class="log-diff-item">
                        <span class="log-field-label">${escapeHtml(change.label)}:</span>
                        <span class="log-val-old">${formatDisplayValue(change.old)}</span>
                        <i class="fas fa-arrow-right log-arrow"></i>
                        <span class="log-val-new">${formatDisplayValue(change.new)}</span>
                    </div>`;
            }).join('');
        }

        if ((item.action === 'created' || item.action === 'deleted') && Array.isArray(item.fields) && item.fields.length > 0) {
            return item.fields.map(function (field) {
                return `
                    <div class="log-diff-item">
                        <span class="log-field-label">${escapeHtml(field.label)}:</span>
                        <span class="log-val-neutral">${formatDisplayValue(field.value)}</span>
                    </div>`;
            }).join('');
        }

        return `<span class="text-muted font-italic">${escapeHtml(item.message || '')}</span>`;
    }

    $(function () {
        $("#company_id").select2({
            dropdownParent: $('#modalAddCompetitorProduct')
        });

        $("#modalAddCompetitorProduct").draggable();
        $("#modalCompetitorProductLogs").draggable();

        $("#modalCompetitorProductLogs").on("hide.bs.modal", function () {
            disposeUserPopovers();
        });
    });

    var tableCompetitorProducts = $('#tableCompetitorProducts').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        autoWidth: false,
        order: [[1, 'asc']],
        ajax: {
            url: '<?= base_url('admin/competitor-products') ?>',
            method: 'GET',
            dataType: 'json'
        },
        columnDefs: [{
            orderable: false,
            searchable: false,
            targets: [7]
        }],
        columns: [
            { data: 'id' },
            { data: 'company_name' },
            { data: 'code' },
            { data: 'description' },
            { data: 'created_at' },
            { data: 'updated_at' },
            { data: 'deleted_at' },
            {
                className: 'text-right py-0 align-middle',
                data: function (data) {
                    return `
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-info btnViewLogs" data-toggle="modal" data-id="${data.id}" data-target="#modalCompetitorProductLogs" title="<?= esc(lang('competitorProducts.viewLogs'), 'attr') ?>">
                                <i class="fas fa-history"></i>
                            </button>
                            <button class="btn btn-warning btnEditCompetitorProduct" data-toggle="modal" data-id="${data.id}" data-target="#modalAddCompetitorProduct" title="<?= esc(lang('competitorProducts.edit'), 'attr') ?>">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button class="btn btn-danger btn-delete" data-id="${data.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>`;
                }
            }
        ]
    });

    // Reset modal on Add
    $(document).on('click', '.btnAddCompetitorProduct', function () {
        $("#form-competitor-products")[0].reset();
        $("#idCompetitorProduct").val("0");
        $("#company_id").val("0").trigger("change");
        $("#btnSaveCompetitorProduct").removeAttr("disabled");
    });

    // Save or Update
    $(document).on('click', '#btnSaveCompetitorProduct', function () {
        var id          = $("#idCompetitorProduct").val();
        var companyId   = $("#company_id").val();
        var code        = $("#code").val();
        var description = $("#description").val();

        if (!companyId || companyId == 0) {
            Toast.fire({
                icon: 'error',
                title: '<?= esc(lang('competitorProducts.msg.msg_select_company'), 'js') ?>'
            });
            return;
        }

        $("#btnSaveCompetitorProduct").attr("disabled", true);

        var formData = new FormData();
        formData.append("id", id);
        formData.append("company_id", companyId);
        formData.append("code", code);
        formData.append("description", description);

        $.ajax({
            url: "<?= base_url('admin/competitor-products/save') ?>",
            method: "POST",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json"
        }).done(function (response) {
            if (response.status === 'success') {
                Toast.fire({
                    icon: 'success',
                    title: response.message
                });
                tableCompetitorProducts.ajax.reload();
                $('#modalAddCompetitorProduct').modal('hide');
            } else {
                Toast.fire({
                    icon: 'error',
                    title: response.message
                });
            }
        }).fail(function () {
            Toast.fire({
                icon: 'error',
                title: '<?= esc(lang('competitorProducts.msg.msg_save_error'), 'js') ?>'
            });
        }).always(function () {
            $("#btnSaveCompetitorProduct").removeAttr("disabled");
        });
    });

    // Load data for Edit
    $(".tableCompetitorProducts").on("click", ".btnEditCompetitorProduct", function () {
        var id = $(this).attr("data-id");

        $("#form-competitor-products")[0].reset();
        $("#idCompetitorProduct").val(id);
        $("#btnSaveCompetitorProduct").removeAttr("disabled");

        var formData = new FormData();
        formData.append("id", id);

        $.ajax({
            url: "<?= base_url('admin/competitor-products/getCompetitorProduct') ?>",
            method: "POST",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (response) {
                $("#idCompetitorProduct").val(response.id);
                $("#company_id").val(response.company_id).trigger("change");
                $("#code").val(response.code);
                $("#description").val(response.description);
            }
        });
    });

    // Load readable modification logs for a specific record
    $(".tableCompetitorProducts").on("click", ".btnViewLogs", function () {
        var id = $(this).attr("data-id");

        disposeUserPopovers();
        $("#logsRecordBadge").text("#" + id);
        $("#competitorProductLogsBody").html(
            '<tr><td colspan="4" class="text-center py-4"><i class="fas fa-spinner fa-spin mr-1"></i><?= esc(lang('competitorProducts.msg.msg_loading_logs'), 'js') ?></td></tr>'
        );

        var formData = new FormData();
        formData.append("id", id);

        $.ajax({
            url: "<?= base_url('admin/competitor-products/getLogs') ?>",
            method: "POST",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json"
        }).done(function (response) {
            if (response.record) {
                $("#logsRecordBadge").text(
                    "#" + response.record.id + " · " + response.record.code + " — " + response.record.description
                );
            }

            if (!response.data || response.data.length === 0) {
                $("#competitorProductLogsBody").html(
                    '<tr><td colspan="4" class="text-center text-muted py-4"><?= esc(lang('competitorProducts.msg.msg_no_logs'), 'js') ?></td></tr>'
                );
                return;
            }

            var rows = response.data.map(function (item) {
                return `
                    <tr>
                        <td class="align-middle text-nowrap">
                            <i class="far fa-clock text-muted mr-1"></i>${escapeHtml(item.created_at)}
                        </td>
                        <td class="align-middle text-nowrap">
                            ${renderUserTriggerCell(item)}
                        </td>
                        <td class="align-middle text-nowrap">
                            <span class="badge ${escapeHtml(item.badge_class)} px-2 py-1">
                                <i class="${escapeHtml(item.icon_class)} mr-1"></i>${escapeHtml(item.action_label)}
                            </span>
                        </td>
                        <td class="align-middle">
                            ${renderLogDetail(item)}
                        </td>
                    </tr>`;
            }).join('');

            $("#competitorProductLogsBody").html(rows);
            initUserPopovers();
        }).fail(function () {
            $("#competitorProductLogsBody").html(
                '<tr><td colspan="4" class="text-center text-danger py-4"><?= esc(lang('competitorProducts.msg.msg_logs_error'), 'js') ?></td></tr>'
            );
        });
    });

    // Delete record
    $(".tableCompetitorProducts").on("click", ".btn-delete", function () {
        var id = $(this).attr("data-id");

        Swal.fire({
            title: '<?= esc(lang('boilerplate.global.sweet.title'), 'js') ?>',
            text: '<?= esc(lang('boilerplate.global.sweet.text'), 'js') ?>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: '<?= esc(lang('boilerplate.global.sweet.confirm_delete'), 'js') ?>'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: `<?= base_url('admin/competitor-products') ?>/` + id,
                    method: 'DELETE'
                }).done(function () {
                    Toast.fire({
                        icon: 'success',
                        title: '<?= esc(lang('competitorProducts.msg.msg_delete'), 'js') ?>'
                    });
                    tableCompetitorProducts.ajax.reload();
                }).fail(function (error) {
                    var errorMsg = error.responseJSON && error.responseJSON.messages
                        ? error.responseJSON.messages.error
                        : '<?= esc(lang('competitorProducts.msg.msg_get_fail'), 'js') ?>';
                    Toast.fire({
                        icon: 'error',
                        title: errorMsg
                    });
                });
            }
        });
    });
</script>
<?= $this->endSection() ?>