<?php

namespace julio101290\boilerplatesells\Models;

use CodeIgniter\Model;

class ProspectCompetitorRecordsModel extends Model
{
    protected $table            = 'prospect_competitor_records';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'prospect_id',
        'company_id',
        'branch_id',
        'competitor_product_id',
        'competitor_company_id',
        'supplier_name',
        'price',
        'price_detail',
        'our_offer',
        'items_count',
        'record_date',
        'notes',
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
        'prospect_id'           => 'required|is_natural_no_zero',
        'competitor_product_id' => 'required|is_natural_no_zero',
        'competitor_company_id' => 'required|is_natural_no_zero',
        'price'                 => 'required|decimal',
        'items_count'           => 'required|is_natural',
        'record_date'           => 'required',
    ];
}