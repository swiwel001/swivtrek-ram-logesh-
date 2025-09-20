<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            // Drop all possible foreign keys and indexes on vendor_id
            // Try common constraint/index names
            try { $table->dropForeign(['vendor_id']); } catch (\Exception $e) {}
            try { $table->dropIndex(['vendor_id']); } catch (\Exception $e) {}
            try { $table->dropUnique(['vendor_id']); } catch (\Exception $e) {}
            // If you know the exact constraint name, you can use: $table->dropForeign('constraint_name');
        });
        // Now add the correct foreign key
        Schema::table('videos', function (Blueprint $table) {
            $table->unsignedBigInteger('vendor_id')->nullable()->change();
            $table->foreign('vendor_id')
                ->references('id')->on('vendors')
                ->onUpdate('cascade')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->dropForeign(['vendor_id']);
        });
    }
};
