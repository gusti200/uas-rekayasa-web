<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tanaman', function (Blueprint $table) {
            $table->mediumText('gambar_data')->nullable()->after('gambar');
            $table->string('gambar_mime', 50)->nullable()->after('gambar_data');
        });
    }

    public function down(): void
    {
        Schema::table('tanaman', function (Blueprint $table) {
            $table->dropColumn(['gambar_data', 'gambar_mime']);
        });
    }

};
