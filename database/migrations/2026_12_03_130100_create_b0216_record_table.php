<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0216_record', function (Blueprint $table) {
            $table->id();
            $table->string('work_order_no');
            $table->string('batch_code');
            $table->unsignedInteger('qty_good')->default(0);
            $table->date('due_on')->nullable();
            $table->string('priority_band');
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0216_record');
    }
};
