<?php

namespace julio101290\boilerplatesells\Models;

use CodeIgniter\Model;

class CompetitorCompaniesModel extends Model
{
    protected $table            = 'competitor_companies';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'company_id',
        'branch_id',
        'title',
        'created_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'branch_id' => 'required|is_natural_no_zero',
        'title'     => 'required|max_length[255]',
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;
}