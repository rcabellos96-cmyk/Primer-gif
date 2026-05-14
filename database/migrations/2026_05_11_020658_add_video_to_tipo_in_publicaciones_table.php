<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // En MySQL para modificar un enum hay que usar DB::statement o cambiar el tipo
        DB::statement("ALTER TABLE publicaciones MODIFY COLUMN tipo ENUM('imagen', 'pdf', 'video', 'otro')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE publicaciones MODIFY COLUMN tipo ENUM('imagen', 'pdf', 'otro')");
    }
};
