<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhyChooseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('whychoose', function (Blueprint $table) {
            $table->id();
            $table->string('landing_title');
            $table->string('landing_subtitle')->nullable();
            $table->string('landing_image')->nullable();
            $table->string('main_title');
            $table->text('main_description')->nullable();
            $table->string('box1_title')->nullable();
            $table->string('box2_title')->nullable();
            $table->string('box3_title')->nullable();
            $table->string('box4_title')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('whychoose');
    }
}
