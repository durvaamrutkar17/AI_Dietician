<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Profile; 
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller {
    
    public function index() {
        return view('home', ['reports' => collect([]), 'history' => collect([]), 'displayName' => '']);
    }

    public function show($id) {
        $current = Report::findOrFail($id);
        $reports = collect([$current]); 
        $history = Report::where('patient_name', $current->patient_name)->orderBy('created_at', 'asc')->get();
        $displayName = $current->details['display_name'] ?? $current->patient_name;
        return view('home', compact('reports', 'history', 'displayName'));
    }

    public function store(Request $request) {
        $request->validate(['patient_name' => 'required', 'reports' => 'required|array']);
        $cleanName = strtolower(trim($request->patient_name));
        $lastId = null;

        $profile = Profile::where('patient_name', $cleanName)->first();
        $profileCtx = $profile ? "Patient Profile -> Goal: {$profile->goal}, Condition: {$profile->condition}" : "";

        foreach ($request->reports as $item) {
            if (!isset($item['file'])) continue;
            
            // PRIVACY: File processed in memory only
            $imageData = base64_encode(file_get_contents($item['file']->getRealPath()));
            $mime = $item['file']->getClientMimeType();

            $prompt = "You are ARIA. Analyze this {$item['type']} for {$request->patient_name}. Context: {$profileCtx}.
            DO NOT USE MARKDOWN. DO NOT USE BACKTICKS.
            Respond ONLY in this exact format:
            [SUMMARY] 6 detailed sentences interpreting findings. [/SUMMARY]
            [KEYWORDS] List 5 core medical findings separated by commas. [/KEYWORDS]
            [DIET] Your diet plan is correct! Based on these results, you should just include these or reduce these from your diet plan: [list] [/DIET]
            [METRICS] {\"Hemoglobin\": 14, \"Glucose\": 95, \"WBC\": 7200} [/METRICS]";

            $response = Http::withToken(env('OPENAI_API_KEY'))->timeout(120)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o',
                'messages' => [['role' => 'user', 'content' => [['type' => 'text', 'text' => $prompt], ['type' => 'image_url', 'image_url' => ['url' => "data:{$mime};base64,{$imageData}"]]]]]
            ]);

            if (!$response->successful()) {
                Log::error("OpenAI Error: " . $response->body());
                continue;
            }

            $content = $response->json()['choices'][0]['message']['content'] ?? '';
            
            // ENHANCED EXTRACTOR: More robust against AI formatting errors
            $extract = function($tag, $str) {
                $pattern = "/\[$tag\](.*?)\[\/$tag\]/si";
                if (preg_match($pattern, $str, $matches)) {
                    $clean = trim($matches[1]);
                    return str_replace(['```json', '```', 'json'], '', $clean);
                }
                return "";
            };

            $report = Report::create([
                'patient_name' => $cleanName,
                'report_type' => $item['type'],
                'file_path' => null, 
                'details' => [
                    'display_name' => $request->patient_name,
                    'summary' => $extract('SUMMARY', $content) ?: 'The AI was unable to generate a summary for this specific image. Please ensure the upload is clear.',
                    'keywords' => $extract('KEYWORDS', $content) ?: 'General Analysis',
                    'correction' => $extract('DIET', $content) ?: 'Your current diet plan is correct.',
                    'metrics' => json_decode($extract('METRICS', $content) ?: '{}', true),
                ]
            ]);
            $lastId = $report->id;
        }

        if (!$lastId) {
            return back()->with('error', 'Analysis failed. Check your API key or image quality.');
        }

        return redirect()->route('report.show', $lastId);
    }
}