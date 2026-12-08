<?php
use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('events', function (Blueprint $table) {
            $table->id(); $table->foreignId('category_id')->constrained()->restrictOnDelete(); $table->string('title',180); $table->text('description'); $table->date('event_date'); $table->time('start_time'); $table->time('end_time'); $table->string('venue',180); $table->unsignedInteger('capacity'); $table->string('organizer_name',150); $table->timestamps(); $table->index(['event_date','category_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('events'); }
};