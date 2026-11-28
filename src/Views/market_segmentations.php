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
</style>

<!-- Market Segmentation Create/Edit Modal -->
<div class="modal fade" id="modalAddMarketSegmentation" tabindex="-1" role="dialog" aria-labelledby="modalAddMarketSegmentationLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAddMarketSegmentationLabel">
                    <?= lang('marketSegmentations.createEdit') ?>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-market-segmentations" class="form-horizontal">
                    <input type="hidden" id="idMarketSegmentation" name="id" value="0">

                    <div class="form-group row">
                        <label for="company_id" class="col-sm-2 col-form-label">
                            <?= lang('marketSegmentations.fields.company') ?>
                        </label>
                        <div class="col-sm-10">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-building"></i></span>
                                </div>
                                <select class="form-control" name="company_id" id="company_id" style="width:80%;">
                                    <option value="0"><?= lang('marketSegmentations.selectCompany') ?></option>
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
                            <?= lang('marketSegmentations.fields.code') ?>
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
                                    placeholder="<?= lang('marketSegmentations.fields.code') ?>"
                                    autocomplete="off"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="description" class="col-sm-2 col-form-label">
                            <?= lang('marketSegmentations.fields.description') ?>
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
                                    placeholder="<?= lang('marketSegmentations.fields.description') ?>"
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
                <button type="button" class="btn btn-primary btn-sm" id="btnSaveMarketSegmentation">
                    <?= lang('boilerplate.global.save') ?>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modification Log Modal -->
<div class="modal fade" id="modalMarketSegmentationLogs" tabindex="-1" role="dialog" aria-labelledby="modalMarketSegmentationLogsLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMarketSegmentationLogsLabel">
                    <i class="fas fa-history mr-1"></i>
                    <?= lang('marketSegmentations.logsTitle') ?>
                    <span class="badge badge-light border ml-2" id="logsRecordBadge"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="tableMarketSegmentationLogs">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 170px;"><?= lang('marketSegmentations.fields.date') ?></th>
                                <th style="width: 150px;"><?= lang('marketSegmentations.fields.user') ?></th>
                                <th style="width: 140px;"><?= lang('marketSegmentations.fields.action') ?></th>
                                <th><?= lang('marketSegmentations.fields.logDescription') ?></th>
                            </tr>
                        </thead>
                        <tbody id="marketSegmentationLogsBody">
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <?= lang('marketSegmentations.msg.msg_no_logs') ?>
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
                <button class="btn btn-primary btnAddMarketSegmentation" data-toggle="modal" data-target="#modalAddMarketSegmentation">
                    <i class="fa fa-plus"></i>
                    <?= lang('marketSegmentations.add') ?>
                </button>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table id="tableMarketSegmentations" class="table table-striped table-hover va-middle tableMarketSegmentations">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><?= lang('marketSegmentations.fields.company') ?></th>
                                <th><?= lang('marketSegmentations.fields.code') ?></th>
                                <th><?= lang('marketSegmentations.fields.description') ?></th>
                                <th><?= lang('marketSegmentations.fields.created_at') ?></th>
                                <th><?= lang('marketSegmentations.fields.updated_at') ?></th>
                                <th><?= lang('marketSegmentations.fields.deleted_at') ?></th>
                                <th><?= lang('marketSegmentations.fields.actions') ?></th>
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
    const EMPTY_VALUE_LABEL = '<?= esc(lang('marketSegmentations.msg.msg_empty_value'), 'js') ?>';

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
            dropdownParent: $('#modalAddMarketSegmentation')
        });

        $("#modalAddMarketSegmentation").draggable();
        $("#modalMarketSegmentationLogs").draggable();
    });

    var tableMarketSegmentations = $('#tableMarketSegmentations').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        autoWidth: false,
        order: [[1, 'asc']],
        ajax: {
            url: '<?= base_url('admin/market-segmentations') ?>',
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
                            <button class="btn btn-info btnViewLogs" data-toggle="modal" data-id="${data.id}" data-target="#modalMarketSegmentationLogs" title="<?= esc(lang('marketSegmentations.viewLogs'), 'attr') ?>">
                                <i class="fas fa-history"></i>
                            </button>
                            <button class="btn btn-warning btnEditMarketSegmentation" data-toggle="modal" data-id="${data.id}" data-target="#modalAddMarketSegmentation" title="<?= esc(lang('marketSegmentations.edit'), 'attr') ?>">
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
    $(document).on('click', '.btnAddMarketSegmentation', function () {
        $("#form-market-segmentations")[0].reset();
        $("#idMarketSegmentation").val("0");
        $("#company_id").val("0").trigger("change");
        $("#btnSaveMarketSegmentation").removeAttr("disabled");
    });

    // Save or Update
    $(document).on('click', '#btnSaveMarketSegmentation', function () {
        var id          = $("#idMarketSegmentation").val();
        var companyId   = $("#company_id").val();
        var code        = $("#code").val();
        var description = $("#description").val();

        if (!companyId || companyId == 0) {
            Toast.fire({
                icon: 'error',
                title: '<?= esc(lang('marketSegmentations.msg.msg_select_company'), 'js') ?>'
            });
            return;
        }

        $("#btnSaveMarketSegmentation").attr("disabled", true);

        var formData = new FormData();
        formData.append("id", id);
        formData.append("company_id", companyId);
        formData.append("code", code);
        formData.append("description", description);

        $.ajax({
            url: "<?= base_url('admin/market-segmentations/save') ?>",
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
                tableMarketSegmentations.ajax.reload();
                $('#modalAddMarketSegmentation').modal('hide');
            } else {
                Toast.fire({
                    icon: 'error',
                    title: response.message
                });
            }
        }).fail(function () {
            Toast.fire({
                icon: 'error',
                title: '<?= esc(lang('marketSegmentations.msg.msg_save_error'), 'js') ?>'
            });
        }).always(function () {
            $("#btnSaveMarketSegmentation").removeAttr("disabled");
        });
    });

    // Load data for Edit
    $(".tableMarketSegmentations").on("click", ".btnEditMarketSegmentation", function () {
        var id = $(this).attr("data-id");

        $("#form-market-segmentations")[0].reset();
        $("#idMarketSegmentation").val(id);
        $("#btnSaveMarketSegmentation").removeAttr("disabled");

        var formData = new FormData();
        formData.append("id", id);

        $.ajax({
            url: "<?= base_url('admin/market-segmentations/getMarketSegmentation') ?>",
            method: "POST",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (response) {
                $("#idMarketSegmentation").val(response.id);
                $("#company_id").val(response.company_id).trigger("change");
                $("#code").val(response.code);
                $("#description").val(response.description);
            }
        });
    });

    // Load readable modification logs for a specific record
    $(".tableMarketSegmentations").on("click", ".btnViewLogs", function () {
        var id = $(this).attr("data-id");

        $("#logsRecordBadge").text("#" + id);
        $("#marketSegmentationLogsBody").html(
            '<tr><td colspan="4" class="text-center py-4"><i class="fas fa-spinner fa-spin mr-1"></i><?= esc(lang('marketSegmentations.msg.msg_loading_logs'), 'js') ?></td></tr>'
        );

        var formData = new FormData();
        formData.append("id", id);

        $.ajax({
            url: "<?= base_url('admin/market-segmentations/getLogs') ?>",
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
                $("#marketSegmentationLogsBody").html(
                    '<tr><td colspan="4" class="text-center text-muted py-4"><?= esc(lang('marketSegmentations.msg.msg_no_logs'), 'js') ?></td></tr>'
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
                            <i class="far fa-user text-muted mr-1"></i><strong>${escapeHtml(item.user)}</strong>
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

            $("#marketSegmentationLogsBody").html(rows);
        }).fail(function () {
            $("#marketSegmentationLogsBody").html(
                '<tr><td colspan="4" class="text-center text-danger py-4"><?= esc(lang('marketSegmentations.msg.msg_logs_error'), 'js') ?></td></tr>'
            );
        });
    });

    // Delete record
    $(".tableMarketSegmentations").on("click", ".btn-delete", function () {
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
                    url: `<?= base_url('admin/market-segmentations') ?>/` + id,
                    method: 'DELETE'
                }).done(function () {
                    Toast.fire({
                        icon: 'success',
                        title: '<?= esc(lang('marketSegmentations.msg.msg_delete'), 'js') ?>'
                    });
                    tableMarketSegmentations.ajax.reload();
                }).fail(function (error) {
                    var errorMsg = error.responseJSON && error.responseJSON.messages
                        ? error.responseJSON.messages.error
                        : '<?= esc(lang('marketSegmentations.msg.msg_get_fail'), 'js') ?>';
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