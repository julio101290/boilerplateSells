<?php

namespace julio101290\boilerplatesells\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use Hermawan\DataTables\DataTable;
use julio101290\boilerplatecompanies\Models\EmpresasModel;
use julio101290\boilerplatelog\Models\LogModel;
use julio101290\boilerplatesells\Models\MarketSegmentationsModel;

class MarketSegmentationsController extends BaseController
{
    use ResponseTrait;

    /**
     * Module identifier stored in log.module
     */
    public const MODULE_ID = 'market_segmentations';

    /**
     * Fields tracked in the modification log
     */
    private const TRACKED_FIELDS = ['company_id', 'code', 'description'];

    protected $log;
    protected $marketSegmentations;
    protected $company;

    public function __construct()
    {
        $this->marketSegmentations = new MarketSegmentationsModel();
        $this->log                 = new LogModel();
        $this->company             = new EmpresasModel();
        helper('menu');
    }

    /**
     * Get company IDs assigned to the current authenticated user
     */
    private function getUserCompanyIds(): array
    {
        helper('auth');

        $userId    = user()->id;
        $companies = $this->company->mdlEmpresasPorUsuario($userId);

        if (empty($companies)) {
            return [0];
        }

        return array_map('intval', array_column($companies, 'id'));
    }

    /**
     * Write a structured entry into the module audit log
     */
    private function recordLog(int $idMovModule, array $payload, string $userName): void
    {
        $this->log->save([
            'description' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'user'        => $userName,
            'module'      => self::MODULE_ID,
            'idMovModule' => $idMovModule,
        ]);
    }

    /**
     * Build a diff of modified fields between previous and new data
     */
    private function buildFieldChanges(array $previous, array $current): array
    {
        $changes = [];

        foreach (self::TRACKED_FIELDS as $field) {
            $oldValue = (string) ($previous[$field] ?? '');
            $newValue = (string) ($current[$field] ?? '');

            if ($oldValue !== $newValue) {
                $changes[$field] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        return $changes;
    }

    /**
     * Decode a structured log entry (with fallback for legacy text + JSON entries)
     */
    private function decodeLogDescription(string $raw): array
    {
        $decoded = json_decode($raw, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && isset($decoded['action'])) {
            return $decoded;
        }

        // Fallback for older logs stored as "Text prefix: {...json...}"
        $jsonStart = strpos($raw, '{');
        if ($jsonStart !== false) {
            $prefix   = trim(substr($raw, 0, $jsonStart));
            $jsonPart = substr($raw, $jsonStart);
            $embedded = json_decode($jsonPart, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($embedded)) {
                $firstItem = reset($embedded);
                if (is_array($firstItem) && array_key_exists('old', $firstItem) && array_key_exists('new', $firstItem)) {
                    return [
                        'action'  => 'updated',
                        'changes' => $embedded,
                    ];
                }

                $lowerPrefix = mb_strtolower($prefix);
                $action      = 'created';
                if (str_contains($lowerPrefix, 'eliminad') || str_contains($lowerPrefix, 'deleted')) {
                    $action = 'deleted';
                }

                return [
                    'action' => $action,
                    'data'   => $embedded,
                ];
            }
        }

        return [
            'action' => 'text',
            'text'   => $raw,
        ];
    }

    /**
     * Resolve all company_id values referenced in a list of decoded logs
     */
    private function resolveCompanyMap(array $decodedLogs): array
    {
        $companyIds = [];

        foreach ($decodedLogs as $entry) {
            if (!empty($entry['data']['company_id'])) {
                $companyIds[] = (int) $entry['data']['company_id'];
            }

            if (!empty($entry['changes']['company_id'])) {
                if (!empty($entry['changes']['company_id']['old'])) {
                    $companyIds[] = (int) $entry['changes']['company_id']['old'];
                }
                if (!empty($entry['changes']['company_id']['new'])) {
                    $companyIds[] = (int) $entry['changes']['company_id']['new'];
                }
            }
        }

        $companyIds = array_values(array_unique(array_filter($companyIds)));
        if (empty($companyIds)) {
            return [];
        }

        $rows = $this->company
            ->select('id, nombre')
            ->withDeleted()
            ->whereIn('id', $companyIds)
            ->findAll();

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row['id']] = $row['nombre'];
        }

        return $map;
    }

    /**
     * Get localized human-readable label for a tracked field
     */
    private function getFieldLabel(string $field): string
    {
        $map = [
            'company_id'  => lang('marketSegmentations.fields.company'),
            'code'        => lang('marketSegmentations.fields.code'),
            'description' => lang('marketSegmentations.fields.description'),
        ];

        return $map[$field] ?? ucfirst(str_replace('_', ' ', $field));
    }

    /**
     * Format field value for display (e.g., resolve company_id to company name)
     */
    private function formatFieldValue(string $field, $value, array $companyMap): string
    {
        $strValue = trim((string) ($value ?? ''));

        if ($strValue === '') {
            return '';
        }

        if ($field === 'company_id') {
            $id = (int) $strValue;
            return isset($companyMap[$id])
                ? $companyMap[$id] . ' (#' . $id . ')'
                : '#' . $id;
        }

        return $strValue;
    }

    /**
     * Transform a raw log row into a frontend-ready human-readable structure
     */
    private function formatLogForView(array $row, array $parsed, array $companyMap): array
    {
        $action = $parsed['action'] ?? 'text';

        $actionMeta = [
            'created' => [
                'label' => lang('marketSegmentations.actions.created'),
                'badge' => 'badge-success',
                'icon'  => 'fas fa-plus-circle',
            ],
            'updated' => [
                'label' => lang('marketSegmentations.actions.updated'),
                'badge' => 'badge-warning',
                'icon'  => 'fas fa-edit',
            ],
            'deleted' => [
                'label' => lang('marketSegmentations.actions.deleted'),
                'badge' => 'badge-danger',
                'icon'  => 'fas fa-trash-alt',
            ],
            'text' => [
                'label' => lang('marketSegmentations.actions.info'),
                'badge' => 'badge-secondary',
                'icon'  => 'fas fa-info-circle',
            ],
        ];

        $meta = $actionMeta[$action] ?? $actionMeta['text'];

        $formatted = [
            'id'           => $row['id'],
            'created_at'   => $row['created_at'],
            'user'         => $row['user'],
            'action'       => $action,
            'action_label' => $meta['label'],
            'badge_class'  => $meta['badge'],
            'icon_class'   => $meta['icon'],
            'changes'      => [],
            'fields'       => [],
            'message'      => '',
        ];

        if ($action === 'updated') {
            $changes = $parsed['changes'] ?? [];

            if (empty($changes)) {
                $formatted['message'] = lang('marketSegmentations.msg.msg_no_changes');
            } else {
                foreach ($changes as $field => $diff) {
                    $formatted['changes'][] = [
                        'label' => $this->getFieldLabel($field),
                        'old'   => $this->formatFieldValue($field, $diff['old'] ?? '', $companyMap),
                        'new'   => $this->formatFieldValue($field, $diff['new'] ?? '', $companyMap),
                    ];
                }
            }
        } elseif ($action === 'created' || $action === 'deleted') {
            $data = $parsed['data'] ?? [];

            foreach (self::TRACKED_FIELDS as $field) {
                if (array_key_exists($field, $data)) {
                    $formatted['fields'][] = [
                        'label' => $this->getFieldLabel($field),
                        'value' => $this->formatFieldValue($field, $data[$field], $companyMap),
                    ];
                }
            }
        } else {
            $formatted['message'] = $parsed['text'] ?? $row['description'];
        }

        return $formatted;
    }

    public function index()
    {
        helper('auth');

        $userId            = user()->id;
        $data['companies'] = $this->company->mdlEmpresasPorUsuario($userId);
        $companyIds        = empty($data['companies'])
            ? [0]
            : array_map('intval', array_column($data['companies'], 'id'));

        if ($this->request->isAJAX()) {
            $query = $this->marketSegmentations->getMarketSegmentationsByCompanies($companyIds);
            return DataTable::of($query)->toJson(true);
        }

        $data['title']    = lang('marketSegmentations.title');
        $data['subtitle'] = lang('marketSegmentations.subtitle');
        $data['moduleId'] = self::MODULE_ID;

        return view('julio101290\boilerplatesells\Views\market_segmentations', $data);
    }

    /**
     * Read single Market Segmentation
     */
    public function getMarketSegmentation()
    {
        $companyIds = $this->getUserCompanyIds();
        $id         = (int) $this->request->getPost('id');

        $record = $this->marketSegmentations
            ->whereIn('company_id', $companyIds)
            ->where('id', $id)
            ->first();

        return $this->response->setJSON($record ?? []);
    }

    /**
     * Get formatted modification log history for a specific record
     */
    public function getLogs()
    {
        $companyIds = $this->getUserCompanyIds();
        $id         = (int) $this->request->getPost('id');

        $record = $this->marketSegmentations
            ->whereIn('company_id', $companyIds)
            ->where('id', $id)
            ->first();

        if (!$record) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => lang('marketSegmentations.msg.msg_get_fail'),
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
        foreach ($rawLogs as $index => $row) {
            $decodedLogs[$index] = $this->decodeLogDescription((string) $row['description']);
        }

        $companyMap    = $this->resolveCompanyMap($decodedLogs);
        $formattedLogs = [];

        foreach ($rawLogs as $index => $row) {
            $formattedLogs[] = $this->formatLogForView($row, $decodedLogs[$index], $companyMap);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'record' => [
                'id'          => $record['id'],
                'code'        => $record['code'],
                'description' => $record['description'],
            ],
            'data' => $formattedLogs,
        ]);
    }

    /**
     * Get Market Segmentations via AJAX (Select2)
     */
    public function getMarketSegmentationsAjax()
    {
        $postData = $this->request->getPost();

        $response          = [];
        $response['token'] = csrf_hash();
        $companyId         = (int) ($postData['company_id'] ?? 0);

        $builder = $this->marketSegmentations
            ->select('id, code, description')
            ->where('deleted_at', null)
            ->where('company_id', $companyId);

        if (!empty($postData['searchTerm'])) {
            $searchTerm = $postData['searchTerm'];
            $builder->groupStart()
                ->like('id', $searchTerm)
                ->orLike('code', $searchTerm)
                ->orLike('description', $searchTerm)
                ->groupEnd();
        } else {
            $builder->orderBy('id')
                ->orderBy('code')
                ->orderBy('description');
        }

        $items = $builder->findAll(10);

        $data = [];
        foreach ($items as $item) {
            $data[] = [
                'id'   => $item['id'],
                'text' => $item['id'] . ' ' . $item['code'] . ' ' . $item['description'],
            ];
        }

        $response['data'] = $data;

        return $this->response->setJSON($response);
    }

    /**
     * Save or update Market Segmentation with structured per-record modification log
     */
    public function save()
    {
        helper('auth');

        $userName   = user()->username;
        $companyIds = $this->getUserCompanyIds();
        $postData   = $this->request->getPost();
        $id         = (int) ($postData['id'] ?? 0);
        $companyId  = (int) ($postData['company_id'] ?? 0);

        if (!in_array($companyId, $companyIds, true)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => lang('marketSegmentations.msg.msg_unauthorized'),
            ]);
        }

        $payload = [
            'company_id'  => $companyId,
            'code'        => trim((string) ($postData['code'] ?? '')),
            'description' => trim((string) ($postData['description'] ?? '')),
        ];

        try {
            if ($id === 0) {
                $insertedId = $this->marketSegmentations->insert($payload, true);

                if ($insertedId === false) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => implode(' ', $this->marketSegmentations->errors()),
                    ]);
                }

                $this->recordLog((int) $insertedId, [
                    'action' => 'created',
                    'data'   => $payload,
                ], $userName);

                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => lang('marketSegmentations.msg.msg_insert'),
                ]);
            }

            $previousRecord = $this->marketSegmentations
                ->whereIn('company_id', $companyIds)
                ->where('id', $id)
                ->first();

            if (!$previousRecord) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => lang('marketSegmentations.msg.msg_get_fail'),
                ]);
            }

            $changes = $this->buildFieldChanges($previousRecord, $payload);

            if ($this->marketSegmentations->update($id, $payload) === false) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => implode(' ', $this->marketSegmentations->errors()),
                ]);
            }

            $this->recordLog($id, [
                'action'  => 'updated',
                'changes' => $changes,
            ], $userName);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => lang('marketSegmentations.msg.msg_update'),
            ]);
        } catch (\Throwable $ex) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => lang('marketSegmentations.msg.msg_save_error') . ' ' . $ex->getMessage(),
            ]);
        }
    }

    /**
     * Delete Market Segmentation
     */
    public function delete($id = null)
    {
        helper('auth');

        $companyIds = $this->getUserCompanyIds();
        $recordId   = (int) $id;
        $userName   = user()->username;

        $record = $this->marketSegmentations
            ->whereIn('company_id', $companyIds)
            ->where('id', $recordId)
            ->first();

        if (!$record || !$found = $this->marketSegmentations->delete($recordId)) {
            return $this->failNotFound(lang('marketSegmentations.msg.msg_get_fail'));
        }

        $this->marketSegmentations->purgeDeleted();

        $this->recordLog($recordId, [
            'action' => 'deleted',
            'data'   => [
                'company_id'  => $record['company_id'],
                'code'        => $record['code'],
                'description' => $record['description'],
            ],
        ], $userName);

        return $this->respondDeleted($found, lang('marketSegmentations.msg.msg_delete'));
    }
}