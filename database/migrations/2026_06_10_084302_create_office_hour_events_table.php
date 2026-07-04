<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('office_hour_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('office_hour_id')->constrained('office_hours')->cascadeOnDelete();
            $table->string('event_type')->index();
            $table->string('title');
            $table->text('description')->nullable();
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedInteger('duration');
            $table->string('color', 20)->default('#1976D2');
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status')->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['office_hour_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('office_hour_events');
    }
};
