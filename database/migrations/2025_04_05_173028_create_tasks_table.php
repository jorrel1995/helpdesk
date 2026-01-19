<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->text('message');
            $table->string('error_image')->nullable();
            $table->string('status')->default('open'); // 'open', 'in_progress', 'closed'
            $table->string('priority')->default('low'); // 'low', 'medium', 'high'
            $table->string('assigned_to')->nullable(); // User ID or name of the person assigned to the task
            $table->string('created_by'); // User ID or name of the person who created the task
            $table->string('updated_by')->nullable(); // User ID or name of the person who last updated the task
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
