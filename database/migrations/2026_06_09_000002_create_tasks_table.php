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
        Schema::create('taches', function (Blueprint $table) {
            $table->id('idTache');
            $table->string('titre');
            $table->text('details')->nullable();
            $table->boolean('etat')->default(false);
            $table->enum('priorite', [
                'top priority',
                'very high priority',
                'high priority',
                'normal priority',
                'low priority'
            ])->default('normal priority');
            
            $table->unsignedBigInteger('idProjet');
            $table->foreign('idProjet')->references('idProjet')->on('projets')->onDelete('cascade');
            
            $table->unsignedBigInteger('idUtilisateur');
            $table->foreign('idUtilisateur')->references('idUtilisateur')->on('utilisateurs')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taches');
    }
};
