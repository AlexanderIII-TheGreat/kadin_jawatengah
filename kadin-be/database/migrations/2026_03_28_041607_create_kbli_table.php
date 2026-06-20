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
        Schema::create('kbli', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->nullable()->index();
            $table->string('nama');
            $table->foreignId('parent_id')->nullable()->constrained('kbli')->onDelete('cascade');
            $table->tinyInteger('level')->comment('1=Kategori, 2=Bidang, 3=Sub Bidang, 4=Cabang Sub Bidang');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kbli');
    }
};
