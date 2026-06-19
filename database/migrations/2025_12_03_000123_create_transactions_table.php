<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction')->unique();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('members')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->json('data')->nullable();
            $table->timestamps();

            $table->index('transaction');
            $table->index('project_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
