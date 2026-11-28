<?php

namespace julio101290\boilerplatesells\Models;

use CodeIgniter\Model;

class ProspectAttachmentsModel extends Model
{
    protected $table            = 'prospect_attachments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = [
        'prospect_id',
        'entity_type',
        'entity_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'created_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
}