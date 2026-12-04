<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trustees', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->text('role')->nullable();
            $table->text('note')->nullable();
            $table->string('initials', 5)->nullable();
            $table->string('type')->default('governing_body'); // 'governing_body' or 'pillar'
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trustees');
    }
};
