<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuperAdminBackup extends Model
{
    protected $table = 'super_admin_backups';

    protected $fillable = [
        'scope_type',
        'scope_id',
        'scope_label',
        'file_name',
        'file_path',
        'disk',
        'file_size',
        'checksum',
        'status',
        'metadata',
        'error_message',
        'created_by',
        'created_by_name',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'scope_id' => 'integer',
        'file_size' => 'integer',
        'metadata' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
}
