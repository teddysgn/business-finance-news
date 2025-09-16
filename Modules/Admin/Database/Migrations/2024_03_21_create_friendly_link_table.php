<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Schema::create('friendly_link', function (Blueprint $table) {
        //     $table->id();
        //     $table->string('module');
        //     $table->string('action');
        //     $table->string('dbtable');
        //     $table->string('dbtable_id');
        //     $table->string('friendly_link');
        //     $table->string('lang')->default('vi');
        //     $table->timestamps();
        // });
    }

    public function down()
    {
        // Schema::dropIfExists('friendly_link');
    }
};
