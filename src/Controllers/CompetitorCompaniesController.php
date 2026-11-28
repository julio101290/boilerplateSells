<?php

namespace julio101290\boilerplatesells\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use Config\Database;
use julio101290\boilerplatebranchoffice\Models\BranchofficesModel;
use julio101290\boilerplatebranchoffice\Models\UsuariosSucursalModel;
use julio101290\boilerplatelog\Models\LogModel;
use julio101290\boilerplatesells\Models\CompetitorCompaniesModel;

class CompetitorCompaniesController extends BaseController
{
    use ResponseTrait;

    public const MODULE_ID = 'competitor_companies';

    private const TRACKED_FIELDS = ['branch_id', 'title'];

    private const USER_PHOTO_PATHS = [
        'images/users/',
        'uploads/users/',
        'img/users/',
        'assets/img/users/',
        'assets/img/',
    ];

    protected $db;
    protected $log;
    protected $branchoffices;
    protected $usuariosSucursal;
    protected $competitorCompanies;

    public function __construct()
    {
        $this->db                  = Database::connect();
        $this->log                 = new LogModel();
        $this->branchoffices       = new BranchofficesModel();
        $this->usuariosSucursal    = new UsuariosSucursalModel();
        $this->competitorCompanies = new CompetitorCompaniesModel();
        helper(['menu', 'auth']);
    }

    /* =========================================================================
     * BRANCH ACCESS HELPERS
     * ========================================================================= */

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

    /* =========================================================================
     * MAIN VIEW & GROUPED LIST DATA
     * ========================================================================= */

    public function index()
    {
        $branches = $this->getUserBranches();

        $data = [
            'title'    => lang('competitorCompanies.title'),
            'subtitle' => lang('competitorCompanies.subtitle'),
            'branches' => $branches,
        ];

        return view('julio101290\boilerplatesells\Views\competitor_companies', $data);
    }

    /**
     * Return competitor companies grouped by authorized branch with N° Prod and N° Items
     */
    public function getListData()
    {
        $branches  = $this->getUserBranches();
        $branchIds = empty($branches) ? [0] : array_map(static fn ($b) => (int) $b['id'], $branches);
        $search    = trim((string) ($this->request->getPost('search') ?? ''));

        $builder = $this->db->table('competitor_companies')
            ->select('id, company_id, branch_id, title, created_at, updated_at')
            ->where('deleted_at', null)
            ->whereIn('branch_id', $branchIds);

        if ($search !== '') {
            $builder->like('title', $search);
        }

        $companies = $builder->orderBy('title', 'ASC')->get()->getResultArray();

        // Compute N° Prod and N° Items from prospect_competitor_records
        $statsById   = [];
        $statsByName = [];

        if ($this->db->tableExists('prospect_competitor_records')) {
            $hasCompanyIdCol = $this->db->fieldExists('competitor_company_id', 'prospect_competitor_records');
            $selectCols      = $hasCompanyIdCol
                ? 'branch_id, competitor_company_id, supplier_name, items_count'
                : 'branch_id, supplier_name, items_count';

            $records = $this->db->table('prospect_competitor_records')
                ->select($selectCols)
                ->where('deleted_at', null)
                ->whereIn('branch_id', $branchIds)
                ->get()
                ->getResultArray();

            foreach ($records as $rec) {
                $bid   = (int) $rec['branch_id'];
                $items = (int) ($rec['items_count'] ?? 0);
                $ccId  = $hasCompanyIdCol ? (int) ($rec['competitor_company_id'] ?? 0) : 0;

                if ($ccId > 0) {
                    if (!isset($statsById[$ccId])) {
                        $statsById[$ccId] = ['prod' => 0, 'items' => 0];
                    }
                    $statsById[$ccId]['prod']++;
                    $statsById[$ccId]['items'] += $items;
                } else {
                    $key = $bid . '|' . mb_strtolower(trim((string) ($rec['supplier_name'] ?? '')));
                    if (!isset($statsByName[$key])) {
                        $statsByName[$key] = ['prod' => 0, 'items' => 0];
                    }
                    $statsByName[$key]['prod']++;
                    $statsByName[$key]['items'] += $items;
                }
            }
        }

        // Group items by branch preserving user's authorized branch list
        $grouped = [];
        foreach ($branches as $b) {
            $bid           = (int) $b['id'];
            $grouped[$bid] = [
                'branch_id'   => $bid,
                'branch_name' => $b['name'],
                'items'       => [],
            ];
        }

        foreach ($companies as $c) {
            $cid = (int) $c['id'];
            $bid = (int) $c['branch_id'];
            if (!isset($grouped[$bid])) {
                continue;
            }

            $nameKey   = $bid . '|' . mb_strtolower(trim((string) $c['title']));
            $prodCount = ($statsById[$cid]['prod'] ?? 0) + ($statsByName[$nameKey]['prod'] ?? 0);
            $itemCount = ($statsById[$cid]['items'] ?? 0) + ($statsByName[$nameKey]['items'] ?? 0);

            $grouped[$bid]['items'][] = [
                'id'          => $cid,
                'branch_id'   => $bid,
                'title'       => $c['title'],
                'prod_count'  => $prodCount,
                'items_count' => $itemCount,
                'created_at'  => $c['created_at'],
            ];
        }

        // If searching, hide branches without matches
        $groupsResult = array_values(array_filter(
            $grouped,
            static fn ($g) => $search === '' || !empty($g['items'])
        ));

        return $this->response->setJSON([
            'status' => 'success',
            'groups' => $groupsResult,
        ]);
    }

    /**
     * Read single Competitor Company
     */
    public function getCompetitorCompany()
    {
        $branchIds = $this->getAuthorizedBranchIds();
        $id        = (int) $this->request->getPost('id');

        $record = $this->competitorCompanies
            ->whereIn('branch_id', $branchIds)
            ->where('id', $id)
            ->first();

        return $this->response->setJSON($record ?? []);
    }

    /**
     * AJAX list for Select2 (filtered by branch)
     */
    public function getCompetitorCompaniesAjax()
    {
        $branchIds  = $this->getAuthorizedBranchIds();
        $postData   = $this->request->getPost();
        $branchId   = (int) ($postData['branch_id'] ?? 0);
        $searchTerm = trim((string) ($postData['searchTerm'] ?? ''));

        $response          = [];
        $response['token'] = csrf_hash();

        $builder = $this->competitorCompanies
            ->select('id, title')
            ->where('deleted_at', null)
            ->whereIn('branch_id', $branchIds);

        if ($branchId > 0) {
            $builder->where('branch_id', $branchId);
        }

        if ($searchTerm !== '') {
            $builder->like('title', $searchTerm);
        }

        $items = $builder->orderBy('title', 'ASC')->findAll(20);

        $data = [];
        foreach ($items as $item) {
            $data[] = [
                'id'   => $item['id'],
                'text' => $item['title'],
            ];
        }

        $response['data'] = $data;

        return $this->response->setJSON($response);
    }

    /**
     * Save or update Competitor Company with structured modification log
     */
    public function save()
    {
        $userId    = (int) user()->id;
        $userName  = user()->username;
        $branches  = $this->getUserBranches();
        $branchMap = $this->getBranchMap($branches);
        $post      = $this->request->getPost();
        $id        = (int) ($post['id'] ?? 0);
        $branchId  = (int) ($post['branch_id'] ?? 0);
        $title     = trim((string) ($post['title'] ?? ''));

        if (!isset($branchMap[$branchId])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => lang('competitorCompanies.msg.msg_unauthorized_branch'),
            ]);
        }

        $payload = [
            'company_id' => (int) ($branchMap[$branchId]['company_id'] ?? 0),
            'branch_id'  => $branchId,
            'title'      => $title,
        ];

        try {
            if ($id === 0) {
                $payload['created_by'] = $userId;
                $insertedId            = $this->competitorCompanies->insert($payload, true);

                if ($insertedId === false) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => implode(' ', $this->competitorCompanies->errors()),
                    ]);
                }

                $this->recordLog((int) $insertedId, [
                    'action' => 'created',
                    'data'   => [
                        'branch_id' => $payload['branch_id'],
                        'title'     => $payload['title'],
                    ],
                ], $userName);

                return $this->response->setJSON([
                    'status'  => 'success',
                    'id'      => (int) $insertedId,
                    'message' => lang('competitorCompanies.msg.msg_insert'),
                ]);
            }

            $previous = $this->competitorCompanies
                ->whereIn('branch_id', array_keys($branchMap))
                ->where('id', $id)
                ->first();

            if (!$previous) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => lang('competitorCompanies.msg.msg_get_fail'),
                ]);
            }

            $changes = $this->buildFieldChanges($previous, $payload);

            if ($this->competitorCompanies->update($id, $payload) === false) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => implode(' ', $this->competitorCompanies->errors()),
                ]);
            }

            $this->recordLog($id, [
                'action'  => 'updated',
                'changes' => $changes,
            ], $userName);

            return $this->response->setJSON([
                'status'  => 'success',
                'id'      => $id,
                'message' => lang('competitorCompanies.msg.msg_update'),
            ]);
        } catch (\Throwable $ex) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => lang('competitorCompanies.msg.msg_save_error') . ' ' . $ex->getMessage(),
            ]);
        }
    }

    /**
     * Delete Competitor Company
     */
    public function delete($id = null)
    {
        $branchIds = $this->getAuthorizedBranchIds();
        $recordId  = (int) $id;

        $record = $this->competitorCompanies
            ->whereIn('branch_id', $branchIds)
            ->where('id', $recordId)
            ->first();

        if (!$record || !$found = $this->competitorCompanies->delete($recordId)) {
            return $this->failNotFound(lang('competitorCompanies.msg.msg_get_fail'));
        }

        $this->recordLog($recordId, [
            'action' => 'deleted',
            'data'   => [
                'branch_id' => $record['branch_id'],
                'title'     => $record['title'],
            ],
        ], user()->username);

        return $this->respondDeleted($found, lang('competitorCompanies.msg.msg_delete'));
    }

    /* =========================================================================
     * AUDIT LOGS (READABLE + USER HOVER CARD)
     * ========================================================================= */

    public function getLogs()
    {
        $branchIds = $this->getAuthorizedBranchIds();
        $id        = (int) $this->request->getPost('id');

        $record = $this->competitorCompanies
            ->whereIn('branch_id', $branchIds)
            ->where('id', $id)
            ->first();

        if (!$record) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => lang('competitorCompanies.msg.msg_get_fail'),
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

        $branchMap = $this->getBranchMap($this->getUserBranches());
        $userMap   = $this->resolveUserMapByUsernames(array_column($rawLogs, 'user'));

        $formatted = [];
        foreach ($rawLogs as $row) {
            $parsed   = json_decode((string) $row['description'], true);
            $action   = is_array($parsed) ? ($parsed['action'] ?? 'text') : 'text';
            $username = (string) $row['user'];

            $meta = [
                'created' => ['label' => lang('competitorCompanies.actions.created'), 'badge' => 'badge-success', 'icon' => 'fas fa-plus-circle'],
                'updated' => ['label' => lang('competitorCompanies.actions.updated'), 'badge' => 'badge-warning', 'icon' => 'fas fa-edit'],
                'deleted' => ['label' => lang('competitorCompanies.actions.deleted'), 'badge' => 'badge-danger', 'icon' => 'fas fa-trash-alt'],
            ][$action] ?? ['label' => lang('competitorCompanies.actions.info'), 'badge' => 'badge-secondary', 'icon' => 'fas fa-info-circle'];

            $changes = [];
            if (!empty($parsed['changes']) && is_array($parsed['changes'])) {
                foreach ($parsed['changes'] as $field => $diff) {
                    $changes[] = [
                        'label' => $this->getFieldLabel($field),
                        'old'   => $this->formatFieldValue($field, $diff['old'] ?? '', $branchMap),
                        'new'   => $this->formatFieldValue($field, $diff['new'] ?? '', $branchMap),
                    ];
                }
            }

            $fields = [];
            if (empty($changes) && !empty($parsed['data']) && is_array($parsed['data'])) {
                foreach (self::TRACKED_FIELDS as $field) {
                    if (array_key_exists($field, $parsed['data'])) {
                        $fields[] = [
                            'label' => $this->getFieldLabel($field),
                            'value' => $this->formatFieldValue($field, $parsed['data'][$field], $branchMap),
                        ];
                    }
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
                'message'      => empty($changes) && empty($fields) ? lang('competitorCompanies.msg.msg_no_changes') : '',
            ];
        }

        return $this->response->setJSON([
            'status' => 'success',
            'record' => ['id' => $record['id'], 'title' => $record['title']],
            'data'   => $formatted,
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
            $oldVal = (string) ($previous[$field] ?? '');
            $newVal = (string) ($current[$field] ?? '');
            if ($oldVal !== $newVal) {
                $changes[$field] = ['old' => $oldVal, 'new' => $newVal];
            }
        }
        return $changes;
    }

    private function getFieldLabel(string $field): string
    {
        return [
            'branch_id' => lang('competitorCompanies.fields.branch'),
            'title'     => lang('competitorCompanies.fields.title'),
        ][$field] ?? ucfirst($field);
    }

    private function formatFieldValue(string $field, $value, array $branchMap): string
    {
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

    private function resolveUserMapByUsernames(array $usernames): array
    {
        $usernames = array_values(array_unique(array_filter(array_map('trim', $usernames))));
        if (empty($usernames) || !$this->db->tableExists('users')) {
            return [];
        }

        $tableCols = $this->db->getFieldNames('users');
        if (!in_array('username', $tableCols, true)) {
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
            ->whereIn('username', $usernames)
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $first    = trim((string) ($row['firstname'] ?? $row['first_name'] ?? $row['nombre'] ?? ''));
            $last     = trim((string) ($row['lastname'] ?? $row['last_name'] ?? $row['apellidos'] ?? ''));
            $fullName = trim($first . ' ' . $last) ?: trim((string) ($row['fullname'] ?? $row['name'] ?? ''));
            $rawPhoto = $row['foto'] ?? $row['photo'] ?? $row['avatar'] ?? $row['image'] ?? $row['picture'] ?? $row['profile_image'] ?? '';

            $key       = (string) $row['username'];
            $map[$key] = [
                'found'      => true,
                'id'         => (int) ($row['id'] ?? 0),
                'username'   => $key,
                'full_name'  => $fullName !== '' ? $fullName : $key,
                'email'      => (string) ($row['email'] ?? ''),
                'avatar_url' => $this->resolveAvatarUrl((string) $rawPhoto),
                'active'     => array_key_exists('active', $row) ? ((int) $row['active'] === 1) : null,
                'created_at' => (string) ($row['created_at'] ?? ''),
            ];
        }

        return $map;
    }
}