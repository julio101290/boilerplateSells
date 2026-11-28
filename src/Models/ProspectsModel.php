<?php

namespace julio101290\boilerplatesells\Models;

use CodeIgniter\Model;

class ProspectsModel extends Model
{
    protected $table            = 'prospects';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'company_id',
        'branch_id',
        'market_segmentation_id',
        'sales_channel_id',
        'customer_id',
        'business_name',
        'contact_name',
        'contact_email',
        'contact_phone',
        'purchasing_name',
        'purchasing_email',
        'purchasing_phone',
        'latitude',
        'longitude',
        'address',
        'status',
        'deadline_date',
        'converted_at',
        'assigned_user_id',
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
        'branch_id'              => 'required|is_natural_no_zero',
        'market_segmentation_id' => 'required|is_natural_no_zero',
        'sales_channel_id'       => 'required|is_natural_no_zero',
        'business_name'          => 'required|max_length[255]',
        'contact_name'           => 'required|max_length[150]',
        'contact_phone'          => 'required|max_length[40]',
        'contact_email'          => 'permit_empty|valid_email|max_length[150]',
        'purchasing_email'       => 'permit_empty|valid_email|max_length[150]',
    ];
}