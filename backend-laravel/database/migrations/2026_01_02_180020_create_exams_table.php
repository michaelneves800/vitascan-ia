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
    Schema::create('exams', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('type'); // SANGUE ou IMAGEM (Raio-X)
        $table->string('file_path'); // Caminho do arquivo original
        $table->string('processed_path')->nullable(); // Caminho da imagem com heatmap ou tratada
        $table->json('analysis_result')->nullable(); // Resultado completo da IA
        $table->text('ia_interpretation')->nullable(); // Texto explicativo da OpenAI
        $table->date('exam_date');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
