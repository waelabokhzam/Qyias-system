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
        Schema::create('indicator', function (Blueprint $table) {
            $table->id();
            $table->integer('reference_number')->unique();
            $table->string('indicator_name');
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->text('evidence_documents')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->foreignId('owner_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->timestamp('deadline')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('indicator');
    }
};
