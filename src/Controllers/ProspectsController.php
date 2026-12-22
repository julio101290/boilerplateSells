<?php

namespace julio101290\boilerplatesells\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use Config\Database;
use julio101290\boilerplatecompanies\Models\EmpresasModel;
use julio101290\boilerplatecustumers\Models\CustumersModel;
use julio101290\boilerplatelog\Models\LogModel;
use julio101290\boilerplatesells\Models\CompetitorProductsModel;
use julio101290\boilerplatesells\Models\MarketSegmentationsModel;
use julio101290\boilerplatesells\Models\ProspectAttachmentsModel;
use julio101290\boilerplatesells\Models\ProspectCompetitorRecordsModel;
use julio101290\boilerplatesells\Models\ProspectProjectsModel;
use julio101290\boilerplatesells\Models\ProspectsModel;
use julio101290\boilerplatesells\Models\ProspectVisitsModel;
use julio101290\boilerplatesells\Models\SalesChannelsModel;
use julio101290\boilerplatebranchoffice\Models\BranchofficesModel;
use julio101290\boilerplatebranchoffice\Models\UsuariosSucursalModel;
use julio101290\boilerplatesells\Models\CompetitorCompaniesModel;

class ProspectsController extends BaseController {

    use ResponseTrait;

    public const MODULE_ID = 'prospects';
    public const PERMISSION_VIEW_ALL = 'prospects-view-all-permission';
    private const TRACKED_FIELDS = [
        'branch_id',
        'market_segmentation_id',
        'sales_channel_id',
        'business_name',
        'contact_name',
        'contact_email',
        'contact_phone',
        'purchasing_name',
        'purchasing_email',
        'purchasing_phone',
        'status',
        'customer_id',
        'latitude',
        'longitude',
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
    protected $prospects;
    protected $projects;
    protected $visits;
    protected $competitorRecords;
    protected $attachments;
    protected $customers;
    protected $segments;
    protected $channels;
    protected $competitorProducts;
    protected $branchoffices;
    protected $usuariosSucursal;
    protected $competitorCompanies;

    public function __construct() {
        $this->db = Database::connect();
        $this->log = new LogModel();
        $this->company = new EmpresasModel();
        $this->prospects = new ProspectsModel();
        $this->projects = new ProspectProjectsModel();
        $this->visits = new ProspectVisitsModel();
        $this->competitorRecords = new ProspectCompetitorRecordsModel();
        $this->attachments = new ProspectAttachmentsModel();
        $this->customers = new CustumersModel();
        $this->segments = new MarketSegmentationsModel();
        $this->channels = new SalesChannelsModel();
        $this->competitorProducts = new CompetitorProductsModel();
        $this->branchoffices = new BranchofficesModel();
        $this->usuariosSucursal = new UsuariosSucursalModel();
        $this->competitorCompanies = new CompetitorCompaniesModel();
        helper(['menu', 'auth']);
    }

    /* =========================================================================
     * ACCESS CONTROL & UPLOAD LIMIT HELPERS
     * ========================================================================= */

    private function canViewAllBranchProspects(): bool {
        return function_exists('has_permission') && has_permission(self::PERMISSION_VIEW_ALL);
    }

    private function getUserCompanyIds(): array {
        $companies = $this->company->mdlEmpresasPorUsuario((int) user()->id);
        return empty($companies) ? [0] : array_map('intval', array_column($companies, 'id'));
    }

    /**
     * Obtiene las sucursales autorizadas del usuario usando BranchofficesModel
     * y resuelve el idEmpresa correspondiente desde usuarios_sucursal.
     */
    private function getUserBranches(): array {
        $userId = (int) user()->id;

        $rows = $this->branchoffices->mdlSucursalesPorUsuario($userId);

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

        return $this->normalizeBranches($rows, $companyByBranch);
    }

    private function normalizeBranches(array $rows, array $companyByBranch = []): array {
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
                'id' => $id,
                'company_id' => $companyByBranch[$id] ?? (int) ($row['idEmpresa'] ?? $row['companie'] ?? 0),
                'code' => (string) ($row['key'] ?? ''),
                'name' => (string) ($row['name'] ?? ('Sucursal #' . $id)),
            ];
        }

        return array_values($normalized);
    }

    private function getBranchMap(array $branches): array {
        $map = [];
        foreach ($branches as $b) {
            $map[(int) $b['id']] = $b;
        }
        return $map;
    }

    private function getAuthorizedBranchIds(): array {
        $branches = $this->getUserBranches();
        $ids = array_map(static fn($b) => (int) $b['id'], $branches);
        return empty($ids) ? [0] : $ids;
    }

    /**
     * Find a prospect ensuring branch access AND owner restriction when user lacks view-all permission
     */
    private function findAuthorizedProspect(int $id): ?array {
        if ($id <= 0) {
            return null;
        }

        $branchIds = $this->getAuthorizedBranchIds();
        $builder = $this->prospects
                ->where('id', $id)
                ->whereIn('branch_id', $branchIds);

        if (!$this->canViewAllBranchProspects()) {
            $userId = (int) user()->id;
            $builder->groupStart()
                    ->where('created_by', $userId)
                    ->orWhere('assigned_user_id', $userId)
                    ->groupEnd();
        }

        return $builder->first();
    }

    private function parseIniSizeToBytes(string $size): int {
        $size = trim($size);
        if ($size === '' || $size === '0') {
            return 0;
        }

        $unit = strtolower(substr($size, -1));
        $bytes = (int) $size;

        switch ($unit) {
            case 'g':
                $bytes *= 1024;
            // no break
            case 'm':
                $bytes *= 1024;
            // no break
            case 'k':
                $bytes *= 1024;
        }

        return $bytes;
    }

    /**
     * Detecta si PHP descartó $_POST y $_FILES por exceder post_max_size.
     */
    private function isPostSizeExceeded(): bool {
        $contentLength = (int) ($this->request->getServer('CONTENT_LENGTH') ?? 0);
        if ($contentLength <= 0) {
            return false;
        }

        $postMaxBytes = $this->parseIniSizeToBytes((string) ini_get('post_max_size'));
        if ($postMaxBytes > 0 && $contentLength > $postMaxBytes) {
            return true;
        }

        return empty($_POST) && empty($_FILES);
    }

    private function postSizeExceededResponse() {
        $limit = ini_get('post_max_size') ?: '8M';
        return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Los archivos adjuntos superan el tamaño máximo permitido por el servidor (' . $limit . '). Intenta subir imágenes más ligeras o menos archivos a la vez.',
        ]);
    }

    /* =========================================================================
     * MAIN VIEWS
     * ========================================================================= */

    public function index() {
        $branches = $this->getUserBranches();
        $companyIds = $this->getUserCompanyIds();
        $canViewAll = $this->canViewAllBranchProspects();

        $sellers = [];
        if ($canViewAll && $this->db->tableExists('users')) {
            $sellers = $this->getBranchSellers(array_column($branches, 'id'));
        }

        $data = [
            'title' => lang('prospects.title'),
            'subtitle' => lang('prospects.subtitle'),
            'branches' => $branches,
            'segments' => $this->segments->whereIn('company_id', $companyIds)->orderBy('description', 'ASC')->findAll(),
            'channels' => $this->channels->whereIn('company_id', $companyIds)->orderBy('description', 'ASC')->findAll(),
            'canViewAll' => $canViewAll,
            'sellers' => $sellers,
            'currentUid' => (int) user()->id,
        ];

        return view('julio101290\boilerplatesells\Views\prospects', $data);
    }

    public function show($id = null) {
        $prospect = $this->findAuthorizedProspect((int) $id);
        if (!$prospect) {
            return redirect()->to(base_url('admin/prospects'))->with('error', lang('prospects.msg.msg_get_fail'));
        }

        $branches = $this->getUserBranches();
        $companyIds = $this->getUserCompanyIds();

        $data = [
            'title' => $prospect['business_name'],
            'subtitle' => lang('prospects.detailSubtitle'),
            'prospectId' => (int) $prospect['id'],
            'branches' => $branches,
            'segments' => $this->segments->whereIn('company_id', $companyIds)->orderBy('description', 'ASC')->findAll(),
            'channels' => $this->channels->whereIn('company_id', $companyIds)->orderBy('description', 'ASC')->findAll(),
            'competitorProducts' => $this->competitorProducts->whereIn('company_id', $companyIds)->orderBy('description', 'ASC')->findAll(),
            'competitorCompanies' => $this->competitorCompanies
                    ->where('branch_id', (int) $prospect['branch_id'])
                    ->orderBy('title', 'ASC')
                    ->findAll(),
            'canViewAll' => $this->canViewAllBranchProspects(),
        ];

        return view('julio101290\boilerplatesells\Views\prospect_detail', $data);
    }

    public function dashboard() {
        $branches = $this->getUserBranches();

        $data = [
            'title' => lang('prospects.dashboardTitle'),
            'subtitle' => lang('prospects.dashboardSubtitle'),
            'branches' => $branches,
            'canViewAll' => $this->canViewAllBranchProspects(),
            'year' => (int) date('Y'),
        ];

        return view('julio101290\boilerplatesells\Views\prospects_dashboard', $data);
    }

    /* =========================================================================
     * LISTING DATA (KPIS + TABS: PROSPECTS / CUSTOMERS / PROJECTS) + CSV EXPORT
     * ========================================================================= */

    public function getListData() {
        $filters = $this->parseListFilters();
        $branches = $this->getUserBranches();
        $branchMap = $this->getBranchMap($branches);

        $prospectRows = $this->buildProspectsFilterQuery($filters)->get()->getResultArray();
        $prospectIds = array_map('intval', array_column($prospectRows, 'id'));

        $projectRows = [];
        if (!empty($prospectIds)) {
            $projectRows = $this->db->table('prospect_projects p')
                    ->select('p.*, pr.business_name, pr.status AS prospect_status, pr.assigned_user_id')
                    ->join('prospects pr', 'pr.id = p.prospect_id')
                    ->where('p.deleted_at', null)
                    ->whereIn('p.prospect_id', $prospectIds)
                    ->orderBy('p.created_at', 'DESC')
                    ->get()
                    ->getResultArray();
        }

        $weekStart = date('Y-m-d 00:00:00', strtotime('monday this week'));
        $visitRows = [];
        if (!empty($prospectIds)) {
            $visitRows = $this->db->table('prospect_visits')
                    ->select('prospect_id, project_id, visit_date')
                    ->where('deleted_at', null)
                    ->whereIn('prospect_id', $prospectIds)
                    ->get()
                    ->getResultArray();
        }

        $projCountByProspect = [];
        $visitCountByProspect = [];
        $weekVisitsByProspect = [];
        $visitCountByProject = [];
        $weekVisitsByProject = [];

        foreach ($projectRows as $pr) {
            $pid = (int) $pr['prospect_id'];
            $projCountByProspect[$pid] = ($projCountByProspect[$pid] ?? 0) + 1;
        }

        foreach ($visitRows as $v) {
            $pid = (int) $v['prospect_id'];
            $prjId = (int) $v['project_id'];
            $visitCountByProspect[$pid] = ($visitCountByProspect[$pid] ?? 0) + 1;
            $visitCountByProject[$prjId] = ($visitCountByProject[$prjId] ?? 0) + 1;

            if ($v['visit_date'] >= $weekStart) {
                $weekVisitsByProspect[$pid] = ($weekVisitsByProspect[$pid] ?? 0) + 1;
                $weekVisitsByProject[$prjId] = ($weekVisitsByProject[$prjId] ?? 0) + 1;
            }
        }

        $userIds = array_values(array_unique(array_merge(
                                array_column($prospectRows, 'assigned_user_id'),
                                array_column($projectRows, 'created_by')
                        )));
        $userMap = $this->resolveUserMapByIds($userIds);

        $activeProspects = [];
        $customersList = [];
        $activeWithCoords = 0;
        $customerWithCoords = 0;

        foreach ($prospectRows as $row) {
            $pid = (int) $row['id'];
            $hasCoords = !empty($row['latitude']) && !empty($row['longitude']);
            $assigned = $userMap[(int) $row['assigned_user_id']] ?? ['full_name' => '#' . $row['assigned_user_id'], 'username' => ''];

            $item = [
                'id' => $pid,
                'business_name' => $row['business_name'],
                'branch_id' => (int) $row['branch_id'],
                'branch_name' => $branchMap[(int) $row['branch_id']]['name'] ?? ('#' . $row['branch_id']),
                'segment_name' => $row['segment_name'] ?? '',
                'channel_name' => $row['channel_name'] ?? '',
                'assigned_user' => $assigned['full_name'],
                'status' => $row['status'],
                'customer_id' => $row['customer_id'],
                'has_coords' => $hasCoords,
                'projects_count' => $projCountByProspect[$pid] ?? 0,
                'visits_count' => $visitCountByProspect[$pid] ?? 0,
                'week_visits' => $weekVisitsByProspect[$pid] ?? 0,
                'created_at' => $row['created_at'],
            ];

            if ($row['status'] === 'customer') {
                if ($hasCoords) {
                    $customerWithCoords++;
                }
                $customersList[] = $item;
            } else {
                if ($hasCoords) {
                    $activeWithCoords++;
                }
                $activeProspects[] = $item;
            }
        }

        $projectsList = [];
        $projectsWithCoords = 0;

        foreach ($projectRows as $pr) {
            $prjId = (int) $pr['id'];
            $hasCoords = !empty($pr['latitude']) && !empty($pr['longitude']);
            if ($hasCoords) {
                $projectsWithCoords++;
            }

            $projectsList[] = [
                'id' => $prjId,
                'prospect_id' => (int) $pr['prospect_id'],
                'business_name' => $pr['business_name'],
                'title' => $pr['title'],
                'branch_name' => $branchMap[(int) $pr['branch_id']]['name'] ?? ('#' . $pr['branch_id']),
                'potential_m3' => $pr['potential_m3'],
                'potential_blocks' => $pr['potential_blocks'],
                'has_coords' => $hasCoords,
                'visits_count' => $visitCountByProject[$prjId] ?? 0,
                'week_visits' => $weekVisitsByProject[$prjId] ?? 0,
                'created_at' => $pr['created_at'],
            ];
        }

        return $this->response->setJSON([
                    'status' => 'success',
                    'kpis' => [
                        'created_total' => count($prospectRows),
                        'active_total' => count($activeProspects),
                        'active_with_coords' => $activeWithCoords,
                        'closed_total' => count($customersList),
                        'closed_with_coords' => $customerWithCoords,
                        'projects_total' => count($projectsList),
                        'projects_with_coords' => $projectsWithCoords,
                    ],
                    'prospects' => $activeProspects,
                    'customers' => $customersList,
                    'projects' => $projectsList,
        ]);
    }

    public function exportCsv() {
        $filters = $this->parseListFilters();
        $branchMap = $this->getBranchMap($this->getUserBranches());
        $rows = $this->buildProspectsFilterQuery($filters)->get()->getResultArray();
        $userMap = $this->resolveUserMapByIds(array_column($rows, 'assigned_user_id'));

        $filename = 'prospects_' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'r+');
        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($handle, [
            'ID',
            lang('prospects.fields.business_name'),
            lang('prospects.fields.branch'),
            lang('prospects.fields.segment'),
            lang('prospects.fields.channel'),
            lang('prospects.fields.status'),
            lang('prospects.fields.assigned_user'),
            lang('prospects.fields.contact_name'),
            lang('prospects.fields.contact_phone'),
            lang('prospects.fields.contact_email'),
            lang('prospects.fields.latitude'),
            lang('prospects.fields.longitude'),
            lang('prospects.fields.created_at'),
        ]);

        foreach ($rows as $r) {
            $u = $userMap[(int) $r['assigned_user_id']] ?? ['full_name' => ''];
            fputcsv($handle, [
                $r['id'],
                $r['business_name'],
                $branchMap[(int) $r['branch_id']]['name'] ?? '',
                $r['segment_name'] ?? '',
                $r['channel_name'] ?? '',
                $r['status'],
                $u['full_name'],
                $r['contact_name'],
                $r['contact_phone'],
                $r['contact_email'],
                $r['latitude'],
                $r['longitude'],
                $r['created_at'],
            ]);
        }

        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return $this->response
                        ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
                        ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
                        ->setBody($csv);
    }

    private function parseListFilters(): array {
        $branchIds = $this->getAuthorizedBranchIds();
        $reqBranch = (int) ($this->request->getGetPost('branch_id') ?? 0);
        $reqSeller = (int) ($this->request->getGetPost('seller_id') ?? 0);
        $search = trim((string) ($this->request->getGetPost('search') ?? ''));
        $dateFrom = trim((string) ($this->request->getGetPost('date_from') ?? ''));
        $dateTo = trim((string) ($this->request->getGetPost('date_to') ?? ''));

        if ($reqBranch > 0 && !in_array($reqBranch, $branchIds, true)) {
            $reqBranch = -1;
        }

        return [
            'allowed_branches' => $branchIds,
            'branch_id' => $reqBranch,
            'seller_id' => $this->canViewAllBranchProspects() ? $reqSeller : (int) user()->id,
            'search' => $search,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];
    }

    private function buildProspectsFilterQuery(array $filters) {
        $builder = $this->db->table('prospects p')
                ->select('p.*, ms.description AS segment_name, sc.description AS channel_name')
                ->join('market_segmentations ms', 'ms.id = p.market_segmentation_id', 'left')
                ->join('sales_channels sc', 'sc.id = p.sales_channel_id', 'left')
                ->where('p.deleted_at', null)
                ->whereIn('p.branch_id', $filters['allowed_branches']);

        if ($filters['branch_id'] === -1) {
            $builder->where('1 = 0', null, false);
        } elseif ($filters['branch_id'] > 0) {
            $builder->where('p.branch_id', $filters['branch_id']);
        }

        if (!$this->canViewAllBranchProspects()) {
            $uid = (int) user()->id;
            $builder->groupStart()
                    ->where('p.created_by', $uid)
                    ->orWhere('p.assigned_user_id', $uid)
                    ->groupEnd();
        } elseif ($filters['seller_id'] > 0) {
            $builder->where('p.assigned_user_id', $filters['seller_id']);
        }

        if ($filters['date_from'] !== '') {
            $builder->where('p.created_at >=', $filters['date_from'] . ' 00:00:00');
        }
        if ($filters['date_to'] !== '') {
            $builder->where('p.created_at <=', $filters['date_to'] . ' 23:59:59');
        }

        if ($filters['search'] !== '') {
            $builder->groupStart()
                    ->like('p.business_name', $filters['search'])
                    ->orLike('p.contact_name', $filters['search'])
                    ->orLike('p.contact_phone', $filters['search'])
                    ->orLike('ms.description', $filters['search'])
                    ->groupEnd();
        }

        return $builder->orderBy('p.business_name', 'ASC');
    }

    /* =========================================================================
     * PROSPECT DETAIL JSON + CRUD + CONVERT TO CUSTOMER
     * ========================================================================= */

    public function getDetailData($id = null) {
        $prospect = $this->findAuthorizedProspect((int) $id);
        if (!$prospect) {
            return $this->response->setStatusCode(404)->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_get_fail'),
            ]);
        }

        $branchMap = $this->getBranchMap($this->getUserBranches());
        $segment = $this->segments->find($prospect['market_segmentation_id']);
        $channel = $this->channels->find($prospect['sales_channel_id']);
        $customer = !empty($prospect['customer_id']) ? $this->customers->find($prospect['customer_id']) : null;

        $projects = $this->projects
                ->where('prospect_id', $prospect['id'])
                ->orderBy('created_at', 'DESC')
                ->findAll();

        $visits = $this->db->table('prospect_visits v')
                ->select('v.*, pr.title AS project_title')
                ->join('prospect_projects pr', 'pr.id = v.project_id', 'left')
                ->where('v.prospect_id', $prospect['id'])
                ->where('v.deleted_at', null)
                ->orderBy('v.visit_date', 'DESC')
                ->get()
                ->getResultArray();

        $competitors = $this->db->table('prospect_competitor_records cr')
                ->select('cr.*, cp.code AS product_code, cp.description AS product_name, cc.title AS company_title')
                ->join('competitor_products cp', 'cp.id = cr.competitor_product_id', 'left')
                ->join('competitor_companies cc', 'cc.id = cr.competitor_company_id', 'left')
                ->where('cr.prospect_id', $prospect['id'])
                ->where('cr.deleted_at', null)
                ->orderBy('cr.record_date', 'DESC')
                ->orderBy('cr.id', 'DESC')
                ->get()
                ->getResultArray();

        $allAttachments = $this->attachments
                ->where('prospect_id', $prospect['id'])
                ->orderBy('id', 'ASC')
                ->findAll();

        $attByProject = [];
        $attByVisit = [];
        $attByCompetitor = [];
        foreach ($allAttachments as $att) {
            $item = [
                'id' => $att['id'],
                'url' => base_url($att['file_path']),
                'original_name' => $att['original_name'],
            ];
            if ($att['entity_type'] === 'project') {
                $attByProject[(int) $att['entity_id']][] = $item;
            } elseif ($att['entity_type'] === 'visit') {
                $attByVisit[(int) $att['entity_id']][] = $item;
            } elseif ($att['entity_type'] === 'competitor') {
                $attByCompetitor[(int) $att['entity_id']][] = $item;
            }
        }

        $weekStart = date('Y-m-d 00:00:00', strtotime('monday this week'));
        $vTotal = [];
        $vWeek = [];
        foreach ($visits as &$v) {
            $prjId = (int) $v['project_id'];
            $vTotal[$prjId] = ($vTotal[$prjId] ?? 0) + 1;
            if ($v['visit_date'] >= $weekStart) {
                $vWeek[$prjId] = ($vWeek[$prjId] ?? 0) + 1;
            }
            $v['images'] = $attByVisit[(int) $v['id']] ?? [];
        }
        unset($v);

        foreach ($projects as &$p) {
            $prjId = (int) $p['id'];
            $p['visits_count'] = $vTotal[$prjId] ?? 0;
            $p['week_visits'] = $vWeek[$prjId] ?? 0;
            $p['images'] = $attByProject[$prjId] ?? [];
        }
        unset($p);

        $userIds = array_values(array_unique(array_filter(array_merge(
                                        [(int) $prospect['assigned_user_id'], (int) $prospect['created_by']],
                                        array_column($competitors, 'created_by'),
                                        array_column($visits, 'created_by')
                                ))));
        $userMap = $this->resolveUserMapByIds($userIds);

        foreach ($competitors as &$c) {
            $cid = (int) $c['id'];
            $numPrice = (float) ($c['price'] ?? 0);
            $fmtPrice = '$' . number_format($numPrice, (fmod($numPrice, 1.0) === 0.0) ? 0 : 2);
            $detail = trim((string) ($c['price_detail'] ?? ''));
            $c['provider_name'] = $c['company_title'] ?: $c['supplier_name'];
            $c['price_display'] = $detail !== '' ? ($fmtPrice . ' ' . $detail) : $fmtPrice;
            $c['images'] = $attByCompetitor[$cid] ?? [];
            $c['images_count'] = count($c['images']);
            $c['user_name'] = $userMap[(int) $c['created_by']]['full_name'] ?? ('#' . $c['created_by']);
        }
        unset($c);

        $prospect['branch_name'] = $branchMap[(int) $prospect['branch_id']]['name'] ?? ('#' . $prospect['branch_id']);
        $prospect['segment_name'] = $segment['description'] ?? '';
        $prospect['channel_name'] = $channel['description'] ?? '';
        $prospect['assigned_user'] = $userMap[(int) $prospect['assigned_user_id']] ?? ['full_name' => '', 'username' => '', 'avatar_url' => ''];
        $prospect['customer'] = $customer;

        return $this->response->setJSON([
                    'status' => 'success',
                    'prospect' => $prospect,
                    'projects' => $projects,
                    'visits' => $visits,
                    'competitors' => $competitors,
        ]);
    }

    public function getProspect() {
        $id = (int) $this->request->getPost('id');
        $prospect = $this->findAuthorizedProspect($id);

        if (!$prospect) {
            return $this->response->setStatusCode(404)->setJSON([]);
        }

        return $this->response->setJSON($prospect);
    }

    public function save() {
        $userId = (int) user()->id;
        $userName = user()->username;
        $branches = $this->getUserBranches();
        $branchMap = $this->getBranchMap($branches);
        $post = $this->request->getPost();
        $id = (int) ($post['id'] ?? 0);
        $branchId = (int) ($post['branch_id'] ?? 0);

        if (!isset($branchMap[$branchId])) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_unauthorized_branch'),
            ]);
        }

        $companyId = (int) ($branchMap[$branchId]['company_id'] ?: ($this->getUserCompanyIds()[0] ?? 0));

        $payload = [
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'market_segmentation_id' => (int) ($post['market_segmentation_id'] ?? 0),
            'sales_channel_id' => (int) ($post['sales_channel_id'] ?? 0),
            'business_name' => trim((string) ($post['business_name'] ?? '')),
            'contact_name' => trim((string) ($post['contact_name'] ?? '')),
            'contact_email' => trim((string) ($post['contact_email'] ?? '')) ?: null,
            'contact_phone' => trim((string) ($post['contact_phone'] ?? '')),
            'purchasing_name' => trim((string) ($post['purchasing_name'] ?? '')) ?: null,
            'purchasing_email' => trim((string) ($post['purchasing_email'] ?? '')) ?: null,
            'purchasing_phone' => trim((string) ($post['purchasing_phone'] ?? '')) ?: null,
            'latitude' => ($post['latitude'] ?? '') !== '' ? (float) $post['latitude'] : null,
            'longitude' => ($post['longitude'] ?? '') !== '' ? (float) $post['longitude'] : null,
            'address' => trim((string) ($post['address'] ?? '')) ?: null,
            'deadline_date' => trim((string) ($post['deadline_date'] ?? '')) ?: date('Y-m-d', strtotime('+30 days')),
        ];

        try {
            if ($id === 0) {
                $payload['status'] = 'prospect';
                $payload['assigned_user_id'] = $userId;
                $payload['created_by'] = $userId;

                $insertedId = $this->prospects->insert($payload, true);
                if ($insertedId === false) {
                    return $this->response->setJSON([
                                'status' => 'error',
                                'message' => implode(' ', $this->prospects->errors()),
                    ]);
                }

                $this->recordLog((int) $insertedId, [
                    'action' => 'created',
                    'data' => $payload,
                        ], $userName);

                return $this->response->setJSON([
                            'status' => 'success',
                            'id' => (int) $insertedId,
                            'message' => lang('prospects.msg.msg_insert'),
                ]);
            }

            $previous = $this->findAuthorizedProspect($id);
            if (!$previous) {
                return $this->response->setJSON([
                            'status' => 'error',
                            'message' => lang('prospects.msg.msg_get_fail'),
                ]);
            }

            $changes = $this->buildFieldChanges($previous, $payload);

            if ($this->prospects->update($id, $payload) === false) {
                return $this->response->setJSON([
                            'status' => 'error',
                            'message' => implode(' ', $this->prospects->errors()),
                ]);
            }

            $this->recordLog($id, [
                'action' => 'updated',
                'changes' => $changes,
                    ], $userName);

            return $this->response->setJSON([
                        'status' => 'success',
                        'id' => $id,
                        'message' => lang('prospects.msg.msg_update'),
            ]);
        } catch (\Throwable $ex) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_save_error') . ' ' . $ex->getMessage(),
            ]);
        }
    }

    /**
     * Convert Prospect to Customer inside CustumersModel and link customer_id
     */
    public function convertToCustomer() {
        $post = $this->request->getPost();
        $prospectId = (int) ($post['prospect_id'] ?? 0);
        $prospect = $this->findAuthorizedProspect($prospectId);

        if (!$prospect) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_get_fail'),
            ]);
        }

        if (!empty($prospect['customer_id'])) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_already_customer'),
            ]);
        }

        $branchMap = $this->getBranchMap($this->getUserBranches());
        $companyId = (int) ($prospect['company_id'] ?: ($branchMap[(int) $prospect['branch_id']]['company_id'] ?? 0));
        if ($companyId <= 0) {
            $companyId = (int) ($this->getUserCompanyIds()[0] ?? 1);
        }

        $contactParts = preg_split('/\s+/', trim((string) ($post['firstname'] ?? $prospect['contact_name'])), 2);
        $firstname = trim((string) ($post['firstname'] ?? ($contactParts[0] ?? '')));
        $lastname = trim((string) ($post['lastname'] ?? ($contactParts[1] ?? '')));

        $customerData = [
            'idEmpresa' => $companyId,
            'firstname' => $firstname,
            'lastname' => $lastname,
            'razonSocial' => trim((string) ($post['razonSocial'] ?? $prospect['business_name'])),
            'taxID' => trim((string) ($post['taxID'] ?? '')),
            'email' => trim((string) ($post['email'] ?? $prospect['contact_email'] ?? '')),
            'direction' => trim((string) ($post['direction'] ?? $prospect['address'] ?? '')),
            'codigoPostal' => trim((string) ($post['codigoPostal'] ?? '')),
            'regimenFiscal' => trim((string) ($post['regimenFiscal'] ?? '')),
            'usoCFDI' => trim((string) ($post['usoCFDI'] ?? '')),
            'formaPago' => trim((string) ($post['formaPago'] ?? '')),
            'metodoPago' => trim((string) ($post['metodoPago'] ?? '')),
        ];

        $this->db->transBegin();

        try {
            $customerId = $this->customers->insert($customerData, true);
            if ($customerId === false) {
                $this->db->transRollback();
                return $this->response->setJSON([
                            'status' => 'error',
                            'message' => implode(' ', $this->customers->errors()),
                ]);
            }

            $this->prospects->update($prospectId, [
                'customer_id' => (int) $customerId,
                'status' => 'customer',
                'converted_at' => date('Y-m-d H:i:s'),
            ]);

            $this->recordLog($prospectId, [
                'action' => 'converted',
                'changes' => [
                    'status' => ['old' => $prospect['status'], 'new' => 'customer'],
                    'customer_id' => ['old' => '', 'new' => (string) $customerId],
                ],
                'data' => [
                    'customer_id' => (int) $customerId,
                    'razonSocial' => $customerData['razonSocial'],
                    'taxID' => $customerData['taxID'],
                ],
                    ], user()->username);

            $this->db->transCommit();

            return $this->response->setJSON([
                        'status' => 'success',
                        'customer_id' => (int) $customerId,
                        'message' => lang('prospects.msg.msg_converted'),
            ]);
        } catch (\Throwable $ex) {
            $this->db->transRollback();
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_save_error') . ' ' . $ex->getMessage(),
            ]);
        }
    }

    public function delete($id = null) {
        $prospect = $this->findAuthorizedProspect((int) $id);
        if (!$prospect || !$found = $this->prospects->delete((int) $id)) {
            return $this->failNotFound(lang('prospects.msg.msg_get_fail'));
        }

        $this->recordLog((int) $id, [
            'action' => 'deleted',
            'data' => [
                'branch_id' => $prospect['branch_id'],
                'business_name' => $prospect['business_name'],
                'contact_name' => $prospect['contact_name'],
            ],
                ], user()->username);

        return $this->respondDeleted($found, lang('prospects.msg.msg_delete'));
    }

    /* =========================================================================
     * PROJECTS, VISITS & COMPETITOR PRODUCTS + MULTI-IMAGE UPLOAD
     * ========================================================================= */

    public function saveProject() {
        if ($this->isPostSizeExceeded()) {
            return $this->postSizeExceededResponse();
        }

        $post = $this->request->getPost();
        $prospectId = (int) ($post['prospect_id'] ?? 0);

        if ($prospectId <= 0) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'No se recibió el identificador del prospecto. Recarga la página e intenta nuevamente.',
            ]);
        }

        $prospect = $this->findAuthorizedProspect($prospectId);
        if (!$prospect) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_get_fail'),
            ]);
        }

        $payload = [
            'prospect_id' => $prospectId,
            'company_id' => $prospect['company_id'],
            'branch_id' => $prospect['branch_id'],
            'title' => trim((string) ($post['title'] ?? '')),
            'potential_m3' => ($post['potential_m3'] ?? '') !== '' ? (float) $post['potential_m3'] : null,
            'potential_blocks' => ($post['potential_blocks'] ?? '') !== '' ? (int) $post['potential_blocks'] : null,
            'latitude' => ($post['latitude'] ?? '') !== '' ? (float) $post['latitude'] : null,
            'longitude' => ($post['longitude'] ?? '') !== '' ? (float) $post['longitude'] : null,
            'address' => trim((string) ($post['address'] ?? '')) ?: null,
            'status' => 'active',
            'created_by' => (int) user()->id,
        ];

        $projectId = $this->projects->insert($payload, true);
        if ($projectId === false) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => implode(' ', $this->projects->errors()),
            ]);
        }

        $uploadWarnings = [];
        $uploadedCount = $this->storeUploadedImages($prospectId, 'project', (int) $projectId, false, $uploadWarnings);

        $this->recordLog($prospectId, [
            'action' => 'project_added',
            'data' => [
                'title' => $payload['title'],
                'potential_m3' => $payload['potential_m3'],
                'potential_blocks' => $payload['potential_blocks'],
                'images_count' => $uploadedCount,
            ],
                ], user()->username);

        $message = lang('prospects.msg.msg_project_saved');
        if (!empty($uploadWarnings)) {
            $message .= ' (Aviso en imágenes: ' . implode(' ', $uploadWarnings) . ')';
        }

        return $this->response->setJSON([
                    'status' => 'success',
                    'project_id' => (int) $projectId,
                    'message' => $message,
        ]);
    }

    public function saveVisit() {
        if ($this->isPostSizeExceeded()) {
            return $this->postSizeExceededResponse();
        }

        $post = $this->request->getPost();
        $prospectId = (int) ($post['prospect_id'] ?? 0);
        $projectId = (int) ($post['project_id'] ?? 0);

        // Respaldo seguro: si el modal perdió prospect_id pero envió project_id, resolverlo antes de validar permisos
        if ($prospectId <= 0 && $projectId > 0) {
            $fallbackProject = $this->projects->select('prospect_id')->find($projectId);
            if ($fallbackProject) {
                $prospectId = (int) $fallbackProject['prospect_id'];
            }
        }

        if ($prospectId <= 0) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'No se recibió el identificador del prospecto. Recarga la página e intenta nuevamente.',
            ]);
        }

        $prospect = $this->findAuthorizedProspect($prospectId);
        if (!$prospect) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_get_fail'),
            ]);
        }

        $project = $this->projects
                ->where('id', $projectId)
                ->where('prospect_id', $prospectId)
                ->first();

        if (!$project) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_project_required'),
            ]);
        }

        $lat = ($post['latitude'] ?? '') !== '' ? (float) $post['latitude'] : null;
        $lng = ($post['longitude'] ?? '') !== '' ? (float) $post['longitude'] : null;

        $refLat = !empty($project['latitude']) ? (float) $project['latitude'] : (!empty($prospect['latitude']) ? (float) $prospect['latitude'] : null);
        $refLng = !empty($project['longitude']) ? (float) $project['longitude'] : (!empty($prospect['longitude']) ? (float) $prospect['longitude'] : null);

        $distanceKm = ($lat !== null && $lng !== null && $refLat !== null && $refLng !== null) ? $this->calculateDistanceKm($refLat, $refLng, $lat, $lng) : null;

        $visitDateRaw = trim((string) ($post['visit_date'] ?? ''));
        $visitDate = $visitDateRaw !== '' ? date('Y-m-d H:i:s', strtotime($visitDateRaw)) : date('Y-m-d H:i:s');

        $payload = [
            'prospect_id' => $prospectId,
            'project_id' => $projectId,
            'company_id' => $prospect['company_id'],
            'branch_id' => $prospect['branch_id'],
            'visit_type' => trim((string) ($post['visit_type'] ?? 'followup')),
            'status_snapshot' => $prospect['status'] === 'customer' ? 'customer' : 'prospect',
            'visit_status' => trim((string) ($post['visit_status'] ?? 'completed')),
            'visit_date' => $visitDate,
            'latitude' => $lat,
            'longitude' => $lng,
            'distance_km' => $distanceKm,
            'comments' => trim((string) ($post['comments'] ?? '')) ?: null,
            'created_by' => (int) user()->id,
        ];

        $visitId = $this->visits->insert($payload, true);
        if ($visitId === false) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => implode(' ', $this->visits->errors()),
            ]);
        }

        $uploadWarnings = [];
        $uploadedCount = $this->storeUploadedImages($prospectId, 'visit', (int) $visitId, false, $uploadWarnings);

        $this->recordLog($prospectId, [
            'action' => 'visit_added',
            'data' => [
                'project_title' => $project['title'],
                'visit_type' => $payload['visit_type'],
                'visit_date' => $payload['visit_date'],
                'distance_km' => $distanceKm,
                'images_count' => $uploadedCount,
            ],
                ], user()->username);

        $message = lang('prospects.msg.msg_visit_saved');
        if (!empty($uploadWarnings)) {
            $message .= ' (Aviso en imágenes: ' . implode(' ', $uploadWarnings) . ')';
        }

        return $this->response->setJSON([
                    'status' => 'success',
                    'visit_id' => (int) $visitId,
                    'message' => $message,
        ]);
    }

    public function saveCompetitorRecord() {
        if ($this->isPostSizeExceeded()) {
            return $this->postSizeExceededResponse();
        }

        $post = $this->request->getPost();
        $prospectId = (int) ($post['prospect_id'] ?? 0);

        if ($prospectId <= 0) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'No se recibió el identificador del prospecto. Recarga la página e intenta nuevamente.',
            ]);
        }

        $prospect = $this->findAuthorizedProspect($prospectId);
        if (!$prospect) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_get_fail'),
            ]);
        }

        $branchIds = $this->getAuthorizedBranchIds();
        $companyIds = $this->getUserCompanyIds();

        $competitorCompanyId = (int) ($post['competitor_company_id'] ?? 0);
        $competitorProductId = (int) ($post['competitor_product_id'] ?? 0);

        $compCompany = $this->competitorCompanies
                ->where('id', $competitorCompanyId)
                ->whereIn('branch_id', $branchIds)
                ->first();

        if (!$compCompany) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_select_provider'),
            ]);
        }

        $compProduct = $this->competitorProducts
                ->where('id', $competitorProductId)
                ->whereIn('company_id', $companyIds)
                ->first();

        if (!$compProduct) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_select_product'),
            ]);
        }

        $comments = trim((string) ($post['comments'] ?? ''));
        $rawDate = trim((string) ($post['record_date'] ?? ''));
        $recordDate = $rawDate !== '' ? date('Y-m-d H:i:s', strtotime($rawDate)) : date('Y-m-d H:i:s');
        $rawPrice = preg_replace('/[^0-9.\-]/', '', (string) ($post['price'] ?? '0'));

        $payload = [
            'prospect_id' => $prospectId,
            'company_id' => $prospect['company_id'],
            'branch_id' => $prospect['branch_id'],
            'competitor_product_id' => $competitorProductId,
            'competitor_company_id' => $competitorCompanyId,
            'supplier_name' => $compCompany['title'],
            'price' => $rawPrice !== '' ? (float) $rawPrice : 0,
            'price_detail' => trim((string) ($post['price_detail'] ?? '')) ?: null,
            'our_offer' => $comments !== '' ? mb_substr($comments, 0, 255) : null,
            'items_count' => max(0, (int) ($post['items_count'] ?? 1)),
            'record_date' => $recordDate,
            'notes' => $comments !== '' ? $comments : null,
            'created_by' => (int) user()->id,
        ];

        $recordId = $this->competitorRecords->insert($payload, true);
        if ($recordId === false) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => implode(' ', $this->competitorRecords->errors()),
            ]);
        }

        $uploadWarnings = [];
        $uploadedCount = $this->storeUploadedImages($prospectId, 'competitor', (int) $recordId, true, $uploadWarnings);

        $this->recordLog($prospectId, [
            'action' => 'competitor_added',
            'data' => [
                'supplier_name' => $compCompany['title'],
                'product' => $compProduct['description'],
                'price' => $payload['price'],
                'items_count' => $payload['items_count'],
                'images_count' => $uploadedCount,
            ],
                ], user()->username);

        $this->log->save([
            'description' => json_encode([
                'action' => 'created',
                'data' => [
                    'prospect_id' => $prospectId,
                    'competitor_company_id' => $competitorCompanyId,
                    'competitor_product_id' => $competitorProductId,
                    'price' => $payload['price'],
                    'price_detail' => $payload['price_detail'],
                    'our_offer' => $payload['our_offer'],
                    'items_count' => $payload['items_count'],
                    'record_date' => $payload['record_date'],
                    'images_count' => $uploadedCount,
                ],
                    ], JSON_UNESCAPED_UNICODE),
            'user' => user()->username,
            'module' => CompetitorRecordsController::MODULE_ID,
            'idMovModule' => (int) $recordId,
        ]);

        $message = lang('prospects.msg.msg_competitor_saved');
        if (!empty($uploadWarnings)) {
            $message .= ' (Aviso en archivos: ' . implode(' ', $uploadWarnings) . ')';
        }

        return $this->response->setJSON([
                    'status' => 'success',
                    'id' => (int) $recordId,
                    'message' => $message,
        ]);
    }

    /**
     * Quick-create a Competitor Company directly from the Prospect detail modal
     */
    public function quickAddCompetitorCompany() {
        $post = $this->request->getPost();
        $branchId = (int) ($post['branch_id'] ?? 0);
        $title = trim((string) ($post['title'] ?? ''));
        $branchMap = $this->getBranchMap($this->getUserBranches());

        if (!isset($branchMap[$branchId])) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_unauthorized_branch'),
            ]);
        }

        if ($title === '') {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_provider_name_required'),
            ]);
        }

        $existing = $this->competitorCompanies
                ->where('branch_id', $branchId)
                ->where('LOWER(title)', mb_strtolower($title))
                ->first();

        if ($existing) {
            return $this->response->setJSON([
                        'status' => 'success',
                        'id' => (int) $existing['id'],
                        'title' => $existing['title'],
                        'message' => lang('prospects.msg.msg_provider_saved'),
            ]);
        }

        $payload = [
            'company_id' => (int) ($branchMap[$branchId]['company_id'] ?? 0),
            'branch_id' => $branchId,
            'title' => $title,
            'created_by' => (int) user()->id,
        ];

        $insertedId = $this->competitorCompanies->insert($payload, true);
        if ($insertedId === false) {
            return $this->response->setJSON([
                        'status' => 'error',
                        'message' => implode(' ', $this->competitorCompanies->errors()),
            ]);
        }

        $this->log->save([
            'description' => json_encode([
                'action' => 'created',
                'data' => ['branch_id' => $branchId, 'title' => $title],
                    ], JSON_UNESCAPED_UNICODE),
            'user' => user()->username,
            'module' => CompetitorCompaniesController::MODULE_ID,
            'idMovModule' => (int) $insertedId,
        ]);

        return $this->response->setJSON([
                    'status' => 'success',
                    'id' => (int) $insertedId,
                    'title' => $title,
                    'message' => lang('prospects.msg.msg_provider_saved'),
        ]);
    }

    private function storeUploadedImages(int $prospectId, string $entityType, int $entityId, bool $allowPdf = false, array &$warnings = []): int {
        $files = $this->request->getFileMultiple('images');
        if (empty($files)) {
            $single = $this->request->getFile('images');
            if ($single) {
                $files = [$single];
            }
        }

        if (empty($files)) {
            return 0;
        }

        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'];
        if ($allowPdf) {
            $allowedMimes[] = 'application/pdf';
        }

        $relativeDir = 'uploads/prospects/' . $entityType . 's/' . date('Y/m') . '/';
        $targetDir = FCPATH . $relativeDir;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $saved = 0;
        foreach ($files as $file) {
            if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            if ($file->getError() === UPLOAD_ERR_INI_SIZE || $file->getError() === UPLOAD_ERR_FORM_SIZE) {
                $warnings[] = $file->getClientName() . ' supera el límite de servidor (' . (ini_get('upload_max_filesize') ?: '2M') . ').';
                continue;
            }

            if (!$file->isValid() || $file->hasMoved()) {
                $warnings[] = $file->getClientName() . ' no se pudo cargar correctamente.';
                continue;
            }

            if (!in_array($file->getMimeType(), $allowedMimes, true)) {
                $warnings[] = $file->getClientName() . ' tiene un formato no permitido.';
                continue;
            }

            if ($file->getSizeByUnit('mb') > 10) {
                $warnings[] = $file->getClientName() . ' supera los 10 MB permitidos.';
                continue;
            }

            $newName = $file->getRandomName();
            $file->move($targetDir, $newName);

            $this->attachments->insert([
                'prospect_id' => $prospectId,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'file_path' => $relativeDir . $newName,
                'original_name' => $file->getClientName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'created_by' => (int) user()->id,
            ]);
            $saved++;
        }

        return $saved;
    }

    private function calculateDistanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadius * $c, 2);
    }

    /* =========================================================================
     * DASHBOARD DATA (KPIS, 12 MONTHS TABLE & 6 CHARTS)
     * ========================================================================= */

    public function getDashboardData() {
        $branches = $this->getUserBranches();
        $branchMap = $this->getBranchMap($branches);
        $allowedBranch = $this->getAuthorizedBranchIds();
        $reqBranch = (int) ($this->request->getGetPost('branch_id') ?? 0);
        $year = (int) ($this->request->getGetPost('year') ?? date('Y'));
        $canViewAll = $this->canViewAllBranchProspects();
        $uid = (int) user()->id;

        $activeBranches = $allowedBranch;
        if ($reqBranch > 0) {
            $activeBranches = in_array($reqBranch, $allowedBranch, true) ? [$reqBranch] : [0];
        }

        $yearStart = $year . '-01-01 00:00:00';
        $yearEnd = $year . '-12-31 23:59:59';

        $pBuilder = $this->db->table('prospects')
                ->select('id, branch_id, status, created_at, converted_at')
                ->where('deleted_at', null)
                ->whereIn('branch_id', $activeBranches)
                ->where('created_at >=', $yearStart)
                ->where('created_at <=', $yearEnd);

        if (!$canViewAll) {
            $pBuilder->groupStart()->where('created_by', $uid)->orWhere('assigned_user_id', $uid)->groupEnd();
        }
        $prospects = $pBuilder->get()->getResultArray();

        $ownedProspectIds = [];
        if (!$canViewAll) {
            $allOwned = $this->db->table('prospects')
                    ->select('id')
                    ->where('deleted_at', null)
                    ->whereIn('branch_id', $activeBranches)
                    ->groupStart()->where('created_by', $uid)->orWhere('assigned_user_id', $uid)->groupEnd()
                    ->get()
                    ->getResultArray();
            $ownedProspectIds = empty($allOwned) ? [0] : array_map('intval', array_column($allOwned, 'id'));
        }

        $prBuilder = $this->db->table('prospect_projects')
                ->select('id, branch_id, created_at')
                ->where('deleted_at', null)
                ->whereIn('branch_id', $activeBranches)
                ->where('created_at >=', $yearStart)
                ->where('created_at <=', $yearEnd);
        if (!$canViewAll) {
            $prBuilder->whereIn('prospect_id', $ownedProspectIds);
        }
        $projects = $prBuilder->get()->getResultArray();

        $vBuilder = $this->db->table('prospect_visits')
                ->select('id, branch_id, visit_type, status_snapshot, visit_date')
                ->where('deleted_at', null)
                ->whereIn('branch_id', $activeBranches)
                ->where('visit_date >=', $yearStart)
                ->where('visit_date <=', $yearEnd);
        if (!$canViewAll) {
            $vBuilder->whereIn('prospect_id', $ownedProspectIds);
        }
        $visits = $vBuilder->get()->getResultArray();

        $cBuilder = $this->db->table('prospect_competitor_records')
                ->select('id, branch_id, record_date, created_at')
                ->where('deleted_at', null)
                ->whereIn('branch_id', $activeBranches)
                ->where('record_date >=', $year . '-01-01')
                ->where('record_date <=', $year . '-12-31');
        if (!$canViewAll) {
            $cBuilder->whereIn('prospect_id', $ownedProspectIds);
        }
        $competitors = $cBuilder->get()->getResultArray();

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[$m] = [
                'month' => $m,
                'label' => lang('prospects.months.' . $m),
                'prospects' => 0,
                'customers' => 0,
                'projects' => 0,
                'visits' => 0,
                'competitors' => 0,
            ];
        }

        $branchLabels = [];
        $prospectsByBr = [];
        $customersByBr = [];
        $projectsByBr = [];
        $visitsByBr = [];

        foreach ($branches as $b) {
            if ($reqBranch > 0 && (int) $b['id'] !== $reqBranch) {
                continue;
            }
            $bid = (int) $b['id'];
            $branchLabels[$bid] = $b['name'];
            $prospectsByBr[$bid] = 0;
            $customersByBr[$bid] = 0;
            $projectsByBr[$bid] = 0;
            $visitsByBr[$bid] = 0;
        }

        $closedCount = 0;
        foreach ($prospects as $p) {
            $m = (int) date('n', strtotime($p['created_at']));
            $bid = (int) $p['branch_id'];
            $months[$m]['prospects']++;
            if (isset($prospectsByBr[$bid])) {
                $prospectsByBr[$bid]++;
            }
            if ($p['status'] === 'customer') {
                $closedCount++;
                $cm = !empty($p['converted_at']) ? (int) date('n', strtotime($p['converted_at'])) : $m;
                $months[$cm]['customers']++;
                if (isset($customersByBr[$bid])) {
                    $customersByBr[$bid]++;
                }
            }
        }

        foreach ($projects as $pr) {
            $m = (int) date('n', strtotime($pr['created_at']));
            $bid = (int) $pr['branch_id'];
            $months[$m]['projects']++;
            if (isset($projectsByBr[$bid])) {
                $projectsByBr[$bid]++;
            }
        }

        $visitTypes = ['followup' => 0, 'supply' => 0];
        $visitStatuses = ['prospect' => 0, 'customer' => 0, 'other' => 0];

        foreach ($visits as $v) {
            $m = (int) date('n', strtotime($v['visit_date']));
            $bid = (int) $v['branch_id'];
            $months[$m]['visits']++;
            if (isset($visitsByBr[$bid])) {
                $visitsByBr[$bid]++;
            }
            $vt = $v['visit_type'] ?? 'followup';
            $visitTypes[$vt] = ($visitTypes[$vt] ?? 0) + 1;

            $vs = $v['status_snapshot'] ?? 'other';
            if (isset($visitStatuses[$vs])) {
                $visitStatuses[$vs]++;
            } else {
                $visitStatuses['other']++;
            }
        }

        foreach ($competitors as $c) {
            $m = (int) date('n', strtotime($c['record_date'] ?: $c['created_at']));
            $months[$m]['competitors']++;
        }

        return $this->response->setJSON([
                    'status' => 'success',
                    'kpis' => [
                        'prospects' => count($prospects),
                        'customers' => $closedCount,
                        'projects' => count($projects),
                        'visits' => count($visits),
                        'competitors' => count($competitors),
                    ],
                    'months' => array_values($months),
                    'charts' => [
                        'branch_labels' => array_values($branchLabels),
                        'prospects_by_branch' => array_values($prospectsByBr),
                        'customers_by_branch' => array_values($customersByBr),
                        'projects_by_branch' => array_values($projectsByBr),
                        'visits_by_branch' => array_values($visitsByBr),
                        'visit_types' => $visitTypes,
                        'visit_statuses' => $visitStatuses,
                    ],
        ]);
    }

    /* =========================================================================
     * AUDIT LOGS (READABLE + USER PROFILE HOVER CARD)
     * ========================================================================= */

    public function getLogs() {
        $id = (int) $this->request->getPost('id');
        $prospect = $this->findAuthorizedProspect($id);

        if (!$prospect) {
            return $this->response->setStatusCode(404)->setJSON([
                        'status' => 'error',
                        'message' => lang('prospects.msg.msg_get_fail'),
                        'data' => [],
            ]);
        }

        $rawLogs = $this->log
                ->select('id, description, user, module, idMovModule, created_at')
                ->where('module', self::MODULE_ID)
                ->where('idMovModule', $id)
                ->orderBy('created_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->findAll();

        $usernames = array_column($rawLogs, 'user');
        $userMap = $this->resolveUserMapByUsernames($usernames);
        $branchMap = $this->getBranchMap($this->getUserBranches());

        $formatted = [];
        foreach ($rawLogs as $row) {
            $parsed = json_decode((string) $row['description'], true);
            $action = is_array($parsed) ? ($parsed['action'] ?? 'text') : 'text';
            $username = (string) $row['user'];

            $meta = [
                'created' => ['label' => lang('prospects.actions.created'), 'badge' => 'badge-success', 'icon' => 'fas fa-plus-circle'],
                'updated' => ['label' => lang('prospects.actions.updated'), 'badge' => 'badge-warning', 'icon' => 'fas fa-edit'],
                'converted' => ['label' => lang('prospects.actions.converted'), 'badge' => 'badge-primary', 'icon' => 'fas fa-user-check'],
                'project_added' => ['label' => lang('prospects.actions.project_added'), 'badge' => 'badge-info', 'icon' => 'fas fa-hard-hat'],
                'visit_added' => ['label' => lang('prospects.actions.visit_added'), 'badge' => 'badge-info', 'icon' => 'fas fa-map-marker-alt'],
                'competitor_added' => ['label' => lang('prospects.actions.competitor_added'), 'badge' => 'badge-dark', 'icon' => 'fas fa-boxes'],
                'deleted' => ['label' => lang('prospects.actions.deleted'), 'badge' => 'badge-danger', 'icon' => 'fas fa-trash-alt'],
                    ][$action] ?? ['label' => lang('prospects.actions.info'), 'badge' => 'badge-secondary', 'icon' => 'fas fa-info-circle'];

            $changes = [];
            if (!empty($parsed['changes']) && is_array($parsed['changes'])) {
                foreach ($parsed['changes'] as $field => $diff) {
                    $changes[] = [
                        'label' => lang('prospects.fields.' . $field) !== 'prospects.fields.' . $field ? lang('prospects.fields.' . $field) : ucfirst(str_replace('_', ' ', $field)),
                        'old' => $this->formatLogFieldValue($field, $diff['old'] ?? '', $branchMap),
                        'new' => $this->formatLogFieldValue($field, $diff['new'] ?? '', $branchMap),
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
                        'label' => lang('prospects.fields.' . $field) !== 'prospects.fields.' . $field ? lang('prospects.fields.' . $field) : ucfirst(str_replace('_', ' ', $field)),
                        'value' => $this->formatLogFieldValue($field, $val, $branchMap),
                    ];
                }
            }

            $formatted[] = [
                'id' => $row['id'],
                'created_at' => $row['created_at'],
                'user' => $username,
                'user_info' => $userMap[$username] ?? [
            'found' => false, 'id' => null, 'username' => $username,
            'full_name' => $username, 'email' => '', 'avatar_url' => '',
            'active' => null, 'created_at' => '',
                ],
                'action' => $action,
                'action_label' => $meta['label'],
                'badge_class' => $meta['badge'],
                'icon_class' => $meta['icon'],
                'changes' => $changes,
                'fields' => $fields,
                'message' => empty($changes) && empty($fields) ? lang('prospects.msg.msg_no_changes') : '',
            ];
        }

        return $this->response->setJSON([
                    'status' => 'success',
                    'record' => ['id' => $prospect['id'], 'business_name' => $prospect['business_name']],
                    'data' => $formatted,
        ]);
    }

    private function formatLogFieldValue(string $field, $value, array $branchMap): string {
        $str = trim((string) ($value ?? ''));
        if ($str === '') {
            return '';
        }
        if ($field === 'branch_id') {
            $id = (int) $str;
            return isset($branchMap[$id]) ? $branchMap[$id]['name'] : ('#' . $id);
        }
        return $str;
    }

    private function recordLog(int $idMovModule, array $payload, string $userName): void {
        $this->log->save([
            'description' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'user' => $userName,
            'module' => self::MODULE_ID,
            'idMovModule' => $idMovModule,
        ]);
    }

    private function buildFieldChanges(array $previous, array $current): array {
        $changes = [];
        foreach (self::TRACKED_FIELDS as $field) {
            if (!array_key_exists($field, $current)) {
                continue;
            }
            $oldVal = (string) ($previous[$field] ?? '');
            $newVal = (string) ($current[$field] ?? '');
            if ($oldVal !== $newVal) {
                $changes[$field] = ['old' => $oldVal, 'new' => $newVal];
            }
        }
        return $changes;
    }

    private function resolveAvatarUrl(?string $photo): string {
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

    private function getBranchSellers(array $branchIds): array {
        if (empty($branchIds)) {
            return [];
        }
        $rows = $this->db->table('prospects')
                ->select('DISTINCT(assigned_user_id) AS uid', false)
                ->where('deleted_at', null)
                ->whereIn('branch_id', $branchIds)
                ->get()
                ->getResultArray();

        $uids = array_map('intval', array_column($rows, 'uid'));
        $userMap = $this->resolveUserMapByIds($uids);

        return array_values($userMap);
    }

    private function resolveUserMapByIds(array $ids): array {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (empty($ids) || !$this->db->tableExists('users')) {
            return [];
        }
        return $this->queryUsersTable('id', $ids, 'id');
    }

    private function resolveUserMapByUsernames(array $usernames): array {
        $usernames = array_values(array_unique(array_filter(array_map('trim', $usernames))));
        if (empty($usernames) || !$this->db->tableExists('users')) {
            return [];
        }
        return $this->queryUsersTable('username', $usernames, 'username');
    }

    private function queryUsersTable(string $whereCol, array $values, string $keyCol): array {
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
            $first = trim((string) ($row['firstname'] ?? $row['first_name'] ?? $row['nombre'] ?? ''));
            $last = trim((string) ($row['lastname'] ?? $row['last_name'] ?? $row['apellidos'] ?? ''));
            $fullName = trim($first . ' ' . $last) ?: trim((string) ($row['fullname'] ?? $row['name'] ?? ''));
            $rawPhoto = $row['foto'] ?? $row['photo'] ?? $row['avatar'] ?? $row['image'] ?? $row['picture'] ?? $row['profile_image'] ?? '';

            $key = $keyCol === 'id' ? (int) $row['id'] : (string) $row['username'];
            $map[$key] = [
                'found' => true,
                'id' => (int) ($row['id'] ?? 0),
                'username' => (string) ($row['username'] ?? ''),
                'full_name' => $fullName !== '' ? $fullName : (string) ($row['username'] ?? ''),
                'email' => (string) ($row['email'] ?? ''),
                'avatar_url' => $this->resolveAvatarUrl((string) $rawPhoto),
                'active' => array_key_exists('active', $row) ? ((int) $row['active'] === 1) : null,
                'created_at' => (string) ($row['created_at'] ?? ''),
            ];
        }

        return $map;
    }
}
