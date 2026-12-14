<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatabaseBackup extends Model
{
    protected $table = 'database_backups';

    protected $fillable = [
        'file_name',
        'file_path',
        'original_name',
        'file_size',
        'encrypted_password',
        'status',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];
}
