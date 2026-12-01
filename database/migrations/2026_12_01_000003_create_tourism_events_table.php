<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tourism_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->text('description');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('venue');
            $table->string('address');
            $table->string('image');
            $table->string('ticket_type');
            $table->decimal('price', 10, 2)->default(0);
            $table->string('status')->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->boolean('featured')->default(false);
            $table->timestamps();

            $table->index(['status', 'date']);
            $table->index('featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tourism_events');
    }
};
