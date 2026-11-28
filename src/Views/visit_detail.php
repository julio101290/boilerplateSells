<?= $this->extend('julio101290\boilerplate\Views\layout\index') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    .vd-card { background: #fff; border: 1px solid #e9ecef; border-radius: 10px; padding: 18px 22px; margin-bottom: 16px; }
    .btn-crm-red { background: #a60d1e; border-color: #a60d1e; color: #fff; }
    .btn-crm-red:hover { background: #890a18; border-color: #890a18; color: #fff; }
    .vd-entity-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 12px;
        border-bottom: 1px solid #f0f0f0;
        color: #212529;
        border-radius: 8px;
        transition: background .15s;
    }
    .vd-entity-link:hover { background: #f8f9fa; color: #a60d1e; text-decoration: none; }
    .vd-comment-box {
        background: #f2d7d9;
        color: #4a151b;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: .92rem;
    }
    .vd-carousel-img {
        width: 100%;
        height: 310px;
        object-fit: cover;
        border-radius: 10px;
        cursor: pointer;
    }
    .vd-file-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fdecee;
        color: #a60d1e;
        border-radius: 14px;
        padding: 3px 10px;
        font-size: .78rem;
        font-weight: 600;
        margin: 4px 4px 0 0;
        cursor: pointer;
    }
    .vd-file-chip:hover { background: #f8d0d5; }
    .vd-prox-lg { width: 48px; height: 48px; border-radius: 10px; flex-shrink: 0; }
    .vis-prox-green  { background: #2d5a36; }
    .vis-prox-yellow { background: #f5e6a3; }
    .vis-prox-red    { background: #f27474; }
    .vis-prox-dark   { background: #141414; }
    #visitDetailMap { height: 240px; border-radius: 8px; border: 1px solid #dee2e6; }
    .vd-user-avatar { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 1px solid #dee2e6; }
    .vd-user-initials { width: 38px; height: 38px; border-radius: 50%; background: #a60d1e; color: #fff; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; font-size: .85rem; }
</style>

<!-- Header Card -->
<div class="vd-card">
    <small class="text-danger font-weight-bold text-uppercase d-block mb-1">
        <?= esc($visit['formatted_date']) ?>
    </small>
    <h4 class="mb-0 font-weight-bold"><?= esc($visit['visit_type_title']) ?></h4>
</div>

<!-- Client / Project / User Card -->
<div class="vd-card">
    <div class="row">
        <div class="col-md-4 mb-2 mb-md-0">
            <h6 class="font-weight-bold mb-2"><?= lang('visits.detail.client') ?></h6>
            <a href="<?= base_url('admin/prospects/show/' . (int) $visit['prospect_id']) ?>" class="vd-entity-link">
                <div class="d-flex align-items-center">
                    <div class="rounded mr-3" style="width:36px;height:36px;background:#f5e6a3;flex-shrink:0;"></div>
                    <strong class="small text-uppercase"><?= esc($visit['business_name']) ?></strong>
                </div>
                <i class="fas fa-chevron-right text-muted small"></i>
            </a>
        </div>
        <div class="col-md-4 mb-2 mb-md-0">
            <h6 class="font-weight-bold mb-2"><?= lang('visits.detail.project') ?></h6>
            <a href="<?= base_url('admin/prospects/show/' . (int) $visit['prospect_id']) ?>" class="vd-entity-link">
                <div class="d-flex align-items-center">
                    <span class="badge badge-light border mr-3 p-2 text-danger"><i class="fas fa-hard-hat"></i></span>
                    <strong class="small text-uppercase"><?= esc($visit['project_title']) ?></strong>
                </div>
                <i class="fas fa-chevron-right text-muted small"></i>
            </a>
        </div>
        <div class="col-md-4">
            <h6 class="font-weight-bold mb-2"><?= lang('visits.detail.user') ?></h6>
            <div class="vd-entity-link" style="cursor:default;">
                <div class="d-flex align-items-center">
                    <?php if (!empty($userInfo['avatar_url'])) : ?>
                        <img src="<?= esc($userInfo['avatar_url']) ?>" alt="<?= esc($userInfo['full_name']) ?>" class="vd-user-avatar mr-3">
                    <?php else : ?>
                        <span class="vd-user-initials mr-3">
                            <?= esc(strtoupper(substr($userInfo['full_name'] ?: $userInfo['username'], 0, 2))) ?>
                        </span>
                    <?php endif; ?>
                    <div>
                        <strong class="small d-block"><?= esc($userInfo['full_name']) ?></strong>
                        <small class="text-muted"><?= esc($userInfo['email'] ?: ('@' . $userInfo['username'])) ?></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Comments & Images Carousel Card -->
<div class="vd-card">
    <div class="row">
        <div class="col-md-7 mb-3 mb-md-0">
            <div class="vd-comment-box">
                <i class="fas fa-pencil-alt mr-2"></i>
                <?= !empty($visit['comments']) ? nl2br(esc($visit['comments'])) : '<em class="text-muted">' . esc(lang('visits.detail.noComments')) . '</em>' ?>
            </div>
        </div>
        <div class="col-md-5">
            <?php if (!empty($images)) : ?>
                <div id="visitImagesCarousel" class="carousel slide" data-ride="carousel" data-interval="false">
                    <div class="carousel-inner rounded">
                        <?php foreach ($images as $idx => $img) : ?>
                            <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                                <img src="<?= esc($img['url']) ?>" alt="<?= esc($img['original_name']) ?>" class="vd-carousel-img js-vd-lightbox">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($images) > 1) : ?>
                        <a class="carousel-control-prev" href="#visitImagesCarousel" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        </a>
                        <a class="carousel-control-next" href="#visitImagesCarousel" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        </a>
                    <?php endif; ?>
                </div>
                <div class="mt-2">
                    <?php foreach ($images as $idx => $img) : ?>
                        <span class="vd-file-chip js-slide-to" data-index="<?= $idx ?>">
                            <i class="far fa-image"></i><?= esc($img['original_name']) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="border rounded text-center text-muted py-5 bg-light">
                    <i class="far fa-images fa-2x mb-2 d-block"></i>
                    <small><?= lang('visits.detail.noImages') ?></small>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Coordinates & Interactive Map Card -->
<div class="vd-card">
    <div class="row">
        <div class="col-md-5 mb-3 mb-md-0">
            <h5 class="font-weight-bold mb-3"><?= lang('visits.fields.coordinates') ?></h5>
            <div class="d-flex justify-content-between border-bottom py-2">
                <span class="text-muted"><?= lang('visits.detail.latitude') ?></span>
                <strong><?= !empty($visit['latitude']) ? esc($visit['latitude']) : '-' ?></strong>
            </div>
            <div class="d-flex justify-content-between border-bottom py-2 mb-3">
                <span class="text-muted"><?= lang('visits.detail.longitude') ?></span>
                <strong><?= !empty($visit['longitude']) ? esc($visit['longitude']) : '-' ?></strong>
            </div>

            <?php $hasCoords = !empty($visit['latitude']) && !empty($visit['longitude']); ?>
            <a
                href="<?= $hasCoords ? esc('https://www.google.com/maps?q=' . $visit['latitude'] . ',' . $visit['longitude']) : '#' ?>"
                target="_blank"
                class="btn btn-crm-red btn-block btn-sm mb-3 <?= $hasCoords ? '' : 'disabled' ?>"
            >
                <i class="fas fa-map-marker-alt mr-1"></i><?= lang('visits.detail.viewOnMaps') ?>
            </a>

            <div class="d-flex align-items-center">
                <div class="vd-prox-lg vis-prox-<?= esc($visit['proximity_color']) ?> mr-3"></div>
                <div>
                    <div class="h5 mb-0 font-weight-bold">
                        <?= $visit['distance_km'] !== null ? esc(number_format((float) $visit['distance_km'], 3, '.', '')) . ' km' : '—' ?>
                    </div>
                    <small class="text-muted"><?= lang('visits.detail.distanceToProject') ?></small>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <h5 class="font-weight-bold mb-2"><?= lang('visits.detail.address') ?></h5>
            <div id="visitDetailMap"></div>
        </div>
    </div>
</div>

<div class="text-right mb-3">
    <a href="<?= base_url('admin/visits') ?>" class="btn btn-crm-red btn-sm px-4">
        <?= lang('visits.back') ?>
    </a>
</div>

<!-- Lightbox Modal -->
<div class="modal fade" id="vdLightboxModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content bg-dark">
            <div class="modal-body text-center p-2">
                <img id="vdLightboxImg" src="" class="img-fluid rounded" style="max-height:82vh;">
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    const visitLat = <?= !empty($visit['latitude']) ? (float) $visit['latitude'] : 'null' ?>;
    const visitLng = <?= !empty($visit['longitude']) ? (float) $visit['longitude'] : 'null' ?>;
    const projLat  = <?= !empty($visit['project_lat']) ? (float) $visit['project_lat'] : 'null' ?>;
    const projLng  = <?= !empty($visit['project_lng']) ? (float) $visit['project_lng'] : 'null' ?>;

    const hasVisit = visitLat !== null && visitLng !== null;
    const map = L.map('visitDetailMap').setView(
        hasVisit ? [visitLat, visitLng] : [25.7905, -108.9859],
        hasVisit ? 15 : 5
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const bounds = [];
    if (hasVisit) {
        L.marker([visitLat, visitLng])
            .addTo(map)
            .bindPopup('<strong><?= esc($visit['visit_type_title'], 'js') ?></strong><br><?= esc($visit['business_name'], 'js') ?>')
            .openPopup();
        bounds.push([visitLat, visitLng]);
    }
    if (projLat !== null && projLng !== null) {
        L.circleMarker([projLat, projLng], { radius: 8, color: '#1565c0', fillColor: '#1565c0', fillOpacity: 0.5 })
            .addTo(map)
            .bindPopup('<strong><?= esc(lang('visits.detail.project'), 'js') ?>:</strong> <?= esc($visit['project_title'], 'js') ?>');
        bounds.push([projLat, projLng]);
    }
    if (bounds.length === 2) {
        map.fitBounds(bounds, { padding: [35, 35], maxZoom: 16 });
    }

    $('.js-slide-to').on('click', function () {
        $('#visitImagesCarousel').carousel(Number($(this).data('index')));
    });

    $(document).on('click', '.js-vd-lightbox', function () {
        $('#vdLightboxImg').attr('src', $(this).attr('src'));
        $('#vdLightboxModal').modal('show');
    });
})();
</script>
<?= $this->endSection() ?>