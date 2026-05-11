<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;
use Illuminate\Support\Facades\Auth;

class AIController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * معالجة رسالة الطالب وإرجاع رد الذكاء الاصطناعي.
     */
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'lesson_title' => 'nullable|string',
            'subject_name' => 'nullable|string',
        ]);

        $user = Auth::user();
        
        $context = [
            'student_name' => $user->name,
            'lesson_title' => $request->lesson_title,
            'subject_name' => $request->subject_name,
        ];

        $response = $this->aiService->ask($request->message, $context);

        return response()->json([
            'reply' => $response
        ]);
    }
}
