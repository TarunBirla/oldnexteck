<?php

use App\Models\Industry;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('industries')) {
            $logistics = collect(Industry::getDefaultCatalog())->firstWhere('slug', 'logistics-supply-chain');
            if ($logistics && !Industry::where('slug', 'logistics-supply-chain')->exists()) {
                Industry::create($logistics);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('industries')) {
            Industry::where('slug', 'logistics-supply-chain')->delete();
        }
    }
};
