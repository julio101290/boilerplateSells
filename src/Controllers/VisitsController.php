<?php

namespace julio101290\boilerplatesells\Controllers;

use App\Controllers\BaseController;
use Config\Database;
use julio101290\boilerplatebranchoffice\Models\BranchofficesModel;
use julio101290\boilerplatebranchoffice\Models\UsuariosSucursalModel;
use julio101290\boilerplatesells\Models\ProspectAttachmentsModel;
use julio101290\boilerplatesells\Models\ProspectProjectsModel;
use julio101290\boilerplatesells\Models\ProspectsModel;
use julio101290\boilerplatesells\Models\ProspectVisitsModel;

class VisitsController extends BaseController
{
    public const PERMISSION_VIEW_ALL = 'visits-view-all-permission';

    private const USER_PHOTO_PATHS = [
        'images/users/',
        'uploads/users/',
        'img/users/',
        'assets/img/users/',
        'assets/img/',
    ];

    protected $db;
    protected $branchoffices;
    protected $usuariosSucursal;
    protected $visits;
    protected $prospects;
    protected $projects;
    protected $attachments;

    public function __construct()
    {
        $this->db               = Database::connect();
        $this->branchoffices    = new BranchofficesModel();
        $this->usuariosSucursal = new UsuariosSucursalModel();
        $this->visits           = new ProspectVisitsModel();
        $this->prospects        = new ProspectsModel();
        $this->projects         = new ProspectProjectsModel();
        $this->attachments      = new ProspectAttachmentsModel();
        helper(['menu', 'auth']);
    }

    /* =========================================================================
     * ACCESS CONTROL HELPERS
     * ========================================================================= */

    private function canViewAllVisits(): bool
    {
        return function_exists('has_permission') && has_permission(self::PERMISSION_VIEW_ALL);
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

    private function getBranchMap(array $branches): array
    {
        $map = [];
        foreach ($branches as $b) {
            $map[(int) $b['id']] = $b;
        }
        return $map;
    }

    private function getAuthorizedBranchIds(): array
    {
        $ids = array_map(static fn ($b) => (int) $b['id'], $this->getUserBranches());
        return empty($ids) ? [0] : $ids;
    }

    private function getBranchVisitSellers(array $branchIds): array
    {
        if (empty($branchIds)) {
            return [];
        }

        $rows = $this->db->table('prospect_visits')
            ->select('DISTINCT(created_by) AS uid', false)
            ->where('deleted_at', null)
            ->whereIn('branch_id', $branchIds)
            ->get()
            ->getResultArray();

        $uids    = array_map('intval', array_column($rows, 'uid'));
        $userMap = $this->resolveUserMapByIds($uids);

        return array_values($userMap);
    }

    /* =========================================================================
     * VIEWS
     * ========================================================================= */

    public function index()
    {
        $branches   = $this->getUserBranches();
        $canViewAll = $this->canViewAllVisits();
        $sellers    = $canViewAll ? $this->getBranchVisitSellers(array_column($branches, 'id')) : [];

        $data = [
            'title'      => lang('visits.title'),
            'subtitle'   => lang('visits.subtitle'),
            'branches'   => $branches,
            'canViewAll' => $canViewAll,
            'sellers'    => $sellers,
        ];

        return view('julio101290\boilerplatesells\Views\visits', $data);
    }

    public function show($id = null)
    {
        $visitId    = (int) $id;
        $branchIds  = $this->getAuthorizedBranchIds();
        $canViewAll = $this->canViewAllVisits();

        $builder = $this->db->table('prospect_visits v')
            ->select('v.*, p.business_name, p.status AS current_prospect_status, pr.title AS project_title, pr.latitude AS project_lat, pr.longitude AS project_lng')
            ->join('prospects p', 'p.id = v.prospect_id', 'left')
            ->join('prospect_projects pr', 'pr.id = v.project_id', 'left')
            ->where('v.id', $visitId)
            ->where('v.deleted_at', null)
            ->whereIn('v.branch_id', $branchIds);

        if (!$canViewAll) {
            $builder->where('v.created_by', (int) user()->id);
        }

        $visit = $builder->get()->getRowArray();

        if (!$visit) {
            return redirect()->to(base_url('admin/visits'))->with('error', lang('visits.msg.not_found'));
        }

        $branchMap = $this->getBranchMap($this->getUserBranches());
        $userMap   = $this->resolveUserMapByIds([(int) $visit['created_by']]);
        $userInfo  = $userMap[(int) $visit['created_by']] ?? [
            'found'      => false,
            'id'         => (int) $visit['created_by'],
            'username'   => '#' . $visit['created_by'],
            'full_name'  => '#' . $visit['created_by'],
            'email'      => '',
            'avatar_url' => '',
            'active'     => null,
            'created_at' => '',
        ];

        $rawImages = $this->attachments
            ->where('entity_type', 'visit')
            ->where('entity_id', $visitId)
            ->orderBy('id', 'ASC')
            ->findAll();

        $images = [];
        foreach ($rawImages as $img) {
            $images[] = [
                'id'            => (int) $img['id'],
                'url'           => base_url($img['file_path']),
                'original_name' => $img['original_name'] ?: basename($img['file_path']),
            ];
        }

        $visit['branch_name']       = $branchMap[(int) $visit['branch_id']]['name'] ?? ('#' . $visit['branch_id']);
        $visit['proximity_color']   = $this->resolveProximityColor($visit['latitude'], $visit['longitude'], $visit['distance_km']);
        $visit['formatted_date']    = $this->formatHumanDateTime((string) $visit['visit_date']);
        $visit['visit_type_title']  = $visit['visit_type'] === 'supply'
            ? lang('visits.visitTitles.supply')
            : lang('visits.visitTitles.followup');

        $data = [
            'title'    => $visit['visit_type_title'],
            'subtitle' => lang('visits.detailSubtitle'),
            'visit'    => $visit,
            'userInfo' => $userInfo,
            'images'   => $images,
        ];

        return view('julio101290\boilerplatesells\Views\visit_detail', $data);
    }

    /* =========================================================================
     * AJAX DATA (PAGINATED TABLE + 3 DOUGHNUT CHARTS)
     * ========================================================================= */

    public function getListData()
    {
        $branchIds  = $this->getAuthorizedBranchIds();
        $canViewAll = $this->canViewAllVisits();
        $reqBranch  = (int) ($this->request->getPost('branch_id') ?? 0);
        $reqSeller  = (int) ($this->request->getPost('seller_id') ?? 0);
        $dateFrom   = trim((string) ($this->request->getPost('date_from') ?? ''));
        $dateTo     = trim((string) ($this->request->getPost('date_to') ?? ''));
        $search     = trim((string) ($this->request->getPost('search') ?? ''));
        $visitType  = trim((string) ($this->request->getPost('visit_type') ?? ''));
        $statusSnap = trim((string) ($this->request->getPost('status_snapshot') ?? ''));
        $coordsOnly = trim((string) ($this->request->getPost('coords_filter') ?? ''));
        $page       = max(1, (int) ($this->request->getPost('page') ?? 1));
        $perPage    = max(10, min(50, (int) ($this->request->getPost('per_page') ?? 20)));

        $builder = $this->db->table('prospect_visits v')
            ->select('v.id, v.prospect_id, v.project_id, v.branch_id, v.visit_type, v.status_snapshot, v.visit_status, v.visit_date, v.latitude, v.longitude, v.distance_km, v.comments, v.created_by, p.business_name, pr.title AS project_title')
            ->join('prospects p', 'p.id = v.prospect_id', 'left')
            ->join('prospect_projects pr', 'pr.id = v.project_id', 'left')
            ->where('v.deleted_at', null)
            ->whereIn('v.branch_id', $branchIds);

        // Security scope: branch filter
        if ($reqBranch > 0) {
            if (!in_array($reqBranch, $branchIds, true)) {
                $builder->where('1 = 0', null, false);
            } else {
                $builder->where('v.branch_id', $reqBranch);
            }
        }

        // Security scope: user sees only own visits unless they have PERMISSION_VIEW_ALL
        if (!$canViewAll) {
            $builder->where('v.created_by', (int) user()->id);
        } elseif ($reqSeller > 0) {
            $builder->where('v.created_by', $reqSeller);
        }

        if ($dateFrom !== '') {
            $builder->where('v.visit_date >=', $dateFrom . ' 00:00:00');
        }
        if ($dateTo !== '') {
            $builder->where('v.visit_date <=', $dateTo . ' 23:59:59');
        }
        if (in_array($visitType, ['followup', 'supply'], true)) {
            $builder->where('v.visit_type', $visitType);
        }
        if (in_array($statusSnap, ['prospect', 'customer'], true)) {
            $builder->where('v.status_snapshot', $statusSnap);
        }
        if ($coordsOnly === 'with') {
            $builder->where('v.latitude IS NOT NULL', null, false)
                ->where('v.longitude IS NOT NULL', null, false);
        } elseif ($coordsOnly === 'without') {
            $builder->groupStart()
                ->where('v.latitude IS NULL', null, false)
                ->orWhere('v.longitude IS NULL', null, false)
                ->groupEnd();
        }
        if ($search !== '') {
            $builder->groupStart()
                ->like('p.business_name', $search)
                ->orLike('pr.title', $search)
                ->orLike('v.comments', $search)
                ->groupEnd();
        }

        $allRows   = $builder->orderBy('v.visit_date', 'DESC')->orderBy('v.id', 'DESC')->get()->getResultArray();
        $total     = count($allRows);
        $branchMap = $this->getBranchMap($this->getUserBranches());
        $userMap   = $this->resolveUserMapByIds(array_column($allRows, 'created_by'));

        // Aggregations for the 3 doughnut charts
        $typeCounts   = ['followup' => 0, 'supply' => 0];
        $statusCounts = ['prospect' => 0, 'customer' => 0];
        $userCounts   = [];

        foreach ($allRows as $r) {
            $t = $r['visit_type'] === 'supply' ? 'supply' : 'followup';
            $typeCounts[$t]++;

            $s = $r['status_snapshot'] === 'customer' ? 'customer' : 'prospect';
            $statusCounts[$s]++;

            $uid   = (int) $r['created_by'];
            $uName = $userMap[$uid]['full_name'] ?? ('#' . $uid);
            $userCounts[$uName] = ($userCounts[$uName] ?? 0) + 1;
        }
        arsort($userCounts);

        // Paginate slice for the table
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page       = min($page, $totalPages);
        $offset     = ($page - 1) * $perPage;
        $pageSlice  = array_slice($allRows, $offset, $perPage);

        $rows = [];
        foreach ($pageSlice as $r) {
            $uid       = (int) $r['created_by'];
            $hasCoords = !empty($r['latitude']) && !empty($r['longitude']);
            $uInfo     = $userMap[$uid] ?? [
                'found' => false, 'id' => $uid, 'username' => '#' . $uid,
                'full_name' => '#' . $uid, 'email' => '', 'avatar_url' => '',
                'active' => null, 'created_at' => '',
            ];

            $rows[] = [
                'id'              => (int) $r['id'],
                'prospect_id'     => (int) $r['prospect_id'],
                'project_id'      => (int) $r['project_id'],
                'branch_name'     => $branchMap[(int) $r['branch_id']]['name'] ?? ('#' . $r['branch_id']),
                'visit_date'      => $r['visit_date'],
                'formatted_date'  => $this->formatHumanDateTime((string) $r['visit_date']),
                'business_name'   => (string) ($r['business_name'] ?? ''),
                'visit_type'      => (string) $r['visit_type'],
                'status_snapshot' => (string) $r['status_snapshot'],
                'project_title'   => (string) ($r['project_title'] ?? ''),
                'has_coords'      => $hasCoords,
                'distance_km'     => $r['distance_km'] !== null ? number_format((float) $r['distance_km'], 3, '.', '') : '',
                'proximity_color' => $this->resolveProximityColor($r['latitude'], $r['longitude'], $r['distance_km']),
                'user_name'       => $uInfo['full_name'],
                'user_info'       => $uInfo,
            ];
        }

        return $this->response->setJSON([
            'status'     => 'success',
            'total'      => $total,
            'page'       => $page,
            'per_page'   => $perPage,
            'totalPages' => $totalPages,
            'rows'       => $rows,
            'charts'     => [
                'visit_types'   => $typeCounts,
                'client_status' => $statusCounts,
                'by_user'       => [
                    'labels' => array_keys($userCounts),
                    'values' => array_values($userCounts),
                ],
            ],
        ]);
    }

    /* =========================================================================
     * FORMATTING & USER PROFILE HELPERS
     * ========================================================================= */

    private function resolveProximityColor($lat, $lng, $distanceKm): string
    {
        if (empty($lat) || empty($lng)) {
            return 'red'; // No coordinates shared
        }
        if ($distanceKm === null || $distanceKm === '') {
            return 'dark'; // Coordinates shared, but project has no reference coords
        }
        return ((float) $distanceKm <= 0.5) ? 'green' : 'yellow';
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
        $mName  = lang('visits.months.' . $month);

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

        $tableCols  = $this->db->getFieldNames('users');
        $candidates = [
            'id', 'username', 'email', 'active', 'created_at',
            'firstname', 'lastname', 'first_name', 'last_name',
            'nombre', 'apellidos', 'fullname', 'name',
            'foto', 'photo', 'avatar', 'image', 'picture', 'profile_image',
        ];
        $select = array_values(array_intersect($candidates, $tableCols));

        $rows = $this->db->table('users')
            ->select(implode(', ', $select))
            ->whereIn('id', $ids)
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $first    = trim((string) ($row['firstname'] ?? $row['first_name'] ?? $row['nombre'] ?? ''));
            $last     = trim((string) ($row['lastname'] ?? $row['last_name'] ?? $row['apellidos'] ?? ''));
            $fullName = trim($first . ' ' . $last) ?: trim((string) ($row['fullname'] ?? $row['name'] ?? ''));
            $rawPhoto = $row['foto'] ?? $row['photo'] ?? $row['avatar'] ?? $row['image'] ?? $row['picture'] ?? $row['profile_image'] ?? '';

            $uid       = (int) $row['id'];
            $map[$uid] = [
                'found'      => true,
                'id'         => $uid,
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