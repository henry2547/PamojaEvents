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

            // 🧠 Multi-tenant support
            $table->foreignId('team_id')->index();

            // 📅 Core event info
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('location');

            // 🎯 Status lifecycle
            $table->enum('status', ['draft', 'active', 'completed'])->default('draft');

            // 📆 Scheduling
            $table->date('event_date');
            $table->time('event_time')->nullable();

            // 💰 Pricing
            $table->decimal('price', 10, 2)->default(0);

            // 🖼 Media
            $table->string('banner')->nullable();

            // 🔗 SEO / sharing
            $table->string('slug')->unique();

            $table->timestamps();

            // ⚡ Indexes for SaaS performance
            $table->index(['team_id', 'status']);
            $table->index('event_date');

            // capacity
            $table->unsignedInteger('capacity')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};