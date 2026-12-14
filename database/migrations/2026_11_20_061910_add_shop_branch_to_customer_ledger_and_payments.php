
<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // shop_id and branch_id already exist in both tables.
    }

    public function down(): void
    {
        // Preserve existing columns and data.
    }
};
