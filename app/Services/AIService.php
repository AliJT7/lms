<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    protected $apiKey;
    protected $apiEndpoint = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent';

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    /**
     * إرسال رسالة إلى الذكاء الاصطناعي مع السياق.
     */
    public function ask($message, $context = [])
    {
        // إذا لم يوجد مفتاح API، نستخدم الوضع التجريبي للعرض
        if (empty($this->apiKey)) {
            return $this->getDemoResponse($message, $context);
        }

        try {
            $prompt = $this->buildPrompt($message, $context);
            
            $response = Http::post($this->apiEndpoint . '?key=' . $this->apiKey, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 500,
                ]
            ]);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text') ?? 'عذراً، لم أستطع معالجة الرد حالياً.';
            }

            Log::error('Gemini API Error: ' . $response->body());
            return "عذراً، واجهت مشكلة في الاتصال بمحرك الذكاء الاصطناعي.";

        } catch (\Exception $e) {
            Log::error('AI Service Exception: ' . $e->getMessage());
            return "حدث خطأ غير متوقع أثناء محاولة الإجابة.";
        }
    }

    /**
     * بناء النص التحفيزي (Prompt) مع السياق.
     */
    protected function buildPrompt($message, $context)
    {
        $studentName = $context['student_name'] ?? 'طالب سُوار';
        $lessonTitle = $context['lesson_title'] ?? 'غير محدد';
        $subjectName = $context['subject_name'] ?? 'عام';

        return "أنت مساعد تعليمي ذكي في منصة 'سُوار' التعليمية. اسمك 'سُوار AI'.
                أنت تتحدث مع الطالب: {$studentName}.
                الطالب حالياً يدرس مادة: {$subjectName}، وتحديداً درس: '{$lessonTitle}'.
                مهمتك هي الإجابة على أسئلة الطالب بطريقة تعليمية، مشجعة، وبسيطة. 
                إذا سألك عن الدرس، حاول تقديم شرح مبسط أو نصيحة دراسية.
                رد دائماً باللغة العربية بأسلوب ودود.
                
                سؤال الطالب هو: {$message}";
    }

    /**
     * ردود تجريبية في حال عدم توفر مفتاح API (لغرض العرض فقط).
     */
    protected function getDemoResponse($message, $context)
    {
        $lesson = $context['lesson_title'] ?? 'دروسك';
        
        $responses = [
            'مرحباً' => "أهلاً بك يا {$context['student_name']}! أنا مساعدك الذكي في سُوار. كيف يمكنني مساعدتك في درس {$lesson} اليوم؟",
            'شكراً' => "العفو! أنا هنا دائماً لمساعدتك في رحلتك التعليمية. استمر في الاجتهاد!",
            'كيف حالك' => "أنا بخير وأشعر بالحماس لمساعدتك في تعلم أشياء جديدة اليوم! هل لديك سؤال حول المادة؟",
            'default' => "هذا سؤال رائع! في الوضع التجريبي للمنصة، يمكنني إخبارك أنني جاهز للارتباط بمحركات الذكاء الاصطناعي (مثل Gemini) للإجابة على كافة تساؤلاتك حول {$lesson} بشكل تفصيلي."
        ];

        foreach ($responses as $key => $val) {
            if (str_contains($message, $key)) return $val;
        }

        return $responses['default'];
    }
}
