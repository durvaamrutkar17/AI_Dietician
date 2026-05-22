<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Profile;
use Illuminate\Support\Facades\Http;

class DietitianController extends Controller
{
    public function index()
    {
        $profile = Profile::latest()->first();
        return view('dietitian_desk', compact('profile'));
    }

    public function process(Request $request)
    {
        try {
            $apiKey = env('OPENAI_API_KEY');

            $profile = Profile::updateOrCreate(
                ['patient_name' => $request->patient_name],
                [
                    'age' => $request->age,
                    'gender' => $request->gender,
                    'weight' => $request->weight,
                    'height' => $request->height,
                    'goal' => $request->goal,
                    'condition' => $request->condition,
                    'restrictions' => $request->restrictions,
                    'cuisine' => $request->cuisine,
                ]
            );

            // Fetch lab data to suggest changes
            $labReport = Report::where('patient_name', $request->patient_name)->latest()->first();
            $labContext = $labReport ? "Medical Lab Data Summary: " . ($labReport->details['summary'] ?? '') . " | Dietary Changes from Lab: " . ($labReport->details['correction'] ?? '') : "No lab data found.";

            $userQuery = $request->query_text ?? "Create my diet plan.";
            
            // UPDATED PROMPT: Demanding 7-day structure
            $prompt = "You are ARIA, a Clinical Dietitian. 
            User Profile: Name: {$profile->patient_name}, Goal: {$profile->goal}, Condition: {$profile->condition}, Restrictions: {$profile->restrictions}, Cuisine Preference: {$profile->cuisine}. 
            Context from Pathology Desk: {$labContext}. 
            
            TASK: 
            Provide a detailed 7-DAY MEAL PLAN (Day 1 to Day 7). 
            For EVERY day, you must include:
            - Breakfast
            - Lunch
            - Evening Snack
            - Dinner
            Ensure the meals strictly respect the pathology findings and dietary restrictions.
            User Request: {$userQuery}";

            $response = Http::withToken($apiKey)->timeout(120)->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-4o',
                'messages' => [['role' => 'user', 'content' => $prompt]]
            ]);

            $aiResponse = $response->json()['choices'][0]['message']['content'] ?? 'AI Error';

            return back()->with([
                'aria_response' => $aiResponse,
                'current_patient' => $request->patient_name
            ]);

        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }
}