<?php

namespace julio101290\boilerplatesells\Models;

use CodeIgniter\Model;

class ProspectProjectsModel extends Model
{
    protected $table            = 'prospect_projects';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'prospect_id',
        'company_id',
        'branch_id',
        'title',
        'potential_m3',
        'potential_blocks',
        'latitude',
        'longitude',
        'address',
        'status',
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
        'prospect_id' => 'required|is_natural_no_zero',
        'branch_id'   => 'required|is_natural_no_zero',
        'title'       => 'required|max_length[255]',
    ];
}