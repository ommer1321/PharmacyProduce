<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospectuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drug_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 5)->default('tr');
            $table->string('status')->default('draft');
            $table->string('pdf_path')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['drug_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prospectuses');
    }
};
