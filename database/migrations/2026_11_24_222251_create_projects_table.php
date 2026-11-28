<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Entrepreneur propriétaire du projet
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Informations du projet
            $table->string('title');
            $table->string('category');
            $table->text('description');
            $table->decimal('funding_goal', 12, 2);
            $table->decimal('amount_raised', 12, 2)->default(0);

            // Statut de validation
            $table->enum('status', [
                'en_attente',
                'approuve',
                'refuse'
            ])->default('en_attente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
