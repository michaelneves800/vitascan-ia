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
    Schema::table('exams', function (Blueprint $table) {
        // Adiciona categoria (SANGUE, IMAGEM, NEURO)
        $table->string('category')->default('GERAL')->after('type');
        
        // Campo para armazenar a pontuação de atrofia ou conectividade (0 a 100)
        $table->integer('score_analysis')->nullable(); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
