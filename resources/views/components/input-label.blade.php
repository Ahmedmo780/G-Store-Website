@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-[#e5e1e4] font-["Space_Grotesk"] tracking-tight mb-2']) }}>
    {{ $value ?? $slot }}
</label>
