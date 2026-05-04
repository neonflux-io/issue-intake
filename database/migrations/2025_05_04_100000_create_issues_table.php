<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('priority', 20)->default('medium');
            $table->string('category', 100);
            $table->string('status', 30)->default('open');
            $table->text('summary')->nullable();
            $table->text('suggested_next_action')->nullable();
            $table->boolean('is_escalated')->default(false);
            $table->string('escalation_reason', 500)->nullable();
            $table->timestamp('due_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('category');
            $table->index('priority');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
