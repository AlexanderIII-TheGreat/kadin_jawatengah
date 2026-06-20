<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pendaftars', function (Blueprint $table) {
            $table->dropColumn('jenis_usaha');
            $table->foreignId('jenis_usaha_id')->nullable()->after('bentuk_usaha')->constrained('jenis_usahas')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftars', function (Blueprint $table) {
            $table->dropForeign(['jenis_usaha_id']);
            $table->dropColumn('jenis_usaha_id');
            $table->string('jenis_usaha')->nullable()->after('bentuk_usaha');
        });
    }
};
