<?php

namespace App\Http\Controllers;

use App\Services\GeminiAIService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    private $geminiService;

    public function __construct(GeminiAIService $geminiService)
    {
        $this->middleware('auth');
        $this->geminiService = $geminiService;
    }

    /**
     * Affiche l'interface du chatbot
     */
    public function index()
    {
        $user = Auth::user();
        $suggestions = $this->geminiService->getSuggestions($user->role);
        
        return view('chatbot.index', compact('suggestions'));
    }

    /**
     * Traite la question de l'utilisateur
     */
    public function ask(Request $request): JsonResponse
    {
        $request->validate([
            'question' => 'required|string|max:500',
            'context' => 'nullable|string|max:200'
        ]);

        $user = Auth::user();
        $question = $request->input('question');
        $context = $request->input('context');

        $result = $this->geminiService->generateResponse(
            $user->role, 
            $question, 
            $context
        );

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'response' => $result['response'],
                'timestamp' => now()->format('H:i')
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error']
        ], 500);
    }

    /**
     * Retourne les suggestions selon le rôle
     */
    public function suggestions(): JsonResponse
    {
        $user = Auth::user();
        $suggestions = $this->geminiService->getSuggestions($user->role);
        
        return response()->json([
            'suggestions' => $suggestions
        ]);
    }
}