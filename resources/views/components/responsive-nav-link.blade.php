@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#bc00ff] text-start text-base font-medium text-[#ebb2ff] bg-[#201f22] focus:outline-none focus:text-[#ebb2ff] focus:bg-[#2a2a2c] focus:border-[#bc00ff] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[#9d8ba0] hover:text-[#d3fbff] hover:bg-[#201f22] hover:border-[#504255] focus:outline-none focus:text-[#d3fbff] focus:bg-[#201f22] focus:border-[#504255] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
