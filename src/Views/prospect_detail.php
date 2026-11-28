<?= $this->extend('julio101290\boilerplate\Views\layout\index') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    .crm-card { background: #fff; border: 1px solid #e9ecef; border-radius: 10px; padding: 18px 20px; margin-bottom: 16px; }
    .btn-crm-red { background: #a60d1e; border-color: #a60d1e; color: #fff; }
    .btn-crm-red:hover { background: #890a18; border-color: #890a18; color: #fff; }
    .crm-soft-pink { background: #f2d7d9; color: #5c1a22; border-radius: 8px; padding: 8px 14px; font-weight: 600; font-size: .88rem; }
    .crm-alert-soft { background: #fdecee; color: #a60d1e; border: 1px solid #f5c2c7; border-radius: 8px; padding: 10px 14px; font-size: .88rem; }
    .crm-contact-circle { width: 34px; height: 34px; border-radius: 50%; background: #fdecee; color: #a60d1e; display: inline-flex; align-items: center; justify-content: center; margin-left: 6px; }
    .crm-contact-circle:hover { background: #a60d1e; color: #fff; text-decoration: none; }
    .crm-dropzone { border: 1.5px dashed #ced4da; border-radius: 8px; padding: 22px; text-align: center; cursor: pointer; background: #fafafa; }
    .crm-dropzone:hover { border-color: #a60d1e; background: #fff5f6; }
    .crm-file-bar {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f1f3f5;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 10px 14px;
        cursor: pointer;
        color: #6c757d;
    }
    .crm-file-bar:hover { border-color: #a60d1e; background: #fff5f6; }
    .crm-thumb { width: 52px; height: 52px; object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6; cursor: pointer; margin: 2px; }
    #prospectMap { height: 240px; border-radius: 8px; border: 1px solid #dee2e6; }
    .crm-pill-light {
        border: 1px solid #d4d8dd;
        color: #343a40;
        background: #fff;
        border-radius: 20px;
        padding: 5px 16px;
        font-size: .85rem;
        margin: 0 6px 6px 0;
        cursor: pointer;
        transition: all .15s;
    }
    .crm-pill-light:hover { border-color: #a60d1e; color: #a60d1e; }
    .crm-pill-light.active { background: #a60d1e; color: #fff; border-color: #a60d1e; font-weight: 600; }
    .crm-clickable-row { cursor: pointer; }
    .crm-clickable-row:hover { background-color: #fafbfc; }
    .crm-quick-provider-box {
        background: #fff5f6;
        border: 1px solid #f5c2c7;
        border-radius: 8px;
        padding: 12px 14px;
        margin-top: 10px;
    }
</style>

<!-- Header Summary Card -->
<div class="crm-card">
    <div class="row align-items-center">
        <div class="col-md-7">
            <div class="d-flex align-items-center mb-2">
                <div class="rounded bg-secondary mr-3 d-flex align-items-center justify-content-center text-white font-weight-bold" style="width:54px;height:54px;font-size:1.3rem;" id="detailInitial">P</div>
                <div>
                    <small class="text-danger font-weight-bold text-uppercase" id="detailTypeBadge"></small>
                    <h4 class="mb-0 font-weight-bold" id="detailBusinessName">...</h4>
                    <small class="text-muted" id="detailBranchName"></small>
                </div>
            </div>
            <div class="crm-soft-pink d-inline-block mt-1" id="detailSegmentBadge"></div>
        </div>
        <div class="col-md-5 text-md-right mt-3 mt-md-0">
            <div class="crm-soft-pink mb-2 text-left text-md-center">
                <i class="far fa-calendar-alt mr-1"></i>
                <?= lang('prospects.fields.deadline_date') ?>: <span id="detailDeadline">-</span>
            </div>
            <button type="button" class="btn btn-outline-secondary btn-sm mr-1" data-toggle="modal" data-target="#modalEditProspect">
                <i class="fas fa-edit mr-1"></i><?= lang('prospects.edit') ?>
            </button>
            <button type="button" class="btn btn-crm-red btn-sm" id="btnOpenConvert" data-toggle="modal" data-target="#modalConvertCustomer">
                <i class="fas fa-sync-alt mr-1"></i><?= lang('prospects.convertToCustomer') ?>
            </button>
            <span class="badge badge-success p-2 d-none" id="badgeAlreadyCustomer">
                <i class="fas fa-check-circle mr-1"></i><?= lang('prospects.alreadyCustomer') ?> <span id="linkedCustomerId"></span>
            </span>
        </div>
    </div>
</div>

<!-- Quick Action Buttons -->
<div class="mb-3">
    <button type="button" class="btn btn-crm-red btn-sm mr-2" data-toggle="modal" data-target="#modalAddProject">
        <i class="fas fa-plus mr-1"></i><?= lang('prospects.addProject') ?>
    </button>
    <button type="button" class="btn btn-outline-secondary btn-sm" id="btnOpenAddVisit">
        <i class="fas fa-plus mr-1"></i><?= lang('prospects.addVisit') ?>
    </button>
</div>

<!-- Assigned User & Contact Card -->
<div class="crm-card">
    <div class="row align-items-center">
        <div class="col-md-6 border-right">
            <small class="text-danger font-weight-bold text-uppercase"><?= lang('prospects.fields.assigned_user') ?></small>
            <div class="font-weight-bold" id="detailAssignedUser">-</div>
        </div>
        <div class="col-md-6 d-flex justify-content-between align-items-center mt-2 mt-md-0">
            <div>
                <div class="font-weight-bold" id="detailContactName">-</div>
                <small class="text-muted"><?= lang('prospects.contactSection') ?> · <span id="detailContactPhone"></span></small>
            </div>
            <div>
                <a href="#" id="linkContactEmail" class="crm-contact-circle d-none"><i class="far fa-envelope"></i></a>
                <a href="#" id="linkContactPhone" class="crm-contact-circle d-none"><i class="fas fa-phone"></i></a>
                <a href="#" id="linkContactWa" target="_blank" class="crm-contact-circle d-none"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Projects Card -->
<div class="crm-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 font-weight-bold"><?= lang('prospects.kpis.projects') ?></h5>
        <input type="text" id="searchProjects" class="form-control form-control-sm bg-light" style="max-width:220px;" placeholder="<?= lang('prospects.filters.search') ?>">
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="text-muted small text-uppercase">
                <tr>
                    <th style="width:32px;"><i class="fas fa-map-pin text-danger"></i></th>
                    <th><?= lang('prospects.fields.title') ?></th>
                    <th>m³ / Bloques</th>
                    <th><?= lang('prospects.fields.images') ?></th>
                    <th class="text-center"><?= lang('prospects.fields.visits_count') ?></th>
                    <th class="text-center"><?= lang('prospects.fields.week_visits') ?></th>
                </tr>
            </thead>
            <tbody id="detailProjectsBody"></tbody>
        </table>
    </div>
</div>

<!-- Visits Card -->
<div class="crm-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 font-weight-bold"><?= lang('prospects.kpis.visits') ?></h5>
        <input type="text" id="searchVisits" class="form-control form-control-sm bg-light" style="max-width:220px;" placeholder="<?= lang('prospects.filters.search') ?>">
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="text-muted small text-uppercase">
                <tr>
                    <th style="width:32px;"><i class="fas fa-map-pin text-danger"></i></th>
                    <th><?= lang('prospects.fields.status') ?></th>
                    <th><?= lang('prospects.fields.project') ?></th>
                    <th><?= lang('prospects.fields.visit_date') ?></th>
                    <th><?= lang('prospects.fields.distance_km') ?></th>
                    <th><?= lang('prospects.fields.comments') ?></th>
                    <th><?= lang('prospects.fields.images') ?></th>
                </tr>
            </thead>
            <tbody id="detailVisitsBody"></tbody>
        </table>
    </div>
</div>

<!-- Competitor Products Card -->
<div class="crm-card">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <h5 class="mb-2 mb-sm-0 font-weight-bold"><?= lang('prospects.kpis.competitorProducts') ?></h5>
        <div class="d-flex align-items-center" style="gap:8px;">
            <input type="text" id="searchCompetitors" class="form-control form-control-sm bg-light" style="max-width:200px;" placeholder="<?= lang('prospects.filters.search') ?>">
            <button type="button" class="btn btn-crm-red btn-sm text-nowrap px-3" id="btnOpenAddCompetitor">
                <i class="fas fa-plus mr-1"></i><?= lang('prospects.addShort') ?>
            </button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="text-muted small text-uppercase">
                <tr>
                    <th><?= lang('prospects.fields.record_date') ?></th>
                    <th><?= lang('prospects.fields.supplier_name') ?></th>
                    <th><?= lang('prospects.fields.product') ?></th>
                    <th class="text-right"><?= lang('prospects.fields.price') ?></th>
                    <th class="text-center"><?= lang('prospects.fields.items_count') ?></th>
                    <th><?= lang('prospects.fields.user') ?></th>
                </tr>
            </thead>
            <tbody id="detailCompetitorsBody"></tbody>
        </table>
    </div>
</div>

<!-- Coordinates & Interactive Map Card -->
<div class="crm-card">
    <div class="row">
        <div class="col-md-5 mb-3 mb-md-0">
            <h5 class="font-weight-bold mb-3"><?= lang('prospects.fields.coordinates') ?></h5>
            <div class="d-flex justify-content-between border-bottom py-2">
                <span class="text-muted"><?= lang('prospects.fields.latitude') ?></span>
                <strong id="detailLat">-</strong>
            </div>
            <div class="d-flex justify-content-between border-bottom py-2 mb-3">
                <span class="text-muted"><?= lang('prospects.fields.longitude') ?></span>
                <strong id="detailLng">-</strong>
            </div>
            <a href="#" target="_blank" id="btnGoogleMaps" class="btn btn-crm-red btn-block btn-sm disabled">
                <i class="fas fa-map-marker-alt mr-1"></i><?= lang('prospects.viewOnMaps') ?>
            </a>
        </div>
        <div class="col-md-7">
            <h5 class="font-weight-bold mb-2"><?= lang('prospects.fields.address') ?></h5>
            <div id="prospectMap"></div>
        </div>
    </div>
</div>

<!-- Footer Audit + Back -->
<div class="crm-card d-flex justify-content-between align-items-center">
    <div>
        <small class="text-danger font-weight-bold text-uppercase" id="detailCreatedAt"></small>
        <div class="font-weight-bold" id="detailFooterUser">-</div>
    </div>
    <a href="<?= base_url('admin/prospects') ?>" class="btn btn-crm-red btn-sm px-4">
        <?= lang('prospects.back') ?>
    </a>
</div>

<!-- Modal: Add Project (with GPS & Multiple Images) -->
<div class="modal fade" id="modalAddProject" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold"><?= lang('prospects.addProject') ?></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formProject" enctype="multipart/form-data">
                <input type="hidden" name="prospect_id" value="<?= esc($prospectId) ?>">
                <input type="hidden" name="latitude" id="projLat">
                <input type="hidden" name="longitude" id="projLng">
                <div class="modal-body">
                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.title') ?></label>
                            <small class="text-muted"><?= lang('prospects.required') ?></small>
                        </div>
                        <input type="text" name="title" class="form-control bg-light" required>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold"><?= lang('prospects.fields.potential_m3') ?></label>
                        <input type="number" step="0.01" name="potential_m3" class="form-control bg-light">
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold"><?= lang('prospects.fields.potential_blocks') ?></label>
                        <input type="number" name="potential_blocks" class="form-control bg-light">
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch mb-2">
                            <input type="checkbox" class="custom-control-input" id="switchProjLocation">
                            <label class="custom-control-label font-weight-bold small" for="switchProjLocation">
                                <?= lang('prospects.shareLocation') ?>
                            </label>
                        </div>
                        <div id="projLocAlert" class="crm-alert-soft">
                            <i class="fas fa-map-marker-alt mr-1"></i><?= lang('prospects.locationWarning') ?>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold"><?= lang('prospects.fields.images') ?></label>
                        <div class="crm-dropzone" onclick="$('#projImagesInput').click();">
                            <i class="far fa-images fa-2x text-danger mb-2"></i>
                            <div class="small text-muted"><?= lang('prospects.uploadImages') ?></div>
                        </div>
                        <input type="file" name="images[]" id="projImagesInput" class="d-none" accept="image/*" multiple>
                        <div id="projImagesPreview" class="mt-2 d-flex flex-wrap"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal"><?= lang('boilerplate.global.close') ?></button>
                    <button type="submit" class="btn btn-crm-red btn-sm" id="btnSaveProject"><?= lang('boilerplate.global.save') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Visit (with GPS & Multiple Images) -->
<div class="modal fade" id="modalAddVisit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold"><?= lang('prospects.addVisit') ?></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formVisit" enctype="multipart/form-data">
                <input type="hidden" name="prospect_id" value="<?= esc($prospectId) ?>">
                <input type="hidden" name="latitude" id="visitLat">
                <input type="hidden" name="longitude" id="visitLng">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.project') ?></label>
                            <select name="project_id" id="visitProjectId" class="form-control bg-light" required></select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.visit_type') ?></label>
                            <select name="visit_type" class="form-control bg-light" required>
                                <option value="followup"><?= lang('prospects.visitTypes.followup') ?></option>
                                <option value="supply"><?= lang('prospects.visitTypes.supply') ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.visit_date') ?></label>
                            <input type="datetime-local" name="visit_date" id="visitDateInput" class="form-control bg-light" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.status') ?></label>
                            <select name="visit_status" class="form-control bg-light">
                                <option value="completed"><?= lang('prospects.visitStatus.completed') ?></option>
                                <option value="scheduled"><?= lang('prospects.visitStatus.scheduled') ?></option>
                                <option value="cancelled"><?= lang('prospects.visitStatus.cancelled') ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold"><?= lang('prospects.fields.comments') ?></label>
                        <textarea name="comments" rows="3" class="form-control bg-light"></textarea>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch mb-2">
                            <input type="checkbox" class="custom-control-input" id="switchVisitLocation">
                            <label class="custom-control-label font-weight-bold small" for="switchVisitLocation">
                                <?= lang('prospects.shareLocation') ?>
                            </label>
                        </div>
                        <div id="visitLocAlert" class="crm-alert-soft">
                            <i class="fas fa-map-marker-alt mr-1"></i><?= lang('prospects.locationWarning') ?>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold"><?= lang('prospects.fields.images') ?></label>
                        <div class="crm-dropzone" onclick="$('#visitImagesInput').click();">
                            <i class="far fa-images fa-2x text-danger mb-2"></i>
                            <div class="small text-muted"><?= lang('prospects.uploadImages') ?></div>
                        </div>
                        <input type="file" name="images[]" id="visitImagesInput" class="d-none" accept="image/*" multiple>
                        <div id="visitImagesPreview" class="mt-2 d-flex flex-wrap"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal"><?= lang('boilerplate.global.close') ?></button>
                    <button type="submit" class="btn btn-crm-red btn-sm" id="btnSaveVisit"><?= lang('boilerplate.global.save') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Competitor Product (linked to CompetitorCompanies, CompetitorProducts & Invoice File) -->
<div class="modal fade" id="modalAddCompetitor" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-0 pb-2">
                <h5 class="modal-title w-100 text-center font-weight-bold"><?= lang('prospects.addCompetitor') ?></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formCompetitor" enctype="multipart/form-data">
                <input type="hidden" name="prospect_id" value="<?= esc($prospectId) ?>">
                <input type="hidden" name="competitor_product_id" id="compProductId" value="0">

                <div class="modal-body pt-2">
                    <!-- Proveedor (CompetitorCompaniesModel) + Quick Add -->
                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.supplier_name') ?></label>
                            <small class="text-muted"><?= lang('prospects.required') ?></small>
                        </div>
                        <select name="competitor_company_id" id="compCompanySelect" class="form-control bg-light" required>
                            <option value=""><?= lang('prospects.chooseSomething') ?></option>
                            <?php foreach ($competitorCompanies as $cc) : ?>
                                <option value="<?= esc($cc['id']) ?>"><?= esc($cc['title']) ?></option>
                            <?php endforeach; ?>
                        </select>

                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-crm-red btn-sm px-4" id="btnToggleQuickProvider">
                                <i class="fas fa-plus mr-1"></i><?= lang('prospects.addProvider') ?>
                            </button>
                        </div>

                        <!-- Inline quick add provider form -->
                        <div id="quickProviderBox" class="crm-quick-provider-box d-none">
                            <label class="small font-weight-bold mb-1"><?= lang('prospects.newProviderName') ?></label>
                            <div class="input-group input-group-sm">
                                <input type="text" id="quickProviderTitle" maxlength="255" class="form-control" placeholder="<?= lang('prospects.providerNamePlaceholder') ?>">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-crm-red" id="btnSaveQuickProvider"><?= lang('boilerplate.global.save') ?></button>
                                    <button type="button" class="btn btn-outline-secondary" id="btnCancelQuickProvider">&times;</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tipo de Producto (Pills from CompetitorProductsModel) -->
                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <label class="small font-weight-bold"><?= lang('prospects.productType') ?></label>
                            <small class="text-muted"><?= lang('prospects.required') ?></small>
                        </div>
                        <div id="compProductPills">
                            <?php foreach ($competitorProducts as $cp) : ?>
                                <button type="button" class="crm-pill-light js-select-comp-product" data-id="<?= esc($cp['id']) ?>">
                                    <?= esc($cp['description']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Precio, Detalle y N° Items -->
                    <div class="row">
                        <div class="col-md-5 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.price') ?></label>
                            <input type="number" step="0.01" min="0" name="price" class="form-control bg-light" placeholder="0.00" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.price_detail') ?></label>
                            <input type="text" name="price_detail" maxlength="120" class="form-control bg-light" placeholder="<?= lang('prospects.priceDetailPlaceholder') ?>">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.items_count') ?></label>
                            <input type="number" min="0" name="items_count" class="form-control bg-light" value="1" required>
                        </div>
                    </div>

                    <!-- Comentarios / Nuestra oferta -->
                    <div class="form-group">
                        <label class="small font-weight-bold"><?= lang('prospects.fields.comments') ?></label>
                        <textarea name="comments" rows="3" class="form-control bg-light" placeholder="<?= lang('prospects.commentsPlaceholder') ?>"></textarea>
                    </div>

                    <!-- Archivo de Referencia (Factura / Cotización) -->
                    <div class="form-group mb-0">
                        <label class="small font-weight-bold"><?= lang('prospects.referenceFile') ?></label>
                        <div class="crm-file-bar" onclick="$('#compFileInput').click();">
                            <i class="fas fa-file-upload text-muted"></i>
                            <span id="compFileLabel" class="small"><?= lang('prospects.chooseFile') ?></span>
                        </div>
                        <input type="file" name="images[]" id="compFileInput" class="d-none" accept="image/*,.pdf" multiple>
                        <div id="compFilesPreview" class="mt-2 d-flex flex-wrap"></div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 justify-content-start">
                    <button type="submit" class="btn btn-crm-red btn-sm px-4" id="btnSaveCompetitor"><?= lang('boilerplate.global.save') ?></button>
                    <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-dismiss="modal"><?= lang('boilerplate.global.close') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Convert Prospect to Customer (CustumersModel) -->
<div class="modal fade" id="modalConvertCustomer" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title"><i class="fas fa-user-check mr-2"></i><?= lang('prospects.convertToCustomer') ?></h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formConvert">
                <input type="hidden" name="prospect_id" value="<?= esc($prospectId) ?>">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.business_name') ?></label>
                            <input type="text" name="razonSocial" id="convRazonSocial" class="form-control" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.postal_code') ?> *</label>
                            <input type="number" name="codigoPostal" id="convCP" class="form-control" required>
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.tax_id') ?></label>
                            <input type="text" name="taxID" id="convTaxId" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.contact_name') ?></label>
                            <input type="text" name="firstname" id="convFirstname" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold">Apellidos / Lastname</label>
                            <input type="text" name="lastname" id="convLastname" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.contact_email') ?></label>
                            <input type="email" name="email" id="convEmail" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold"><?= lang('prospects.fields.address') ?></label>
                        <input type="text" name="direction" id="convDirection" class="form-control">
                    </div>
                    <div class="row">
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.fiscal_regime') ?></label>
                            <input type="text" name="regimenFiscal" class="form-control" placeholder="601">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.cfdi_use') ?></label>
                            <input type="text" name="usoCFDI" class="form-control" placeholder="G03">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.payment_form') ?></label>
                            <input type="text" name="formaPago" class="form-control" placeholder="03">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.payment_method') ?></label>
                            <input type="text" name="metodoPago" class="form-control" placeholder="PUE">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal"><?= lang('boilerplate.global.close') ?></button>
                    <button type="submit" class="btn btn-crm-red btn-sm" id="btnConfirmConvert">
                        <i class="fas fa-check mr-1"></i><?= lang('prospects.convertToCustomer') ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Prospect -->
<div class="modal fade" id="modalEditProspect" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold"><?= lang('prospects.edit') ?></h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="formEditProspect">
                <input type="hidden" name="id" value="<?= esc($prospectId) ?>">
                <input type="hidden" name="latitude" id="editLat">
                <input type="hidden" name="longitude" id="editLng">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.branch') ?></label>
                            <select name="branch_id" id="editBranchId" class="form-control" required>
                                <?php foreach ($branches as $b) : ?>
                                    <option value="<?= esc($b['id']) ?>"><?= esc($b['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.segment') ?></label>
                            <select name="market_segmentation_id" id="editSegmentId" class="form-control" required>
                                <?php foreach ($segments as $s) : ?>
                                    <option value="<?= esc($s['id']) ?>"><?= esc($s['description']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.channel') ?></label>
                            <select name="sales_channel_id" id="editChannelId" class="form-control" required>
                                <?php foreach ($channels as $c) : ?>
                                    <option value="<?= esc($c['id']) ?>"><?= esc($c['description']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.business_name') ?></label>
                            <input type="text" name="business_name" id="editBusinessName" class="form-control" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.deadline_date') ?></label>
                            <input type="date" name="deadline_date" id="editDeadline" class="form-control">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.contact_name') ?></label>
                            <input type="text" name="contact_name" id="editContactName" class="form-control" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.contact_email') ?></label>
                            <input type="email" name="contact_email" id="editContactEmail" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.contact_phone') ?></label>
                            <input type="text" name="contact_phone" id="editContactPhone" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.purchasing_name') ?></label>
                            <input type="text" name="purchasing_name" id="editPurchName" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.purchasing_email') ?></label>
                            <input type="email" name="purchasing_email" id="editPurchEmail" class="form-control">
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold"><?= lang('prospects.fields.purchasing_phone') ?></label>
                            <input type="text" name="purchasing_phone" id="editPurchPhone" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-dismiss="modal"><?= lang('boilerplate.global.close') ?></button>
                    <button type="submit" class="btn btn-crm-red btn-sm"><?= lang('boilerplate.global.save') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Lightbox Modal for Images -->
<div class="modal fade" id="modalImagePreview" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content bg-dark">
            <div class="modal-body text-center p-2">
                <img id="lightboxImg" src="" class="img-fluid rounded" style="max-height:80vh;">
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    const PROSPECT_ID          = <?= (int) $prospectId ?>;
    const BASE                 = '<?= base_url('admin/prospects') ?>';
    const VISITS_DETAIL_BASE   = '<?= base_url('admin/visits/show') ?>';
    const COMP_DETAIL_BASE     = '<?= base_url('admin/competitor-records/show') ?>';
    const MSG = {
        noProjects: '<?= esc(lang('prospects.msg.msg_no_projects'), 'js') ?>',
        projectRequired: '<?= esc(lang('prospects.msg.msg_project_required'), 'js') ?>',
        noCompetitors: '<?= esc(lang('prospects.msg.msg_no_competitors'), 'js') ?>',
        selectProvider: '<?= esc(lang('prospects.msg.msg_select_provider'), 'js') ?>',
        selectProduct: '<?= esc(lang('prospects.msg.msg_select_product'), 'js') ?>',
        providerRequired: '<?= esc(lang('prospects.msg.msg_provider_name_required'), 'js') ?>',
        chooseFile: '<?= esc(lang('prospects.chooseFile'), 'js') ?>',
        locationShared: '<?= esc(lang('prospects.locationShared'), 'js') ?>',
        locationWarning: '<?= esc(lang('prospects.locationWarning'), 'js') ?>',
        geoUnsupported: '<?= esc(lang('prospects.msg.msg_geo_unsupported'), 'js') ?>',
        geoError: '<?= esc(lang('prospects.msg.msg_geo_error'), 'js') ?>',
        prospectLabel: '<?= esc(lang('prospects.statusLabels.prospect'), 'js') ?>',
        customerLabel: '<?= esc(lang('prospects.statusLabels.customer'), 'js') ?>',
        activeLabel: '<?= esc(lang('prospects.statusLabels.active'), 'js') ?>',
        followup: '<?= esc(lang('prospects.visitTypes.followup'), 'js') ?>',
        supply: '<?= esc(lang('prospects.visitTypes.supply'), 'js') ?>'
    };

    let currentData = null;
    let mapInstance = null;
    let mapMarker = null;

    function escHtml(v) {
        if (v === null || v === undefined) return '';
        return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
    }

    function renderThumbs(images) {
        if (!images || !images.length) return '<span class="text-muted small">—</span>';
        return images.map(img => `<img src="${escHtml(img.url)}" title="${escHtml(img.original_name)}" class="crm-thumb js-lightbox">`).join('');
    }

    function initOrUpdateMap(lat, lng, label) {
        const hasCoords = lat !== null && lng !== null && lat !== '' && lng !== '';
        const targetLat = hasCoords ? Number(lat) : 25.7905;
        const targetLng = hasCoords ? Number(lng) : -108.9859;

        if (!mapInstance) {
            mapInstance = L.map('prospectMap').setView([targetLat, targetLng], hasCoords ? 15 : 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap'
            }).addTo(mapInstance);
        } else {
            mapInstance.setView([targetLat, targetLng], hasCoords ? 15 : 5);
        }

        if (mapMarker) {
            mapInstance.removeLayer(mapMarker);
            mapMarker = null;
        }
        if (hasCoords) {
            mapMarker = L.marker([targetLat, targetLng]).addTo(mapInstance).bindPopup(escHtml(label)).openPopup();
            $('#detailLat').text(Number(lat).toFixed(6));
            $('#detailLng').text(Number(lng).toFixed(6));
            $('#btnGoogleMaps').removeClass('disabled').attr('href', `https://www.google.com/maps?q=${lat},${lng}`);
        } else {
            $('#detailLat, #detailLng').text('-');
            $('#btnGoogleMaps').addClass('disabled').attr('href', '#');
        }
    }

    function loadDetail() {
        $.getJSON(BASE + '/detail-data/' + PROSPECT_ID, function (res) {
            if (res.status !== 'success') return;
            currentData = res;
            const p = res.prospect;

            $('#detailInitial').text((p.business_name || 'P').charAt(0).toUpperCase());
            $('#detailTypeBadge').text(p.status === 'customer' ? MSG.customerLabel : MSG.prospectLabel);
            $('#detailBusinessName').text(p.business_name);
            $('#detailBranchName').text(p.branch_name);
            $('#detailSegmentBadge').html(`<i class="fas fa-cog mr-1"></i>${escHtml(p.segment_name)} - ${MSG.activeLabel}`);
            $('#detailDeadline').text(p.deadline_date || '-');

            if (p.customer_id) {
                $('#btnOpenConvert').addClass('d-none');
                $('#badgeAlreadyCustomer').removeClass('d-none');
                $('#linkedCustomerId').text('#' + p.customer_id);
            } else {
                $('#btnOpenConvert').removeClass('d-none');
                $('#badgeAlreadyCustomer').addClass('d-none');
            }

            const assignedName = p.assigned_user ? (p.assigned_user.full_name || p.assigned_user.username) : '-';
            $('#detailAssignedUser, #detailFooterUser').text(assignedName);
            $('#detailContactName').text(p.contact_name || '-');
            $('#detailContactPhone').text(p.contact_phone || '');
            $('#detailCreatedAt').text(`${p.status === 'customer' ? MSG.customerLabel : MSG.prospectLabel} · ${p.created_at || ''}`);

            if (p.contact_email) $('#linkContactEmail').removeClass('d-none').attr('href', 'mailto:' + p.contact_email);
            if (p.contact_phone) {
                const digits = String(p.contact_phone).replace(/\D+/g, '');
                $('#linkContactPhone').removeClass('d-none').attr('href', 'tel:' + digits);
                $('#linkContactWa').removeClass('d-none').attr('href', 'https://wa.me/' + digits);
            }

            // Fill Edit & Convert forms
            $('#editBranchId').val(p.branch_id);
            $('#editSegmentId').val(p.market_segmentation_id);
            $('#editChannelId').val(p.sales_channel_id);
            $('#editBusinessName').val(p.business_name);
            $('#editDeadline').val(p.deadline_date || '');
            $('#editContactName').val(p.contact_name);
            $('#editContactEmail').val(p.contact_email || '');
            $('#editContactPhone').val(p.contact_phone);
            $('#editPurchName').val(p.purchasing_name || '');
            $('#editPurchEmail').val(p.purchasing_email || '');
            $('#editPurchPhone').val(p.purchasing_phone || '');
            $('#editLat').val(p.latitude || '');
            $('#editLng').val(p.longitude || '');

            const nameParts = String(p.contact_name || '').trim().split(/\s+/);
            $('#convRazonSocial').val(p.business_name);
            $('#convFirstname').val(nameParts[0] || '');
            $('#convLastname').val(nameParts.slice(1).join(' '));
            $('#convEmail').val(p.contact_email || '');
            $('#convDirection').val(p.address || '');

            renderProjects(res.projects);
            renderVisits(res.visits, res.projects.length > 0);
            renderCompetitors(res.competitors);
            initOrUpdateMap(p.latitude, p.longitude, p.business_name);
        });
    }

    function renderProjects(list) {
        const q = ($('#searchProjects').val() || '').toLowerCase();
        const filtered = list.filter(i => !q || String(i.title).toLowerCase().includes(q));

        $('#visitProjectId').html(list.map(pr => `<option value="${pr.id}">${escHtml(pr.title)}</option>`).join(''));

        if (!filtered.length) {
            $('#detailProjectsBody').html(`<tr><td colspan="6"><div class="crm-alert-soft my-2"><i class="fas fa-exclamation-triangle mr-1"></i>${escHtml(MSG.noProjects)}</div></td></tr>`);
            return;
        }
        $('#detailProjectsBody').html(filtered.map(pr => {
            const pin = pr.latitude && pr.longitude
                ? `<a href="https://www.google.com/maps?q=${pr.latitude},${pr.longitude}" target="_blank" class="text-danger"><i class="fas fa-map-marker-alt"></i></a>`
                : '<i class="fas fa-times text-muted"></i>';
            return `
                <tr>
                    <td class="text-center align-middle">${pin}</td>
                    <td class="align-middle font-weight-bold">${escHtml(pr.title)}</td>
                    <td class="align-middle small">${escHtml(pr.potential_m3 ?? '-')} m³ / ${escHtml(pr.potential_blocks ?? '-')}</td>
                    <td class="align-middle">${renderThumbs(pr.images)}</td>
                    <td class="text-center align-middle">${pr.visits_count}</td>
                    <td class="text-center align-middle">${pr.week_visits}</td>
                </tr>`;
        }).join(''));
    }

    function renderVisits(list, hasProjects) {
        const q = ($('#searchVisits').val() || '').toLowerCase();
        const filtered = list.filter(i => !q || String(i.comments || '').toLowerCase().includes(q) || String(i.project_title || '').toLowerCase().includes(q));

        if (!hasProjects) {
            $('#detailVisitsBody').html(`<tr><td colspan="7"><div class="crm-alert-soft my-2"><i class="fas fa-exclamation-triangle mr-1"></i>${escHtml(MSG.projectRequired)}</div></td></tr>`);
            return;
        }
        if (!filtered.length) {
            $('#detailVisitsBody').html('<tr><td colspan="7" class="text-center text-muted py-3">—</td></tr>');
            return;
        }
        $('#detailVisitsBody').html(filtered.map(v => {
            const pin = v.latitude && v.longitude
                ? `<a href="https://www.google.com/maps?q=${v.latitude},${v.longitude}" target="_blank" class="text-danger"><i class="fas fa-map-marker-alt"></i></a>`
                : '<i class="fas fa-times text-muted"></i>';
            const typeBadge = v.visit_type === 'supply'
                ? `<span class="badge badge-primary">${escHtml(MSG.supply)}</span>`
                : `<span class="badge badge-danger">${escHtml(MSG.followup)}</span>`;
            return `
                <tr class="crm-clickable-row js-row-link" data-url="${VISITS_DETAIL_BASE}/${v.id}">
                    <td class="text-center align-middle">${pin}</td>
                    <td class="align-middle">${typeBadge}</td>
                    <td class="align-middle font-weight-bold">${escHtml(v.project_title || '')}</td>
                    <td class="align-middle text-nowrap">${escHtml(v.visit_date)}</td>
                    <td class="align-middle">${v.distance_km !== null ? escHtml(v.distance_km) + ' km' : '-'}</td>
                    <td class="align-middle">${escHtml(v.comments || '')}</td>
                    <td class="align-middle">${renderThumbs(v.images)}</td>
                </tr>`;
        }).join(''));
    }

    function renderCompetitors(list) {
        const q = ($('#searchCompetitors').val() || '').toLowerCase();
        const filtered = list.filter(i => !q
            || String(i.provider_name || '').toLowerCase().includes(q)
            || String(i.product_name || '').toLowerCase().includes(q)
        );
        if (!filtered.length) {
            $('#detailCompetitorsBody').html(`<tr><td colspan="6" class="text-center text-muted py-3">${escHtml(MSG.noCompetitors)}</td></tr>`);
            return;
        }
        $('#detailCompetitorsBody').html(filtered.map(c => {
            const fileBadge = c.images_count > 0
                ? ' <i class="fas fa-file-invoice text-success ml-1"></i>'
                : '';
            return `
                <tr class="crm-clickable-row js-row-link" data-url="${COMP_DETAIL_BASE}/${c.id}">
                    <td class="align-middle text-nowrap">${escHtml(c.record_date || c.created_at || '')}</td>
                    <td class="align-middle font-weight-bold">${escHtml(c.provider_name || '')}</td>
                    <td class="align-middle">${escHtml(c.product_name || c.product_code || '')}${fileBadge}</td>
                    <td class="align-middle text-right font-weight-bold">${escHtml(c.price_display || '')}</td>
                    <td class="align-middle text-center">${escHtml(c.items_count)}</td>
                    <td class="align-middle">${escHtml(c.user_name)}</td>
                </tr>`;
        }).join(''));
    }

    // Row click for Visits & Competitor Products -> navigate to detail view
    $(document).on('click', '.js-row-link', function (e) {
        if ($(e.target).closest('a, button, .js-lightbox').length) {
            return;
        }
        window.location.href = $(this).data('url');
    });

    // Live table searches
    $('#searchProjects').on('input', () => currentData && renderProjects(currentData.projects));
    $('#searchVisits').on('input', () => currentData && renderVisits(currentData.visits, currentData.projects.length > 0));
    $('#searchCompetitors').on('input', () => currentData && renderCompetitors(currentData.competitors));

    // Open Visit modal only if at least 1 project exists
    $('#btnOpenAddVisit').on('click', function () {
        if (!currentData || !currentData.projects.length) {
            Toast.fire({ icon: 'warning', title: MSG.projectRequired });
            return;
        }
        const now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        $('#visitDateInput').val(now.toISOString().slice(0, 16));
        $('#modalAddVisit').modal('show');
    });

    // Open Add Competitor Product modal
    $('#btnOpenAddCompetitor').on('click', function () {
        $('#formCompetitor')[0].reset();
        $('#compProductId').val('0');
        $('.js-select-comp-product').removeClass('active');
        $('#quickProviderBox').addClass('d-none');
        $('#quickProviderTitle').val('');
        $('#compFileLabel').text(MSG.chooseFile);
        $('#compFilesPreview').empty();
        $('#modalAddCompetitor').modal('show');
    });

    // Pill selection for Competitor Product Type
    $(document).on('click', '.js-select-comp-product', function () {
        $('.js-select-comp-product').removeClass('active');
        $(this).addClass('active');
        $('#compProductId').val($(this).data('id'));
    });

    // Quick-add Competitor Company (+ Agregar Proveedor)
    $('#btnToggleQuickProvider').on('click', function () {
        $('#quickProviderBox').toggleClass('d-none');
        if (!$('#quickProviderBox').hasClass('d-none')) {
            $('#quickProviderTitle').focus();
        }
    });

    $('#btnCancelQuickProvider').on('click', function () {
        $('#quickProviderBox').addClass('d-none');
        $('#quickProviderTitle').val('');
    });

    $('#btnSaveQuickProvider').on('click', function () {
        const title = ($('#quickProviderTitle').val() || '').trim();
        const branchId = currentData && currentData.prospect ? currentData.prospect.branch_id : 0;

        if (!title) {
            Toast.fire({ icon: 'error', title: MSG.providerRequired });
            return;
        }

        $('#btnSaveQuickProvider').prop('disabled', true);
        $.post(BASE + '/competitor-companies/quick-save', { branch_id: branchId, title: title }, function (res) {
            if (res.status === 'success') {
                if ($(`#compCompanySelect option[value="${res.id}"]`).length === 0) {
                    $('#compCompanySelect').append(`<option value="${res.id}">${escHtml(res.title)}</option>`);
                }
                $('#compCompanySelect').val(res.id);
                $('#quickProviderTitle').val('');
                $('#quickProviderBox').addClass('d-none');
                Toast.fire({ icon: 'success', title: res.message });
            } else {
                Toast.fire({ icon: 'error', title: res.message });
            }
        }, 'json').always(() => $('#btnSaveQuickProvider').prop('disabled', false));
    });

    // Reference file preview in Competitor modal
    $('#compFileInput').on('change', function () {
        const files = Array.from(this.files || []);
        $('#compFilesPreview').empty();
        if (!files.length) {
            $('#compFileLabel').text(MSG.chooseFile);
            return;
        }
        $('#compFileLabel').text(files.map(f => f.name).join(', '));
        files.forEach(file => {
            if (file.type === 'application/pdf') {
                $('#compFilesPreview').append(`<span class="badge badge-danger p-2 m-1"><i class="far fa-file-pdf mr-1"></i>${escHtml(file.name)}</span>`);
                return;
            }
            const reader = new FileReader();
            reader.onload = e => $('#compFilesPreview').append(`<img src="${e.target.result}" class="crm-thumb">`);
            reader.readAsDataURL(file);
        });
    });

    // Geolocation switches (Project & Visit)
    function bindGeoSwitch(switchSel, latSel, lngSel, alertSel) {
        $(switchSel).on('change', function () {
            if (!this.checked) {
                $(latSel + ',' + lngSel).val('');
                $(alertSel).removeClass('alert-success').addClass('crm-alert-soft').html(`<i class="fas fa-map-marker-alt mr-1"></i>${escHtml(MSG.locationWarning)}`);
                return;
            }
            if (!navigator.geolocation) {
                this.checked = false;
                Toast.fire({ icon: 'error', title: MSG.geoUnsupported });
                return;
            }
            navigator.geolocation.getCurrentPosition(
                pos => {
                    $(latSel).val(pos.coords.latitude);
                    $(lngSel).val(pos.coords.longitude);
                    $(alertSel).removeClass('crm-alert-soft').addClass('alert alert-success py-2 mb-0')
                        .html(`<i class="fas fa-check-circle mr-1"></i>${escHtml(MSG.locationShared)} (${pos.coords.latitude.toFixed(5)}, ${pos.coords.longitude.toFixed(5)})`);
                },
                () => {
                    this.checked = false;
                    Toast.fire({ icon: 'error', title: MSG.geoError });
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });
    }
    bindGeoSwitch('#switchProjLocation', '#projLat', '#projLng', '#projLocAlert');
    bindGeoSwitch('#switchVisitLocation', '#visitLat', '#visitLng', '#visitLocAlert');

    // Local image previews before upload
    function bindPreview(inputSel, containerSel) {
        $(inputSel).on('change', function () {
            $(containerSel).empty();
            Array.from(this.files || []).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => $(containerSel).append(`<img src="${e.target.result}" class="crm-thumb">`);
                reader.readAsDataURL(file);
            });
        });
    }
    bindPreview('#projImagesInput', '#projImagesPreview');
    bindPreview('#visitImagesInput', '#visitImagesPreview');

    // Lightbox click
    $(document).on('click', '.js-lightbox', function (e) {
        e.stopPropagation();
        $('#lightboxImg').attr('src', $(this).attr('src'));
        $('#modalImagePreview').modal('show');
    });

    // Submit Project (multipart/form-data)
    $('#formProject').on('submit', function (e) {
        e.preventDefault();
        $('#btnSaveProject').prop('disabled', true);
        $.ajax({
            url: BASE + '/projects/save',
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(res => {
            if (res.status === 'success') {
                Toast.fire({ icon: 'success', title: res.message });
                this.reset();
                $('#projImagesPreview').empty();
                $('#modalAddProject').modal('hide');
                loadDetail();
            } else {
                Toast.fire({ icon: 'error', title: res.message });
            }
        }).always(() => $('#btnSaveProject').prop('disabled', false));
    });

    // Submit Visit (multipart/form-data)
    $('#formVisit').on('submit', function (e) {
        e.preventDefault();
        $('#btnSaveVisit').prop('disabled', true);
        $.ajax({
            url: BASE + '/visits/save',
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(res => {
            if (res.status === 'success') {
                Toast.fire({ icon: 'success', title: res.message });
                this.reset();
                $('#visitImagesPreview').empty();
                $('#modalAddVisit').modal('hide');
                loadDetail();
            } else {
                Toast.fire({ icon: 'error', title: res.message });
            }
        }).always(() => $('#btnSaveVisit').prop('disabled', false));
    });

    // Submit Competitor Record (multipart/form-data with invoice/reference file)
    $('#formCompetitor').on('submit', function (e) {
        e.preventDefault();
        if (!$('#compCompanySelect').val()) {
            Toast.fire({ icon: 'error', title: MSG.selectProvider });
            return;
        }
        if (!Number($('#compProductId').val())) {
            Toast.fire({ icon: 'error', title: MSG.selectProduct });
            return;
        }

        $('#btnSaveCompetitor').prop('disabled', true);
        $.ajax({
            url: BASE + '/competitors/save',
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            dataType: 'json'
        }).done(res => {
            if (res.status === 'success') {
                Toast.fire({ icon: 'success', title: res.message });
                this.reset();
                $('#compProductId').val('0');
                $('.js-select-comp-product').removeClass('active');
                $('#compFilesPreview').empty();
                $('#compFileLabel').text(MSG.chooseFile);
                $('#modalAddCompetitor').modal('hide');
                loadDetail();
            } else {
                Toast.fire({ icon: 'error', title: res.message });
            }
        }).always(() => $('#btnSaveCompetitor').prop('disabled', false));
    });

    // Submit Convert to Customer
    $('#formConvert').on('submit', function (e) {
        e.preventDefault();
        $('#btnConfirmConvert').prop('disabled', true);
        $.post(BASE + '/convert', $(this).serialize(), res => {
            if (res.status === 'success') {
                Toast.fire({ icon: 'success', title: res.message });
                $('#modalConvertCustomer').modal('hide');
                loadDetail();
            } else {
                Toast.fire({ icon: 'error', title: res.message });
            }
        }, 'json').always(() => $('#btnConfirmConvert').prop('disabled', false));
    });

    // Submit Edit Prospect
    $('#formEditProspect').on('submit', function (e) {
        e.preventDefault();
        $.post(BASE + '/save', $(this).serialize(), res => {
            if (res.status === 'success') {
                Toast.fire({ icon: 'success', title: res.message });
                $('#modalEditProspect').modal('hide');
                loadDetail();
            } else {
                Toast.fire({ icon: 'error', title: res.message });
            }
        }, 'json');
    });

    loadDetail();
})();
</script>
<?= $this->endSection() ?>