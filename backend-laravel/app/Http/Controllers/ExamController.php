<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Services\AiHealthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;

class ExamController extends Controller
{
    protected $aiService;

    public function __construct(AiHealthService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Lista todos os exames do usuário com seus marcadores.
     */
    public function index()
    {
        $exams = Auth::user()->exams()
            ->with('markers')
            ->orderBy('exam_date', 'desc')
            ->get();

        return Inertia::render('Exams/Index', [
            'exams' => $exams
        ]);
    }

    /**
     * Processa exames gerais (Sangue/Raio-X).
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:5120',
            'type' => 'required|in:SANGUE,RAIO_X',
            'exam_date' => 'required|date'
        ]);

        $path = $request->file('file')->store('exams', 'public');

        $aiResult = $this->aiService->analyzeExam($path, $request->type);
        
        $decodedData = json_decode($aiResult['data'] ?? '{}', true);

        $exam = Exam::create([
            'user_id' => Auth::id(),
            'type' => $request->type,
            'category' => 'GERAL',
            'file_path' => $path,
            'processed_path' => $aiResult['processed_file'] ?? null,
            'analysis_result' => $decodedData,
            'exam_date' => $request->exam_date,
        ]);

        if ($request->type === 'SANGUE' && isset($decodedData['markers'])) {
            foreach ($decodedData['markers'] as $marker) {
                $exam->markers()->create([
                    'name' => $marker['name'],
                    'value' => (float) ($marker['value'] ?? 0),
                    'unit' => $marker['unit'] ?? '',
                    'reference_range' => $marker['reference_range'] ?? 'N/A',
                ]);
            }
        }

        return back()->with('flash', ['message' => 'Exame enviado e analisado com sucesso!']);
    }

    /**
     * Processa exames especializados em Neurologia e Oncologia.
     */
    public function storeNeuro(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:10240',
            'subtype' => 'required|in:ATROFIA,BIOMARKERS,CONECTIVIDADE,CANCER',
            'exam_date' => 'required|date'
        ]);

        $path = $request->file('file')->store('exams/neuro', 'public');

        // Comunicação com o Python (Certifique-se que o AirPlay está desligado e o Python na 5000)
        $response = Http::attach(
            'file', 
            file_get_contents(storage_path('app/public/' . $path)), 
            basename($path)
        )->post('http://127.0.0.1:5000/analyze-neuro', [
            'subtype' => $request->subtype
        ]);

        $aiResult = $response->json();
        
        // A IA do Python retorna a análise como uma string JSON que precisa ser decodificada
        $decodedAnalysis = json_decode($aiResult['analysis'] ?? '{}', true);

        // Lógica de Alerta Crítico para Oncologia
        $isCritical = false;
        if ($request->subtype === 'CANCER') {
            $findings = strtoupper($decodedAnalysis['findings'] ?? '');
            if (str_contains($findings, 'GERMINOMA') || str_contains($findings, 'MASSA') || str_contains($findings, 'MALIGNO')) {
                $isCritical = true;
            }
        }

        $exam = \App\Models\Exam::create([
    'user_id' => Auth::id(),
    'type' => 'IMAGEM',
    'category' => 'NEURO',
    'file_path' => $path,
    'processed_path' => $aiResult['processed_file'] ?? null,
    'analysis_result' => $decodedAnalysis,
    'score_analysis' => $decodedAnalysis['score'] ?? null,
    'ia_interpretation' => ($isCritical ? "🚨 ALERTA PRIORITÁRIO: " : "") . ($decodedAnalysis['findings'] ?? 'Sem achados específicos.'),
    'exam_date' => $request->exam_date,
]);

        return redirect()->route('exams.index')->with('flash', [
            'message' => 'Análise Neurológica/Oncológica concluída!'
        ]);
    }
}