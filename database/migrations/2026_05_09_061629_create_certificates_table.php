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
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // الطالب
            $table->foreignId('subject_id')->constrained()->onDelete('cascade'); // المادة
            $table->foreignId('teacher_id')->constrained('users')->onDelete('cascade'); // المعلم المصدر
            $table->foreignId('student_mark_id')->constrained('student_marks')->onDelete('cascade'); // مرجع الدرجة
            
            $table->string('certificate_code')->unique(); // كود التحقق الفريد
            $table->string('status')->default('active'); // حالة الشهادة (active, revoked)
            
            // Snapshot Fields: تخزين البيانات وقت الصدور لضمان ثبات الشهادة
            $table->decimal('final_score', 5, 2);
            $table->string('grade_name'); // اسم الصف وقت الصدور
            
            $table->timestamp('issued_at')->useCurrent();
            $table->timestamps();

            // منع تكرار الشهادة لنفس الطالب في نفس المادة
            $table->unique(['user_id', 'subject_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
