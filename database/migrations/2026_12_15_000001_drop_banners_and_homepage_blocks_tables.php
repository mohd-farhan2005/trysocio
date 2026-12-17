<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('banners');
        Schema::dropIfExists('homepage_blocks');
    }

    public function down(): void
    {
        // Intentionally not recreating removed sections
    }
};
