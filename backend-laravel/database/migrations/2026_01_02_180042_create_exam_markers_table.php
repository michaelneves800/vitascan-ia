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
    Schema::create('exam_markers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('exam_id')->constrained()->onDelete('cascade');
        $table->string('name'); // Ex: Glicose, Ferro, TGP
        $table->string('loinc_code')->nullable(); // Padrão médico
        $table->float('value'); // Valor numérico
        $table->string('unit'); // mg/dL, etc
        $table->string('reference_range'); // Texto da referência
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_markers');
    }
};
