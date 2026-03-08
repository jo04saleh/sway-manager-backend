<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->date('event_date');
            $table->time('start_time')->nullable();
            $table->string('location')->nullable();
            $table->string('zone')->nullable();
            $table->integer('guests')->nullable();
            $table->text('extras')->nullable();
            $table->enum('status', ['قادم', 'مدفوع', 'غير مدفوع'])->default('قادم');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
