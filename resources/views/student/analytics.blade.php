@extends('layouts.app')
@section('title', 'تحليلات التعلم - سُوار')
@section('page-title', 'تحليلات التعلم 📊')

@section('content')
<div class="row g-4 mb-4">
    {{-- Radar Chart: Subject Progress --}}
    <div class="col-lg-7">
        <div class="card h-100 border-0 shadow-sm" style="background: var(--bg2); border-radius: 28px;">
            <div class="card-header bg-transparent border-0 p-4 pb-0">
                <h5 class="fw-900 text-white mb-0">توازن المهارات حسب المواد</h5>
                <p class="text-muted small">مدى تقدمك في كل مادة دراسية</p>
            </div>
            <div class="card-body p-4 d-flex align-items-center justify-content-center">
                <div style="width: 100%; max-width: 450px;">
                    <canvas id="progressRadarChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Activity Line Chart --}}
    <div class="col-lg-5">
        <div class="card h-100 border-0 shadow-sm" style="background: var(--bg2); border-radius: 28px;">
            <div class="card-header bg-transparent border-0 p-4 pb-0">
                <h5 class="fw-900 text-white mb-0">نشاطك هذا الأسبوع</h5>
                <p class="text-muted small">عدد المهام المكتملة يومياً</p>
            </div>
            <div class="card-body p-4">
                <canvas id="activityLineChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Performance Table/Cards --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="background: var(--bg2); border-radius: 28px;">
            <div class="card-header bg-transparent border-0 p-4">
                <h5 class="fw-900 text-white mb-0">تفصيل الأداء الدراسي</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead class="bg-zinc-900">
                            <tr>
                                <th class="ps-4">المادة</th>
                                <th class="text-center">الحالة</th>
                                <th class="text-center">التقدم</th>
                                <th class="text-center">الدرجة النهائية</th>
                                <th class="text-center pe-4">التقدير</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($subjectProgress as $sp)
                            @php 
                                $mark = $marks->where('subject.name', $sp['name'])->first();
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background: {{ $sp['color'] }};"></div>
                                        <span class="fw-800">{{ $sp['name'] }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($sp['progress'] == 100)
                                        <span class="badge bg-success-light text-success px-3 py-2 rounded-pill">مكتمل</span>
                                    @elseif($sp['progress'] > 0)
                                        <span class="badge bg-primary-light text-primary px-3 py-2 rounded-pill">قيد التقدم</span>
                                    @else
                                        <span class="badge bg-zinc-800 text-muted px-3 py-2 rounded-pill">لم يبدأ</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <div class="progress" style="width: 100px; height: 6px;">
                                            <div class="progress-bar" style="width: {{ $sp['progress'] }}%; background: {{ $sp['color'] }};"></div>
                                        </div>
                                        <small class="fw-bold">{{ $sp['progress'] }}%</small>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="fw-900 text-accent">{{ $mark ? $mark->total_score . '%' : '--' }}</span>
                                </td>
                                <td class="text-center pe-4">
                                    @if($mark)
                                        @if($mark->total_score >= 90) <span class="text-warning">امتياز 👑</span>
                                        @elseif($mark->total_score >= 80) <span class="text-teal">جيد جداً ✨</span>
                                        @elseif($mark->total_score >= 50) <span class="text-primary">ناجح ✅</span>
                                        @else <span class="text-danger">تحتاج للتحسين 📚</span>
                                        @endif
                                    @else
                                        <span class="text-muted small">في انتظار الرصد</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Radar Chart
        const radarCtx = document.getElementById('progressRadarChart').getContext('2d');
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: {!! json_encode($subjectProgress->pluck('name')) !!},
                datasets: [{
                    label: 'نسبة الإنجاز',
                    data: {!! json_encode($subjectProgress->pluck('progress')) !!},
                    fill: true,
                    backgroundColor: 'rgba(124, 58, 237, 0.2)',
                    borderColor: '#7c3aed',
                    pointBackgroundColor: '#7c3aed',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: '#7c3aed'
                }]
            },
            options: {
                scales: {
                    r: {
                        angleLines: { color: 'rgba(255,255,255,0.1)' },
                        grid: { color: 'rgba(255,255,255,0.1)' },
                        pointLabels: { color: '#9ca3af', font: { size: 12, family: 'Tajawal' } },
                        suggestedMin: 0,
                        suggestedMax: 100,
                        ticks: { display: false }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });

        // Line Chart
        const lineCtx = document.getElementById('activityLineChart').getContext('2d');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($activityLog->pluck('date')) !!},
                datasets: [{
                    label: 'المهام',
                    data: {!! json_encode($activityLog->pluck('count')) !!},
                    borderColor: '#00c4b4',
                    backgroundColor: 'rgba(0, 196, 180, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4,
                    pointBackgroundColor: '#00c4b4'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: '#9ca3af', stepSize: 1 }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#9ca3af' }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
    });
</script>
@endpush

<style>
    .bg-zinc-900 { background: #09090b; }
    .bg-zinc-800 { background: #18181b; }
    .text-success-light { color: #dcfce7; }
    .bg-success-light { background: rgba(34, 197, 94, 0.15); }
</style>
@endsection
