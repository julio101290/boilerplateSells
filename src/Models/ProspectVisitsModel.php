<?php

namespace julio101290\boilerplatesells\Models;

use CodeIgniter\Model;

class ProspectVisitsModel extends Model
{
    protected $table            = 'prospect_visits';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'prospect_id',
        'project_id',
        'company_id',
        'branch_id',
        'visit_type',
        'status_snapshot',
        'visit_status',
        'visit_date',
        'latitude',
        'longitude',
        'distance_km',
        'comments',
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
        'project_id'  => 'required|is_natural_no_zero',
        'visit_type'  => 'required|in_list[followup,supply]',
        'visit_date'  => 'required',
    ];
}