@props(['currentStatus'])

@php
    use App\Enums\DamageReportProcessStage;

    $steps = DamageReportProcessStage::steps();

    // If currentStatus is string → convert to enum
    $currentStatus = $currentStatus instanceof DamageReportProcessStage
        ? $currentStatus
        : DamageReportProcessStage::from($currentStatus);

    $currentIndex = array_search($currentStatus, $steps);
@endphp

<div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
    @foreach($steps as $index => $step)
        @php
            $isActive = $index <= $currentIndex;
        @endphp

        <div style="flex: 1; display: flex; flex-direction: column; align-items: center;">
            
            <div style="
                width: 2.5rem;
                height: 2.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 9999px;
                background-color: {{ $isActive ? '#22c55e' : '#d1d5db' }};
                color: {{ $isActive ? '#ffffff' : 'inherit' }};
            ">
                @if($index < $currentIndex)
                    ✔
                @else
                    {{ $index + 1 }}
                @endif
            </div>

            <span style="font-size: 0.75rem; margin-top: 0.5rem; text-align: center;">
                {{ $step->getLabel() }}
            </span>
        </div>

        @if (!$loop->last)
            <div style="
                flex: 1;
                height: 0.25rem;
                background-color: {{ $index < $currentIndex ? '#22c55e' : '#d1d5db' }};
            "></div>
        @endif
    @endforeach
</div>