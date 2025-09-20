<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            // Drop any existing foreign key on vendor_id
            $table->dropForeign(['vendor_id']);
        });
    }

    public function down(): void
    {
        // No action needed for down, as this is a cleanup migration
    }
};
