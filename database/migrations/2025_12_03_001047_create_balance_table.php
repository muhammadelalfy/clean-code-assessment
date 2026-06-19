<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('balance', function (Blueprint $table) {
            $table->id();
            $table->enum('process', ['deposit', 'withdrawal']);
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->foreignId('project_id')->nullable()->constrained('projects')->onDelete('set null');
            $table->enum('action', ['completed', 'pending'])->default('pending');
            $table->timestamp('created')->useCurrent();
            $table->timestamps();

            $table->index(['process', 'action']);
            $table->index('member_id');
            $table->index('project_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balance');
    }
};
