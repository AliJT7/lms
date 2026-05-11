<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    /**
     * عرض قائمة شهادات الطالب.
     */
    public function index()
    {
        $certificates = Certificate::where('user_id', Auth::id())
            ->where('status', 'active') // عرض الشهادات المفعلة فقط
            ->with(['subject', 'teacher'])
            ->latest()
            ->get();
            
        return view('student.certificates.index', compact('certificates'));
    }

    /**
     * عرض الشهادة بتصميم احترافي.
     */
    public function show(Certificate $certificate)
    {
        // التحقق من أن الشهادة تخص الطالب المسجل وأنها مفعلة
        if ($certificate->user_id !== Auth::id() || $certificate->status !== 'active') {
            abort(403, 'هذه الشهادة غير متاحة حالياً.');
        }

        return view('student.certificates.show', compact('certificate'));
    }

    /**
     * التحقق من صحة الشهادة عبر الكود (رابط عام).
     */
    public function verify($code)
    {
        $certificate = Certificate::where('certificate_code', $code)
            ->with(['student', 'subject', 'teacher'])
            ->first();

        // التحقق من وجود الشهادة وأنها ليست ملغية (Revoked)
        if (!$certificate || $certificate->status !== 'active') {
            return view('certificate.verify_failed', ['code' => $code]);
        }

        return view('certificate.verify_success', compact('certificate'));
    }
}
