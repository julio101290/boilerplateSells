<?= $this->extend('julio101290\boilerplate\Views\layout\index') ?>

<?= $this->section('content') ?>

<style>
    .crd-topbar {
        background: #a60d1e;
        color: #fff;
        border-radius: 10px;
        padding: 12px 18px;
        margin-bottom: 18px;
        font-size: 0.92rem;
    }
    .crd-topbar a { color: rgba(255,255,255,.85); text-decoration: none; }
    .crd-topbar a:hover { color: #fff; text-decoration: underline; }
    .crd-card {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 10px;
        padding: 22px 26px;
        margin-bottom: 18px;
    }
    .btn-crm-red { background: #a60d1e; border-color: #a60d1e; color: #fff; }
    .btn-crm-red:hover { background: #890a18; border-color: #890a18; color: #fff; }
    .crd-offer-box {
        background: #f2d7d9;
        color: #3d1217;
        border-radius: 8px;
        padding: 12px 16px;
        font-weight: 500;
        font-size: 0.95rem;
    }
    .crd-invoice-main {
        max-height: 440px;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        cursor: zoom-in;
        background: #fafafa;
    }
    .crd-thumb {
        width: 56px;
        height: 56px;
        object-fit: cover;
        border-radius: 6px;
        border: 2px solid transparent;
        cursor: pointer;
        margin: 4px;
    }
    .crd-thumb.active { border-color: #a60d1e; }
    .crd-entity-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 8px;
        border-bottom: 1px solid #f0f0f0;
        color: #212529;
        border-radius: 6px;
    }
    .crd-entity-box:hover { background: #f8f9fa; text-decoration: none; color: #a60d1e; }
    .crd-avatar { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 1px solid #dee2e6; }
    .crd-initials { width: 38px; height: 38px; border-radius: 50%; background: #a60d1e; color: #fff; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; font-size: .85rem; }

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

<!-- Breadcrumb Bar -->
<div class="crd-topbar d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <a href="<?= base_url('admin/competitor-records') ?>">
            <i class="fas fa-chevron-left mr-2"></i><?= lang('competitorRecords.title') ?>
        </a>
        <span class="mx-2">/</span>
        <strong><?= esc(lang('competitorRecords.detailTitlePrefix') . ': ' . ($record['product_name'] ?? '')) ?></strong>
    </div>
    <button type="button" class="btn btn-light btn-xs mt-2 mt-sm-0" id="btnOpenDetailLogs" data-toggle="modal" data-target="#modalDetailLogs">
        <i class="fas fa-history mr-1 text-danger"></i><?= lang('competitorRecords.viewLogs') ?>
    </button>
</div>

<!-- Main Detail Card -->
<div class="crd-card">
    <div class="row">
        <div class="col-md-5 mb-4 mb-md-0">
            <h3 class="font-weight-bold mb-1"><?= esc($record['product_name'] ?? '-') ?></h3>
            <div class="text-muted mb-4"><?= esc($record['formatted_date']) ?></div>

            <div class="d-flex justify-content-between align-items-center py-2 mb-3 border-bottom">
                <span class="text-muted"><?= lang('competitorRecords.fields.price') ?></span>
                <strong class="h6 mb-0 font-weight-bold"><?= esc($record['price_display']) ?></strong>
            </div>

            <?php if (!empty($record['our_offer'])) : ?>
                <div class="crd-offer-box mb-3">
                    <?= esc($record['our_offer']) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($record['notes'])) : ?>
                <div class="text-muted small mb-3">
                    <i class="far fa-sticky-note mr-1"></i><?= nl2br(esc($record['notes'])) ?>
                </div>
            <?php endif; ?>

            <div class="small text-muted mb-3">
                <?= lang('competitorRecords.fields.itemsCount') ?>: <strong><?= (int) ($record['items_count'] ?? 0) ?></strong>
            </div>

            <form id="formUploadInvoice" enctype="multipart/form-data" class="mt-4">
                <input type="file" name="images[]" id="detailInvoiceInput" class="d-none" accept="image/*,.pdf" multiple>
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="$('#detailInvoiceInput').click();">
                    <i class="fas fa-upload mr-1"></i><?= lang('competitorRecords.addInvoiceImage') ?>
                </button>
            </form>
        </div>

        <div class="col-md-7 text-center">
            <?php if (!empty($images)) : ?>
                <?php $first = $images[0]; ?>
                <div id="mainInvoicePreviewBox">
                    <?php if ($first['mime_type'] === 'application/pdf') : ?>
                        <div class="border rounded p-5 bg-light">
                            <i class="far fa-file-pdf fa-3x text-danger mb-2"></i>
                            <div class="mb-2 font-weight-bold"><?= esc($first['original_name']) ?></div>
                            <a href="<?= esc($first['url']) ?>" target="_blank" class="btn btn-crm-red btn-sm">
                                <?= lang('competitorRecords.openPdf') ?>
                            </a>
                        </div>
                    <?php else : ?>
                        <img
                            id="mainInvoiceImg"
                            src="<?= esc($first['url']) ?>"
                            alt="<?= esc($first['original_name']) ?>"
                            class="crd-invoice-main js-crd-zoom"
                        >
                    <?php endif; ?>
                </div>

                <?php if (count($images) > 1) : ?>
                    <div class="mt-3 d-flex justify-content-center flex-wrap">
                        <?php foreach ($images as $idx => $img) : ?>
                            <?php if ($img['mime_type'] === 'application/pdf') : ?>
                                <a href="<?= esc($img['url']) ?>" target="_blank" class="badge badge-danger p-2 m-1 align-self-center">
                                    <i class="far fa-file-pdf mr-1"></i><?= esc($img['original_name']) ?>
                                </a>
                            <?php else : ?>
                                <img
                                    src="<?= esc($img['url']) ?>"
                                    alt="<?= esc($img['original_name']) ?>"
                                    class="crd-thumb <?= $idx === 0 ? 'active' : '' ?> js-switch-invoice"
                                >
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <div class="border rounded bg-light text-muted py-5 px-3">
                    <i class="fas fa-file-invoice fa-3x mb-2 d-block" style="opacity:.4;"></i>
                    <div class="mb-2"><?= lang('competitorRecords.noInvoiceImage') ?></div>
                    <button type="button" class="btn btn-crm-red btn-sm" onclick="$('#detailInvoiceInput').click();">
                        <i class="fas fa-plus mr-1"></i><?= lang('competitorRecords.addInvoiceImage') ?>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Bottom Meta Card: User / Client / Provider -->
<div class="crd-card py-3">
    <div class="row">
        <div class="col-md-4 mb-2 mb-md-0">
            <div class="crd-entity-box" style="cursor:default;">
                <div class="d-flex align-items-center">
                    <?php if (!empty($userInfo['avatar_url'])) : ?>
                        <img src="<?= esc($userInfo['avatar_url']) ?>" alt="<?= esc($userInfo['full_name']) ?>" class="crd-avatar mr-3">
                    <?php else : ?>
                        <span class="crd-initials mr-3">
                            <?= esc(strtoupper(substr($userInfo['full_name'] ?: $userInfo['username'], 0, 2))) ?>
                        </span>
                    <?php endif; ?>
                    <div>
                        <small class="text-danger font-weight-bold text-uppercase d-block"><?= lang('competitorRecords.fields.user') ?></small>
                        <strong><?= esc($userInfo['full_name']) ?></strong>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-2 mb-md-0">
            <a href="<?= base_url('admin/prospects/show/' . (int) $record['prospect_id']) ?>" class="crd-entity-box">
                <div>
                    <small class="text-danger font-weight-bold text-uppercase d-block"><?= lang('competitorRecords.fields.client') ?></small>
                    <strong class="text-uppercase"><?= esc($record['business_name'] ?? '-') ?></strong>
                </div>
                <i class="fas fa-chevron-right text-muted small"></i>
            </a>
        </div>
        <div class="col-md-4">
            <div class="crd-entity-box" style="cursor:default;">
                <div>
                    <small class="text-danger font-weight-bold text-uppercase d-block"><?= lang('competitorRecords.fields.provider') ?></small>
                    <strong><?= esc($record['provider_name'] ?? '-') ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="text-right mb-3">
    <a href="<?= base_url('admin/competitor-records') ?>" class="btn btn-crm-red btn-sm px-4">
        <?= lang('competitorRecords.back') ?>
    </a>
</div>

<!-- Modal: Bitácora / Modification Logs -->
<div class="modal fade" id="modalDetailLogs" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-history mr-1"></i><?= lang('competitorRecords.logsTitle') ?>
                    <span class="badge badge-light border ml-2">
                        #<?= (int) $record['id'] ?> · <?= esc($record['product_name'] ?? '') ?> (<?= esc($record['provider_name'] ?? '') ?>)
                    </span>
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
                        <tbody id="detailLogsBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal"><?= lang('boilerplate.global.close') ?></button>
            </div>
        </div>
    </div>
</div>

<!-- Lightbox Zoom Modal -->
<div class="modal fade" id="crdZoomModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0 py-2">
                <a id="crdDownloadLink" href="#" target="_blank" class="btn btn-outline-light btn-xs">
                    <i class="fas fa-external-link-alt mr-1"></i><?= lang('competitorRecords.openFullSize') ?>
                </a>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body text-center pt-0">
                <img id="crdZoomImg" src="" class="img-fluid rounded" style="max-height:82vh;">
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
(function () {
    const RECORD_ID  = <?= (int) $record['id'] ?>;
    const UPLOAD_URL = '<?= base_url('admin/competitor-records/upload-images/' . (int) $record['id']) ?>';
    const LOGS_URL   = '<?= base_url('admin/competitor-records/getLogs') ?>';
    const L = {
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

    function escHtml(v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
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

    function disposePopovers() {
        $('#detailLogsBody [data-toggle="user-popover"]').popover('dispose');
        $('.user-hover-popover').remove();
    }

    $('#modalDetailLogs').on('hide.bs.modal', disposePopovers);

    $('#btnOpenDetailLogs').on('click', function () {
        disposePopovers();
        $('#detailLogsBody').html(`<tr><td colspan="4" class="text-center py-4"><i class="fas fa-spinner fa-spin mr-1"></i>${escHtml(L.loadingLogs)}</td></tr>`);

        $.post(LOGS_URL, { id: RECORD_ID }, function (res) {
            if (!res.data || !res.data.length) {
                $('#detailLogsBody').html(`<tr><td colspan="4" class="text-center text-muted py-4">${escHtml(L.noLogs)}</td></tr>`);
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

            $('#detailLogsBody').html(rows);
            $('#detailLogsBody [data-toggle="user-popover"]').popover({
                html: true, sanitize: false, trigger: 'hover', placement: 'right', boundary: 'window', container: 'body',
                template: '<div class="popover user-hover-popover shadow"><div class="arrow"></div><div class="popover-body p-0"></div></div>'
            });
        }, 'json').fail(() => {
            $('#detailLogsBody').html(`<tr><td colspan="4" class="text-center text-danger py-4">${escHtml(L.logsError)}</td></tr>`);
        });
    });

    $(document).on('click', '.js-switch-invoice', function () {
        $('.js-switch-invoice').removeClass('active');
        $(this).addClass('active');
        $('#mainInvoiceImg').attr('src', $(this).attr('src'));
    });

    $(document).on('click', '.js-crd-zoom', function () {
        const src = $(this).attr('src');
        $('#crdZoomImg').attr('src', src);
        $('#crdDownloadLink').attr('href', src);
        $('#crdZoomModal').modal('show');
    });

    $('#detailInvoiceInput').on('change', function () {
        if (!this.files || !this.files.length) return;
        const formData = new FormData(document.getElementById('formUploadInvoice'));

        $.ajax({
            url: UPLOAD_URL,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(res => {
            if (res.status === 'success') {
                Toast.fire({ icon: 'success', title: res.message });
                setTimeout(() => window.location.reload(), 600);
            } else {
                Toast.fire({ icon: 'error', title: res.message });
            }
        }).fail(() => {
            Toast.fire({ icon: 'error', title: '<?= esc(lang('competitorRecords.msg.save_error'), 'js') ?>' });
        });
    });
})();
</script>
<?= $this->endSection() ?>