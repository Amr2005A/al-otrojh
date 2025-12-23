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
    Schema::create('invoice_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('invoice_id')->constrained()->onDelete('cascade'); // مرتبط بالفاتورة
        $table->string('description'); // الشي المشترا
        $table->integer('amount'); // المبلغ
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('invoice_items');
}

};
