<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // employeur
            $table->string('title');
            $table->string('company')->nullable();
            $table->string('location')->nullable();
            $table->text('description');
            $table->decimal('salary_min', 10, 2)->nullable();
            $table->decimal('salary_max', 10, 2)->nullable();
            $table->enum('type', ['full_time', 'part_time', 'contract', 'remote'])->default('full_time');
            $table->enum('type_emploi', ['stage', 'stage_preembauche', 'premier_emploi', 'emploi'])->default('emploi');
            $table->string('secteur')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
