<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prospectus_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prospectus_id')->constrained()->cascadeOnDelete();
            $table->string('section_key');
            $table->longText('content')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['prospectus_id', 'section_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prospectus_sections');
    }
};
