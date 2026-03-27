@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#bc00ff] text-sm font-medium leading-5 text-[#ebb2ff] focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[#9d8ba0] hover:text-[#d3fbff] hover:border-[#504255] focus:outline-none focus:text-[#d3fbff] focus:border-[#504255] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
