
<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Backup Storage
    |--------------------------------------------------------------------------
    */

    'path' => storage_path('app/private/backups'),

    /*
    |--------------------------------------------------------------------------
    | MySQL Tools
    |--------------------------------------------------------------------------
    */

    'mysqldump' => env(
        'BACKUP_MYSQLDUMP_PATH',
        'C:/xampp/mysql/bin/mysqldump.exe'
    ),

    'mysql' => env(
        'BACKUP_MYSQL_PATH',
        'C:/xampp/mysql/bin/mysql.exe'
    ),

    /*
    |--------------------------------------------------------------------------
    | ZIP Encryption - Existing Admin Backup
    |--------------------------------------------------------------------------
    */

    'seven_zip' => env(
        'BACKUP_7ZIP_PATH',
        'C:/Program Files/7-Zip/7z.exe'
    ),

    'zip_password' => env('BACKUP_ZIP_PASSWORD'),

    'zip_encryption' => 'AES256',

    /*
    |--------------------------------------------------------------------------
    | Super Admin Backup Configuration
    |--------------------------------------------------------------------------
    */

    'superadmin' => [

        'path' => storage_path('app/private/superadmin-backups'),

        'seven_zip' => env(
            'SUPERADMIN_BACKUP_7ZIP_BINARY',
            'C:/Program Files/7-Zip/7z.exe'
        ),

        'zip_password' => env('SUPERADMIN_BACKUP_ZIP_PASSWORD'),

        'zip_encryption' => 'AES256',

        'retention_days' => 30,

    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Defaults - Existing Admin Backup
    |--------------------------------------------------------------------------
    */

    'retention_days' => 30,

    'schedule_time' => '02:00',

    'max_restore_size' => 1073741824,

];
