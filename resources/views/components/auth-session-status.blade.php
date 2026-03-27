@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-[#d3fbff] bg-[#00686f]/20 border border-[#d3fbff]/30 rounded-lg px-4 py-3 mb-4']) }}>
        ✓ {{ $status }}
    </div>
@endif
