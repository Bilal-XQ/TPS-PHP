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
            $table->increments('id_task');
            $table->string('title', 100);
            $table->text('description')->nullable();
            $table->date('creation_date');
            $table->date('due_date')->nullable();
            $table->enum('priority', ['Faible', 'Moyenne', 'Élevée'])->default('Moyenne');
            $table->enum('status', ['À faire', 'En cours', 'Terminée'])->default('À faire');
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
