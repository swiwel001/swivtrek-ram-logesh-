<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            // Ensure vendor_id is unsigned big integer and nullable
            $table->unsignedBigInteger('vendor_id')->nullable()->change();
            // Add foreign key constraint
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
