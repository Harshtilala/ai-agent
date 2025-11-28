<?php

namespace App\Http\Controllers;

use App\Services\GeminiAIService;
use Illuminate\Http\Request;

class GeminiController extends Controller
{
    public function showForm()
    {
        return view('gemini');
    }
    protected $geminiService;

    public function __construct(GeminiAIService $geminiService)
    {
        $this->geminiService = $geminiService;
    }
    public function generate(Request $request, GeminiAIService $geminiService)
    {
        $request->validate([
            'prompt' => 'required|string',
        ]);

        $response = $this->geminiService->generateText($request->input('prompt'));
        // dd($response);

        // return response()->json($response);
        return back()->with([
            'result' => $response,
            'prompt' => $request->input('prompt')
        ]);
    }
}
