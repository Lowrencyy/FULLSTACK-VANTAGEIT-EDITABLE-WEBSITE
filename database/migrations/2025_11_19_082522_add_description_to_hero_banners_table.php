<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::table('hero_banners', function (Blueprint $table) {
        if (!Schema::hasColumn('hero_banners', 'description')) {
            $table->text('description')->nullable()->after('subtitle');
        }
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hero_banners', function (Blueprint $table) {
            //
        });
    }
};
