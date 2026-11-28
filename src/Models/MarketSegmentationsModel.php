<?php

namespace julio101290\boilerplatesells\Models;

use CodeIgniter\Model;

class MarketSegmentationsModel extends Model
{
    protected $table            = 'market_segmentations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'company_id',
        'code',
        'description',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'company_id'  => 'required|is_natural_no_zero',
        'code'        => 'required|max_length[16]',
        'description' => 'required|max_length[128]',
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function getMarketSegmentationsByCompanies(array $companyIds)
    {
        return $this->db->table('market_segmentations a')
            ->select(
                'a.id AS id, '
                . 'a.code AS code, '
                . 'a.description AS description, '
                . 'a.created_at AS created_at, '
                . 'a.updated_at AS updated_at, '
                . 'a.deleted_at AS deleted_at, '
                . 'b.nombre AS company_name'
            )
            ->join('empresas b', 'a.company_id = b.id')
            ->where('a.deleted_at', null)
            ->whereIn('a.company_id', $companyIds);
    }
}