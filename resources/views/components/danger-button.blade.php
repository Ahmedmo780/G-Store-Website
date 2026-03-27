<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-6 py-3 bg-[#93000a] border border-[#ffb4ab]/30 rounded-lg font-semibold text-sm text-[#ffb4ab] uppercase tracking-wider shadow-sm hover:bg-[#a00010] hover:text-[#ffdad6] focus:outline-none focus:ring-2 focus:ring-[#ffb4ab] disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
