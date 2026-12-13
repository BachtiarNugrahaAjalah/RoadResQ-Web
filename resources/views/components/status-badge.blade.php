@php
    /** @var \App\Enums\ReportStatus $status */
@endphp
<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium border whitespace-nowrap {{ $status->badgeClasses() }}">
    <span class="w-1.5 h-1.5 rounded-full bg-current opacity-80 shrink-0"></span>
    {{ $status->label() }}
</span>
