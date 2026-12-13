@php
    /** @var \App\Enums\ReportUrgency|null $urgency */
    $label = $urgency?->label() ?? 'Belum Ditentukan';
    $classes = $urgency?->badgeClasses() ?? 'bg-slate-100 text-slate-500 border-slate-200';
@endphp
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium border whitespace-nowrap {{ $classes }}">
    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-75 shrink-0"></span>
    Urgensi: {{ $label }}
</span>
