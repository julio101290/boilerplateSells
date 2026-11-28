<?php

namespace julio101290\boilerplatesells\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use Config\Database;
use julio101290\boilerplatebranchoffice\Models\BranchofficesModel;
use julio101290\boilerplatebranchoffice\Models\UsuariosSucursalModel;
use julio101290\boilerplatecompanies\Models\EmpresasModel;
use julio101290\boilerplatelog\Models\LogModel;
use julio101290\boilerplatesells\Models\CompetitorCompaniesModel;
use julio101290\boilerplatesells\Models\CompetitorProductsModel;
use julio101290\boilerplatesells\Models\ProspectAttachmentsModel;
use julio101290\boilerplatesells\Models\ProspectCompetitorRecordsModel;
use julio101290\boilerplatesells\Models\ProspectsModel;

class CompetitorRecordsController extends BaseController
{
    use ResponseTrait;

    public const MODULE_ID           = 'competitor_records';
    public const PERMISSION_VIEW_ALL = 'competitor-records-view-all-permission';

    private const TRACKED_FIELDS = [
        'prospect_id',
        'competitor_company_id',
        'competitor_product_id',
        'price',
        'price_detail',
        'our_offer',
        'items_count',
        'record_date',
        'notes',
    ];

    private const USER_PHOTO_PATHS = [
        'images/users/',
        'uploads/users/',
        'img/users/',
        'assets/img/users/',
        'assets/img/',
    ];

    protected $db;
    protected $log;
    protected $company;
    protected $branchoffices;
    protected $usuariosSucursal;
    protected $records;
    protected $prospects;
    protected $competitorProducts;
    protected $competitorCompanies;
    protected $attachments;

    public function __construct()
    {
        $this->db                  = Database::connect();
        $this->log                 = new LogModel();
        $this->company             = new EmpresasModel();
        $this->branchoffices       = new BranchofficesModel();
        $this->usuariosSucursal    = new UsuariosSucursalModel();
        $this->records             = new ProspectCompetitorRecordsModel();
        $this->prospects           = new ProspectsModel();
        $this->competitorProducts  = new CompetitorProductsModel();
        $this->competitorCompanies = new CompetitorCompaniesModel();
        $this->attachments         = new ProspectAttachmentsModel();
        helper(['menu', 'auth']);
    }

    /* =========================================================================
     * ACCESS CONTROL HELPERS
     * ========================================================================= */

    private function canViewAllRecords(): bool
    {
        return function_exists('has_permission') && has_permission(self::PERMISSION_VIEW_ALL);
    }

    private function getUserCompanyIds(): array
    {
        $companies = $this->company->mdlEmpresasPorUsuario((int) user()->id);
        return empty($companies) ? [0] : array_map('intval', array_column($companies, 'id'));
    }

    private function getUserBranches(): array
    {
        $userId = (int) user()->id;
        $rows   = $this->branchoffices->mdlSucursalesPorUsuario($userId);

        if (empty($rows)) {
            return [];
        }

        $pivotRows = $this->usuariosSucursal
            ->select('idSucursal, idEmpresa')
            ->where('idUsuario', $userId)
            ->where('status', 'on')
            ->findAll();

        $companyByBranch = [];
        foreach ($pivotRows as $p) {
            $companyByBranch[(int) $p['idSucursal']] = (int) $p['idEmpresa'];
        }

        $normalized = [];
        foreach ($rows as $row) {
            if (!empty($row['deleted_at'])) {
                continue;
            }
            $id = (int) ($row['id'] ?? 0);
            if ($id <= 0) {
                continue;
            }
            $normalized[$id] = [
                'id'         => $id,
                'company_id' => $companyByBranch[$id] ?? (int) ($row['idEmpresa'] ?? $row['companie'] ?? 0),
                'code'       => (string) ($row['key'] ?? ''),
                'name'       => (string) ($row['name'] ?? ('Sucursal #' . $id)),
            ];
        }

        return array_values($normalized);
    }

    private function getAuthorizedBranchIds(): array
    {
        $ids = array_map(static fn ($b) => (int) $b['id'], $this->getUserBranches());
        return empty($ids) ? [0] : $ids;
    }

    private function getBranchSellers(array $branchIds): array
    {
        if (empty($branchIds)) {
            return [];
        }
        $rows = $this->db->table('prospect_competitor_records')
            ->select('DISTINCT(created_by) AS uid', false)
            ->where('deleted_at', null)
            ->whereIn('branch_id', $branchIds)
            ->get()
            ->getResultArray();

        $uids    = array_map('intval', array_column($rows, 'uid'));
        $userMap = $this->resolveUserMapByIds($uids);

        return array_values($userMap);
    }

    private function findAuthorizedRecord(int $id): ?array
    {
        $branchIds  = $this->getAuthorizedBranchIds();
        $canViewAll = $this->canViewAllRecords();

        $builder = $this->db->table('prospect_competitor_records cr')
            ->select('cr.*, p.business_name, cp.code AS product_code, cp.description AS product_name, cc.title AS company_title')
            ->join('prospects p', 'p.id = cr.prospect_id', 'left')
            ->join('competitor_products cp', 'cp.id = cr.competitor_product_id', 'left')
            ->join('competitor_companies cc', 'cc.id = cr.competitor_company_id', 'left')
            ->where('cr.id', $id)
            ->where('cr.deleted_at', null)
            ->whereIn('cr.branch_id', $branchIds);

        if (!$canViewAll) {
            $builder->where('cr.created_by', (int) user()->id);
        }

        return $builder->get()->getRowArray() ?: null;
    }

    /* =========================================================================
     * VIEWS
     * ========================================================================= */

    public function index()
    {
        $branches   = $this->getUserBranches();
        $branchIds  = empty($branches) ? [0] : array_map(static fn ($b) => (int) $b['id'], $branches);
        $companyIds = $this->getUserCompanyIds();
        $canViewAll = $this->canViewAllRecords();

        $pBuilder = $this->prospects
            ->select('id, branch_id, business_name')
            ->whereIn('branch_id', $branchIds)
            ->orderBy('business_name', 'ASC');

        if (!$canViewAll) {
            $uid = (int) user()->id;
            $pBuilder->groupStart()
                ->where('created_by', $uid)
                ->orWhere('assigned_user_id', $uid)
                ->groupEnd();
        }

        $data = [
            'title'               => lang('competitorRecords.title'),
            'subtitle'            => lang('competitorRecords.subtitle'),
            'branches'            => $branches,
            'canViewAll'          => $canViewAll,
            'sellers'             => $canViewAll ? $this->getBranchSellers($branchIds) : [],
            'prospects'           => $pBuilder->findAll(),
            'competitorProducts'  => $this->competitorProducts
                ->whereIn('company_id', $companyIds)
                ->orderBy('description', 'ASC')
                ->findAll(),
            'competitorCompanies' => $this->competitorCompanies
                ->whereIn('branch_id', $branchIds)
                ->orderBy('title', 'ASC')
                ->findAll(),
        ];

        return view('julio101290\boilerplatesells\Views\competitor_records', $data);
    }

    public function show($id = null)
    {
        $record = $this->findAuthorizedRecord((int) $id);
        if (!$record) {
            return redirect()->to(base_url('admin/competitor-records'))
                ->with('error', lang('competitorRecords.msg.not_found'));
        }

        $userMap  = $this->resolveUserMapByIds([(int) $record['created_by']]);
        $userInfo = $userMap[(int) $record['created_by']] ?? [
            'found'      => false,
            'id'         => (int) $record['created_by'],
            'username'   => '#' . $record['created_by'],
            'full_name'  => '#' . $record['created_by'],
            'email'      => '',
            'avatar_url' => '',
            'active'     => null,
            'created_at' => '',
        ];

        $rawImages = $this->attachments
            ->where('entity_type', 'competitor')
            ->where('entity_id', (int) $record['id'])
            ->orderBy('id', 'ASC')
            ->findAll();

        $images = [];
        foreach ($rawImages as $img) {
            $images[] = [
                'id'            => (int) $img['id'],
                'url'           => base_url($img['file_path']),
                'original_name' => $img['original_name'] ?: basename($img['file_path']),
                'mime_type'     => (string) ($img['mime_type'] ?? ''),
            ];
        }

        $dateValue                = $record['record_date'] ?: $record['created_at'];
        $record['formatted_date'] = $this->formatHumanDateTime((string) $dateValue);
        $record['provider_name']  = $record['company_title'] ?: $record['supplier_name'];
        $record['price_display']  = $this->formatPriceDisplay($record['price'], $record['price_detail'] ?? '');

        $data = [
            'title'    => lang('competitorRecords.detailTitlePrefix') . ': ' . ($record['product_name'] ?? ''),
            'subtitle' => lang('competitorRecords.detailSubtitle'),
            'record'   => $record,
            'userInfo' => $userInfo,
            'images'   => $images,
        ];

        return view('julio101290\boilerplatesells\Views\competitor_record_detail', $data);
    }

    /* =========================================================================
     * AJAX LIST, READ SINGLE, CREATE/UPDATE, UPLOAD & DELETE
     * ========================================================================= */

    public function getListData()
    {
        $branchIds  = $this->getAuthorizedBranchIds();
        $canViewAll = $this->canViewAllRecords();
        $reqBranch  = (int) ($this->request->getPost('branch_id') ?? 0);
        $reqSeller  = (int) ($this->request->getPost('seller_id') ?? 0);
        $dateFrom   = trim((string) ($this->request->getPost('date_from') ?? ''));
        $dateTo     = trim((string) ($this->request->getPost('date_to') ?? ''));
        $search     = trim((string) ($this->request->getPost('search') ?? ''));
        $productId  = (int) ($this->request->getPost('competitor_product_id') ?? 0);
        $companyId  = (int) ($this->request->getPost('competitor_company_id') ?? 0);
        $page       = max(1, (int) ($this->request->getPost('page') ?? 1));
        $perPage    = max(10, min(50, (int) ($this->request->getPost('per_page') ?? 20)));

        $builder = $this->db->table('prospect_competitor_records cr')
            ->select('cr.*, p.business_name, cp.code AS product_code, cp.description AS product_name, cc.title AS company_title')
            ->join('prospects p', 'p.id = cr.prospect_id', 'left')
            ->join('competitor_products cp', 'cp.id = cr.competitor_product_id', 'left')
            ->join('competitor_companies cc', 'cc.id = cr.competitor_company_id', 'left')
            ->where('cr.deleted_at', null)
            ->whereIn('cr.branch_id', $branchIds);

        if ($reqBranch > 0) {
            if (!in_array($reqBranch, $branchIds, true)) {
                $builder->where('1 = 0', null, false);
            } else {
                $builder->where('cr.branch_id', $reqBranch);
            }
        }

        if (!$canViewAll) {
            $builder->where('cr.created_by', (int) user()->id);
        } elseif ($reqSeller > 0) {
            $builder->where('cr.created_by', $reqSeller);
        }

        if ($dateFrom !== '') {
            $builder->where('COALESCE(cr.record_date, cr.created_at) >=', $dateFrom . ' 00:00:00', false);
        }
        if ($dateTo !== '') {
            $builder->where('COALESCE(cr.record_date, cr.created_at) <=', $dateTo . ' 23:59:59', false);
        }
        if ($productId > 0) {
            $builder->where('cr.competitor_product_id', $productId);
        }
        if ($companyId > 0) {
            $builder->where('cr.competitor_company_id', $companyId);
        }
        if ($search !== '') {
            $builder->groupStart()
                ->like('p.business_name', $search)
                ->orLike('cr.supplier_name', $search)
                ->orLike('cc.title', $search)
                ->orLike('cp.description', $search)
                ->orLike('cr.our_offer', $search)
                ->groupEnd();
        }

        $allRows    = $builder->orderBy('cr.record_date', 'DESC')->orderBy('cr.id', 'DESC')->get()->getResultArray();
        $total      = count($allRows);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = min($page, $totalPages);
        $pageSlice  = array_slice($allRows, ($page - 1) * $perPage, $perPage);

        $recordIds = array_map('intval', array_column($pageSlice, 'id'));
        $imgCounts = [];
        if (!empty($recordIds)) {
            $atts = $this->db->table('prospect_attachments')
                ->select('entity_id, COUNT(id) AS total')
                ->where('entity_type', 'competitor')
                ->where('deleted_at', null)
                ->whereIn('entity_id', $recordIds)
                ->groupBy('entity_id')
                ->get()
                ->getResultArray();
            foreach ($atts as $a) {
                $imgCounts[(int) $a['entity_id']] = (int) $a['total'];
            }
        }

        $userMap = $this->resolveUserMapByIds(array_column($pageSlice, 'created_by'));

        $rows = [];
        foreach ($pageSlice as $r) {
            $rid   = (int) $r['id'];
            $uid   = (int) $r['created_by'];
            $uInfo = $userMap[$uid] ?? [
                'found' => false, 'id' => $uid, 'username' => '#' . $uid,
                'full_name' => '#' . $uid, 'email' => '', 'avatar_url' => '',
                'active' => null, 'created_at' => '',
            ];

            $dateValue = $r['record_date'] ?: $r['created_at'];
            $rows[]    = [
                'id'             => $rid,
                'prospect_id'    => (int) $r['prospect_id'],
                'formatted_date' => $this->formatHumanDateTime((string) $dateValue),
                'business_name'  => (string) ($r['business_name'] ?? ''),
                'provider_name'  => (string) ($r['company_title'] ?: $r['supplier_name']),
                'product_name'   => (string) ($r['product_name'] ?? ''),
                'price_display'  => $this->formatPriceDisplay($r['price'], $r['price_detail'] ?? ''),
                'items_count'    => (int) ($r['items_count'] ?? 0),
                'images_count'   => $imgCounts[$rid] ?? 0,
                'user_name'      => $uInfo['full_name'],
                'user_info'      => $uInfo,
            ];
        }

        return $this->response->setJSON([
            'status'     => 'success',
            'total'      => $total,
            'page'       => $page,
            'totalPages' => $totalPages,
            'rows'       => $rows,
        ]);
    }

    /**
     * Read single record for editing
     */
    public function getRecord()
    {
        $id     = (int) $this->request->getPost('id');
        $record = $this->findAuthorizedRecord($id);

        if (!$record) {
            return $this->response->setStatusCode(404)->setJSON([]);
        }

        return $this->response->setJSON($record);
    }

    /**
     * Create or update a Competitor Product Record with full audit log
     */
    public function save()
    {
        $branchIds  = $this->getAuthorizedBranchIds();
        $companyIds = $this->getUserCompanyIds();
        $canViewAll = $this->canViewAllRecords();
        $post       = $this->request->getPost();

        $id                  = (int) ($post['id'] ?? 0);
        $prospectId          = (int) ($post['prospect_id'] ?? 0);
        $competitorCompanyId = (int) ($post['competitor_company_id'] ?? 0);
        $competitorProductId = (int) ($post['competitor_product_id'] ?? 0);

        // Verify prospect access
        $pBuilder = $this->prospects
            ->where('id', $prospectId)
            ->whereIn('branch_id', $branchIds);

        if (!$canViewAll) {
            $uid = (int) user()->id;
            $pBuilder->groupStart()
                ->where('created_by', $uid)
                ->orWhere('assigned_user_id', $uid)
                ->groupEnd();
        }

        $prospect = $pBuilder->first();
        if (!$prospect) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => lang('competitorRecords.msg.invalid_prospect'),
            ]);
        }

        $compCompany = $this->competitorCompanies
            ->where('id', $competitorCompanyId)
            ->whereIn('branch_id', $branchIds)
            ->first();

        if (!$compCompany) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => lang('competitorRecords.msg.invalid_company'),
            ]);
        }

        $compProduct = $this->competitorProducts
            ->where('id', $competitorProductId)
            ->whereIn('company_id', $companyIds)
            ->first();

        if (!$compProduct) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => lang('competitorRecords.msg.invalid_product'),
            ]);
        }

        $rawDate    = trim((string) ($post['record_date'] ?? ''));
        $recordDate = $rawDate !== '' ? date('Y-m-d H:i:s', strtotime($rawDate)) : date('Y-m-d H:i:s');

        $payload = [
            'prospect_id'           => $prospectId,
            'company_id'            => $prospect['company_id'],
            'branch_id'             => $prospect['branch_id'],
            'competitor_product_id' => $competitorProductId,
            'competitor_company_id' => $competitorCompanyId,
            'supplier_name'         => $compCompany['title'],
            'price'                 => (float) ($post['price'] ?? 0),
            'price_detail'          => trim((string) ($post['price_detail'] ?? '')) ?: null,
            'our_offer'             => trim((string) ($post['our_offer'] ?? '')) ?: null,
            'items_count'           => max(0, (int) ($post['items_count'] ?? 0)),
            'record_date'           => $recordDate,
            'notes'                 => trim((string) ($post['notes'] ?? '')) ?: null,
        ];

        try {
            if ($id === 0) {
                $payload['created_by'] = (int) user()->id;
                $insertedId            = $this->records->insert($payload, true);

                if ($insertedId === false) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => implode(' ', $this->records->errors()),
                    ]);
                }

                $uploadedNames = $this->storeInvoiceFiles($prospectId, (int) $insertedId);

                $this->recordLog((int) $insertedId, [
                    'action' => 'created',
                    'data'   => [
                        'prospect_id'           => $prospectId,
                        'competitor_company_id' => $competitorCompanyId,
                        'competitor_product_id' => $competitorProductId,
                        'price'                 => $payload['price'],
                        'price_detail'          => $payload['price_detail'],
                        'our_offer'             => $payload['our_offer'],
                        'items_count'           => $payload['items_count'],
                        'record_date'           => $payload['record_date'],
                        'images_count'          => count($uploadedNames),
                    ],
                ], user()->username);

                return $this->response->setJSON([
                    'status'  => 'success',
                    'id'      => (int) $insertedId,
                    'message' => lang('competitorRecords.msg.saved'),
                ]);
            }

            // Update existing record
            $previous = $this->findAuthorizedRecord($id);
            if (!$previous) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => lang('competitorRecords.msg.not_found'),
                ]);
            }

            $changes = $this->buildFieldChanges($previous, $payload);

            if ($this->records->update($id, $payload) === false) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => implode(' ', $this->records->errors()),
                ]);
            }

            $uploadedNames = $this->storeInvoiceFiles($prospectId, $id);
            if (!empty($uploadedNames)) {
                $changes['invoice_files'] = [
                    'old' => '',
                    'new' => implode(', ', $uploadedNames),
                ];
            }

            $this->recordLog($id, [
                'action'  => 'updated',
                'changes' => $changes,
            ], user()->username);

            return $this->response->setJSON([
                'status'  => 'success',
                'id'      => $id,
                'message' => lang('competitorRecords.msg.updated'),
            ]);
        } catch (\Throwable $ex) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => lang('competitorRecords.msg.save_error') . ' ' . $ex->getMessage(),
            ]);
        }
    }

    /**
     * Upload additional invoice/quote images directly from the detail screen
     */
    public function uploadImages($id = null)
    {
        $record = $this->findAuthorizedRecord((int) $id);
        if (!$record) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => lang('competitorRecords.msg.not_found'),
            ]);
        }

        $uploadedNames = $this->storeInvoiceFiles((int) $record['prospect_id'], (int) $record['id']);

        if (empty($uploadedNames)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => lang('competitorRecords.msg.no_valid_images'),
            ]);
        }

        $this->recordLog((int) $record['id'], [
            'action' => 'images_uploaded',
            'data'   => [
                'images_count'  => count($uploadedNames),
                'invoice_files' => implode(', ', $uploadedNames),
            ],
        ], user()->username);

        return $this->response->setJSON([
            'status'  => 'success',
            'count'   => count($uploadedNames),
            'message' => lang('competitorRecords.msg.images_uploaded'),
        ]);
    }

    public function delete($id = null)
    {
        $record = $this->findAuthorizedRecord((int) $id);
        if (!$record || !$found = $this->records->delete((int) $id)) {
            return $this->failNotFound(lang('competitorRecords.msg.not_found'));
        }

        $this->recordLog((int) $id, [
            'action' => 'deleted',
            'data'   => [
                'prospect_id'           => $record['prospect_id'],
                'competitor_company_id' => $record['competitor_company_id'],
                'competitor_product_id' => $record['competitor_product_id'],
                'price'                 => $record['price'],
                'items_count'           => $record['items_count'],
            ],
        ], user()->username);

        return $this->respondDeleted($found, lang('competitorRecords.msg.deleted'));
    }

    /* =========================================================================
     * AUDIT LOGS (BITÁCORA LEGIBLE + TARJETA DE USUARIO)
     * ========================================================================= */

    public function getLogs()
    {
        $id     = (int) $this->request->getPost('id');
        $record = $this->findAuthorizedRecord($id);

        if (!$record) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => lang('competitorRecords.msg.not_found'),
                'data'    => [],
            ]);
        }

        $rawLogs = $this->log
            ->select('id, description, user, module, idMovModule, created_at')
            ->where('module', self::MODULE_ID)
            ->where('idMovModule', $id)
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        $decodedLogs = [];
        foreach ($rawLogs as $idx => $row) {
            $parsed            = json_decode((string) $row['description'], true);
            $decodedLogs[$idx] = is_array($parsed) ? $parsed : ['action' => 'text', 'text' => (string) $row['description']];
        }

        $lookupMaps = $this->resolveLogReferenceMaps($decodedLogs);
        $userMap    = $this->resolveUserMapByUsernames(array_column($rawLogs, 'user'));

        $formatted = [];
        foreach ($rawLogs as $idx => $row) {
            $parsed   = $decodedLogs[$idx];
            $action   = $parsed['action'] ?? 'text';
            $username = (string) $row['user'];

            $meta = [
                'created'         => ['label' => lang('competitorRecords.actions.created'), 'badge' => 'badge-success', 'icon' => 'fas fa-plus-circle'],
                'updated'         => ['label' => lang('competitorRecords.actions.updated'), 'badge' => 'badge-warning', 'icon' => 'fas fa-edit'],
                'images_uploaded' => ['label' => lang('competitorRecords.actions.images_uploaded'), 'badge' => 'badge-info', 'icon' => 'fas fa-file-invoice'],
                'deleted'         => ['label' => lang('competitorRecords.actions.deleted'), 'badge' => 'badge-danger', 'icon' => 'fas fa-trash-alt'],
            ][$action] ?? ['label' => lang('competitorRecords.actions.info'), 'badge' => 'badge-secondary', 'icon' => 'fas fa-info-circle'];

            $changes = [];
            if (!empty($parsed['changes']) && is_array($parsed['changes'])) {
                foreach ($parsed['changes'] as $field => $diff) {
                    $changes[] = [
                        'label' => $this->getFieldLabel($field),
                        'old'   => $this->formatLogFieldValue($field, $diff['old'] ?? '', $lookupMaps),
                        'new'   => $this->formatLogFieldValue($field, $diff['new'] ?? '', $lookupMaps),
                    ];
                }
            }

            $fields = [];
            if (empty($changes) && !empty($parsed['data']) && is_array($parsed['data'])) {
                foreach ($parsed['data'] as $field => $val) {
                    if ($val === null || $val === '') {
                        continue;
                    }
                    $fields[] = [
                        'label' => $this->getFieldLabel($field),
                        'value' => $this->formatLogFieldValue($field, $val, $lookupMaps),
                    ];
                }
            }

            $formatted[] = [
                'id'           => $row['id'],
                'created_at'   => $row['created_at'],
                'user'         => $username,
                'user_info'    => $userMap[$username] ?? [
                    'found' => false, 'id' => null, 'username' => $username,
                    'full_name' => $username, 'email' => '', 'avatar_url' => '',
                    'active' => null, 'created_at' => '',
                ],
                'action'       => $action,
                'action_label' => $meta['label'],
                'badge_class'  => $meta['badge'],
                'icon_class'   => $meta['icon'],
                'changes'      => $changes,
                'fields'       => $fields,
                'message'      => empty($changes) && empty($fields)
                    ? ($parsed['text'] ?? lang('competitorRecords.msg.no_changes'))
                    : '',
            ];
        }

        return $this->response->setJSON([
            'status' => 'success',
            'record' => [
                'id'            => $record['id'],
                'product_name'  => $record['product_name'] ?? '',
                'provider_name' => $record['company_title'] ?: $record['supplier_name'],
                'business_name' => $record['business_name'] ?? '',
            ],
            'data' => $formatted,
        ]);
    }

    private function recordLog(int $idMovModule, array $payload, string $userName): void
    {
        $this->log->save([
            'description' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'user'        => $userName,
            'module'      => self::MODULE_ID,
            'idMovModule' => $idMovModule,
        ]);
    }

    private function buildFieldChanges(array $previous, array $current): array
    {
        $changes = [];
        foreach (self::TRACKED_FIELDS as $field) {
            if (!array_key_exists($field, $current)) {
                continue;
            }
            $oldVal = $field === 'price'
                ? number_format((float) ($previous[$field] ?? 0), 2, '.', '')
                : trim((string) ($previous[$field] ?? ''));
            $newVal = $field === 'price'
                ? number_format((float) ($current[$field] ?? 0), 2, '.', '')
                : trim((string) ($current[$field] ?? ''));

            if ($oldVal !== $newVal) {
                $changes[$field] = ['old' => $oldVal, 'new' => $newVal];
            }
        }
        return $changes;
    }

    private function resolveLogReferenceMaps(array $decodedLogs): array
    {
        $prospectIds = [];
        $companyIds  = [];
        $productIds  = [];

        $collect = static function (array $source, array &$pIds, array &$cIds, array &$prIds): void {
            if (!empty($source['prospect_id'])) {
                $pIds[] = (int) $source['prospect_id'];
            }
            if (!empty($source['competitor_company_id'])) {
                $cIds[] = (int) $source['competitor_company_id'];
            }
            if (!empty($source['competitor_product_id'])) {
                $prIds[] = (int) $source['competitor_product_id'];
            }
        };

        foreach ($decodedLogs as $entry) {
            if (!empty($entry['data']) && is_array($entry['data'])) {
                $collect($entry['data'], $prospectIds, $companyIds, $productIds);
            }
            if (!empty($entry['changes']) && is_array($entry['changes'])) {
                foreach (['prospect_id', 'competitor_company_id', 'competitor_product_id'] as $k) {
                    if (!empty($entry['changes'][$k]['old'])) {
                        $collect([$k => $entry['changes'][$k]['old']], $prospectIds, $companyIds, $productIds);
                    }
                    if (!empty($entry['changes'][$k]['new'])) {
                        $collect([$k => $entry['changes'][$k]['new']], $prospectIds, $companyIds, $productIds);
                    }
                }
            }
        }

        $prospectMap = [];
        $prospectIds = array_values(array_unique(array_filter($prospectIds)));
        if (!empty($prospectIds)) {
            $rows = $this->prospects->select('id, business_name')->withDeleted()->whereIn('id', $prospectIds)->findAll();
            foreach ($rows as $r) {
                $prospectMap[(int) $r['id']] = $r['business_name'];
            }
        }

        $companyMap = [];
        $companyIds = array_values(array_unique(array_filter($companyIds)));
        if (!empty($companyIds)) {
            $rows = $this->competitorCompanies->select('id, title')->withDeleted()->whereIn('id', $companyIds)->findAll();
            foreach ($rows as $r) {
                $companyMap[(int) $r['id']] = $r['title'];
            }
        }

        $productMap = [];
        $productIds = array_values(array_unique(array_filter($productIds)));
        if (!empty($productIds)) {
            $rows = $this->competitorProducts->select('id, description')->withDeleted()->whereIn('id', $productIds)->findAll();
            foreach ($rows as $r) {
                $productMap[(int) $r['id']] = $r['description'];
            }
        }

        return [
            'prospects' => $prospectMap,
            'companies' => $companyMap,
            'products'  => $productMap,
        ];
    }

    private function getFieldLabel(string $field): string
    {
        return [
            'prospect_id'           => lang('competitorRecords.fields.prospectClient'),
            'prospect'              => lang('competitorRecords.fields.prospectClient'),
            'competitor_company_id' => lang('competitorRecords.fields.provider'),
            'provider'              => lang('competitorRecords.fields.provider'),
            'competitor_product_id' => lang('competitorRecords.fields.product'),
            'product'               => lang('competitorRecords.fields.product'),
            'price'                 => lang('competitorRecords.fields.price'),
            'price_detail'          => lang('competitorRecords.fields.priceDetail'),
            'our_offer'             => lang('competitorRecords.fields.ourOffer'),
            'items_count'           => lang('competitorRecords.fields.itemsCount'),
            'record_date'           => lang('competitorRecords.fields.date'),
            'notes'                 => lang('competitorRecords.fields.notes'),
            'images_count'          => lang('competitorRecords.fields.imagesCount'),
            'invoice_files'         => lang('competitorRecords.fields.invoiceImages'),
        ][$field] ?? ucfirst(str_replace('_', ' ', $field));
    }

    private function formatLogFieldValue(string $field, $value, array $maps): string
    {
        $str = trim((string) ($value ?? ''));
        if ($str === '') {
            return '';
        }

        if ($field === 'prospect_id') {
            $id = (int) $str;
            return $maps['prospects'][$id] ?? ('#' . $id);
        }
        if ($field === 'competitor_company_id') {
            $id = (int) $str;
            return $maps['companies'][$id] ?? ('#' . $id);
        }
        if ($field === 'competitor_product_id') {
            $id = (int) $str;
            return $maps['products'][$id] ?? ('#' . $id);
        }
        if ($field === 'price' && is_numeric($str)) {
            return '$' . number_format((float) $str, 2);
        }

        return $str;
    }

    /* =========================================================================
     * INTERNAL HELPERS
     * ========================================================================= */

    private function storeInvoiceFiles(int $prospectId, int $recordId): array
    {
        $files = $this->request->getFileMultiple('images');
        if (empty($files)) {
            $single = $this->request->getFile('image');
            if ($single) {
                $files = [$single];
            }
        }
        if (empty($files)) {
            return [];
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'application/pdf'];
        $relativeDir  = 'uploads/prospects/competitors/' . date('Y/m') . '/';
        $targetDir    = FCPATH . $relativeDir;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $savedNames = [];
        foreach ($files as $file) {
            if (!$file || !$file->isValid() || $file->hasMoved()) {
                continue;
            }
            if (!in_array($file->getMimeType(), $allowedMimes, true) || $file->getSizeByUnit('mb') > 10) {
                continue;
            }

            $origName = $file->getClientName();
            $newName  = $file->getRandomName();
            $file->move($targetDir, $newName);

            $this->attachments->insert([
                'prospect_id'   => $prospectId,
                'entity_type'   => 'competitor',
                'entity_id'     => $recordId,
                'file_path'     => $relativeDir . $newName,
                'original_name' => $origName,
                'mime_type'     => $file->getClientMimeType(),
                'file_size'     => $file->getSize(),
                'created_by'    => (int) user()->id,
            ]);
            $savedNames[] = $origName;
        }

        return $savedNames;
    }

    private function formatPriceDisplay($price, string $detail): string
    {
        $num       = (float) $price;
        $formatted = '$' . number_format($num, (fmod($num, 1.0) === 0.0) ? 0 : 2);
        return trim($detail) !== '' ? ($formatted . ' ' . trim($detail)) : $formatted;
    }

    private function formatHumanDateTime(string $dateStr): string
    {
        $ts = strtotime($dateStr);
        if (!$ts) {
            return $dateStr;
        }

        $day    = (int) date('j', $ts);
        $month  = (int) date('n', $ts);
        $year   = date('Y', $ts);
        $hour12 = date('g:i', $ts);
        $ampm   = date('a', $ts) === 'am' ? 'a.m.' : 'p.m.';
        $mName  = lang('competitorRecords.months.' . $month);

        $locale = service('request')->getLocale();
        if (str_starts_with($locale, 'en')) {
            return sprintf('%s %d, %s at %s %s', $mName, $day, $year, $hour12, $ampm);
        }

        return sprintf('%d de %s de %s a las %s %s', $day, mb_strtolower($mName), $year, $hour12, $ampm);
    }

    private function resolveAvatarUrl(?string $photo): string
    {
        $photo = trim((string) ($photo ?? ''));
        if ($photo === '') {
            return '';
        }
        if (str_starts_with($photo, 'http://') || str_starts_with($photo, 'https://') || str_starts_with($photo, 'data:image/')) {
            return $photo;
        }
        $clean = ltrim($photo, '/');
        if (str_contains($clean, '/')) {
            return base_url($clean);
        }
        foreach (self::USER_PHOTO_PATHS as $folder) {
            if (is_file(FCPATH . $folder . $clean)) {
                return base_url($folder . $clean);
            }
        }
        return base_url(self::USER_PHOTO_PATHS[0] . $clean);
    }

    private function resolveUserMapByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (empty($ids) || !$this->db->tableExists('users')) {
            return [];
        }
        return $this->queryUsersTable('id', $ids, 'id');
    }

    private function resolveUserMapByUsernames(array $usernames): array
    {
        $usernames = array_values(array_unique(array_filter(array_map('trim', $usernames))));
        if (empty($usernames) || !$this->db->tableExists('users')) {
            return [];
        }
        return $this->queryUsersTable('username', $usernames, 'username');
    }

    private function queryUsersTable(string $whereCol, array $values, string $keyCol): array
    {
        $tableCols = $this->db->getFieldNames('users');
        if (!in_array($whereCol, $tableCols, true)) {
            return [];
        }

        $candidates = [
            'id', 'username', 'email', 'active', 'created_at',
            'firstname', 'lastname', 'first_name', 'last_name',
            'nombre', 'apellidos', 'fullname', 'name',
            'foto', 'photo', 'avatar', 'image', 'picture', 'profile_image',
        ];
        $select = array_values(array_intersect($candidates, $tableCols));

        $rows = $this->db->table('users')
            ->select(implode(', ', $select))
            ->whereIn($whereCol, $values)
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $first    = trim((string) ($row['firstname'] ?? $row['first_name'] ?? $row['nombre'] ?? ''));
            $last     = trim((string) ($row['lastname'] ?? $row['last_name'] ?? $row['apellidos'] ?? ''));
            $fullName = trim($first . ' ' . $last) ?: trim((string) ($row['fullname'] ?? $row['name'] ?? ''));
            $rawPhoto = $row['foto'] ?? $row['photo'] ?? $row['avatar'] ?? $row['image'] ?? $row['picture'] ?? $row['profile_image'] ?? '';

            $key       = $keyCol === 'id' ? (int) $row['id'] : (string) $row['username'];
            $map[$key] = [
                'found'      => true,
                'id'         => (int) ($row['id'] ?? 0),
                'username'   => (string) ($row['username'] ?? ''),
                'full_name'  => $fullName !== '' ? $fullName : (string) ($row['username'] ?? ''),
                'email'      => (string) ($row['email'] ?? ''),
                'avatar_url' => $this->resolveAvatarUrl((string) $rawPhoto),
                'active'     => array_key_exists('active', $row) ? ((int) $row['active'] === 1) : null,
                'created_at' => (string) ($row['created_at'] ?? ''),
            ];
        }

        return $map;
    }
}