@props(['currentStatus', 'currentReport' => null])

@php
use App\Enums\DamageReportProcessStage;
use App\Enums\DamageReportStatus;

$steps = DamageReportProcessStage::steps();

// Normalize to enum
$currentStatus = $currentStatus instanceof DamageReportProcessStage
? $currentStatus
: DamageReportProcessStage::from($currentStatus);

$currentIndex = array_search($currentStatus, $steps);

// Map stage → heroicon SVG path (inline)
$stageIcons = [
DamageReportProcessStage::UNDER_DISTRICT_SUPERVISOR_REVIEW->value => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
DamageReportProcessStage::UNDER_GIS_REVIEW->value => 'M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z',
DamageReportProcessStage::UNDER_GENERAL_SUPERVISOR_REVIEW->value => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z',
DamageReportProcessStage::APPROVED->value => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
];

// Overall report status for the status pill
$reportStatus = $currentReport?->status;
$statusColors = [
'SUBMITTED' => ['bg' => '#f1f5f9', 'text' => '#475569', 'border' => '#cbd5e1'],
'UNDER_REVIEW' => ['bg' => '#eff6ff', 'text' => '#1d4ed8', 'border' => '#bfdbfe'],
'PRE_APPROVED' => ['bg' => '#f0fdf4', 'text' => '#15803d', 'border' => '#bbf7d0'],
'REJECTED' => ['bg' => '#fef2f2', 'text' => '#b91c1c', 'border' => '#fecaca'],
'NEED_COMPLETION' => ['bg' => '#fffbeb', 'text' => '#92400e', 'border' => '#fde68a'],
'FIELD_VERIFICATION_REQUIRED' => ['bg' => '#fff7ed', 'text' => '#c2410c', 'border' => '#fed7aa'],
'FIELD_VERIFICATION_IN_PROGRESS' => ['bg' => '#fef3c7', 'text' => '#78350f', 'border' => '#fcd34d'],
'FIELD_VERIFIED' => ['bg' => '#ecfdf5', 'text' => '#047857', 'border' => '#6ee7b7'],
'APPROVED' => ['bg' => '#f0fdf4', 'text' => '#166534', 'border' => '#86efac'],
'ESCALATED' => ['bg' => '#fdf4ff', 'text' => '#86198f', 'border' => '#f0abfc'],
];

$statusKey = $reportStatus?->value ?? 'SUBMITTED';
$statusColor = $statusColors[$statusKey] ?? $statusColors['SUBMITTED'];
$statusLabel = $reportStatus?->getLabel() ?? '';
@endphp

{{-- ─── Outer wrapper ─────────────────────────────────────────────── --}}
<div style="font-family: inherit;">

    {{-- Status pill row --}}
    @if($reportStatus)
    <div style="display:flex;align-items:center;justify-content:flex-end;margin-bottom:12px;">
        <div style="display:inline-flex;align-items:center;gap:8px;
                    padding:5px 14px;border-radius:9999px;
                    background:{{ $statusColor['bg'] }};
                    border:1px solid {{ $statusColor['border'] }};
                    font-size:12px;font-weight:600;color:{{ $statusColor['text'] }};
                    box-shadow:0 1px 3px rgba(0,0,0,.06);">
            <span style="width:8px;height:8px;border-radius:50%;background:{{ $statusColor['text'] }};
                         display:inline-block;opacity:.85;"></span>
            {{ $statusLabel }}
        </div>
    </div>
    @endif

    {{-- ─── Stepper ─────────────────────────────────────────────────── --}}
    <div style="position:relative;display:flex;align-items:flex-start;justify-content:space-between;
                padding:8px 0 20px;overflow:hidden;">

        @foreach($steps as $index => $step)
        @php
        $isDone = $index < $currentIndex;
            $isCurrent=$index===$currentIndex;
            $isPending=$index> $currentIndex;

            // Circle colours
            $circleBg = $isDone ? '#16a34a' : ($isCurrent ? '#2563eb' : '#e5e7eb');
            $circleText = ($isDone || $isCurrent) ? '#ffffff' : '#9ca3af';
            $circleBorder = $isDone ? '#15803d' : ($isCurrent ? '#1d4ed8' : '#d1d5db');
            $labelColor = $isDone ? '#15803d' : ($isCurrent ? '#1d4ed8' : '#9ca3af');
            $iconPath = $stageIcons[$step->value] ?? null;
            @endphp

            <div style="flex:1;display:flex;flex-direction:column;align-items:center;position:relative;z-index:1;">

                {{-- Circle --}}
                <div style="
                    position: relative;
                    width: 44px; height: 44px;
                    border-radius: 50%;
                    background: {{ $circleBg }};
                    border: 2px solid {{ $circleBorder }};
                    color: {{ $circleText }};
                    display: flex; align-items: center; justify-content: center;
                    font-size: 15px; font-weight: 700;
                    box-shadow: {{ $isCurrent ? '0 0 0 4px rgba(37,99,235,.15), 0 2px 8px rgba(0,0,0,.12)' : '0 1px 4px rgba(0,0,0,.08)' }};
                    transition: all .3s ease;
                ">
                    @if($isDone)
                    {{-- Checkmark SVG --}}
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                        style="width:20px;height:20px;">
                        <path fill-rule="evenodd"
                            d="M19.916 4.626a.75.75 0 01.208 1.04l-9 13.5a.75.75 0 01-1.154.114l-6-6a.75.75 0 011.06-1.06l5.353 5.353 8.493-12.739a.75.75 0 011.04-.208z"
                            clip-rule="evenodd" />
                    </svg>
                    @elseif($isCurrent && $iconPath)
                    {{-- Stage icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.8" stroke="currentColor" style="width:20px;height:20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}" />
                    </svg>
                    @else
                    <span style="font-size:13px;">{{ $index + 1 }}</span>
                    @endif

                    {{-- Pulse ring for current step --}}
                    @if($isCurrent)
                    <span style="
                        position:absolute;inset:-6px;border-radius:50%;
                        border:2px solid rgba(37,99,235,.35);
                        animation:stepperPulse 1.8s ease-out infinite;
                        pointer-events:none;
                    "></span>
                    @endif
                </div>

                {{-- Label --}}
                <div style="margin-top:8px;text-align:center;max-width:90px;">
                    <span style="
                        font-size:11px;font-weight:{{ $isCurrent ? '700' : '500' }};
                        color:{{ $labelColor }};
                        line-height:1.3;display:block;
                    ">
                        {{ $step->getLabel() }}
                    </span>
                </div>
            </div>

            {{-- Connector line between steps --}}
            @if(!$loop->last)
            @php
            $lineColor = $isDone ? '#16a34a' : '#e5e7eb';
            $lineGradient = $isCurrent
            ? 'linear-gradient(90deg, #2563eb 0%, #e5e7eb 100%)'
            : ($isDone ? '#16a34a' : '#e5e7eb');
            @endphp
            <div style="
                    flex: 1;
                    height: 3px;
                    margin-top: 20px;
                    border-radius: 2px;
                    background: {{ $isCurrent ? $lineGradient : $lineColor }};
                    transition: background .4s ease;
                    position: relative; z-index: 0;
                "></div>
            @endif
            @endforeach
    </div>
</div>

{{-- Pulse keyframe animation --}}
<style>
    @keyframes stepperPulse {
        0% {
            transform: scale(1);
            opacity: .7;
        }

        70% {
            transform: scale(1.45);
            opacity: 0;
        }

        100% {
            transform: scale(1.45);
            opacity: 0;
        }
    }
</style>