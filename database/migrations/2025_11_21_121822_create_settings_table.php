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
    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('password')->default('285009'); // كلمة السر الافتراضية
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('settings');
}

};
