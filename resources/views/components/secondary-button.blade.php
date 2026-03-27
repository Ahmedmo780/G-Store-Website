<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-6 py-3 bg-[#201f22] border border-[#504255]/30 rounded-lg font-semibold text-sm text-[#d3fbff] uppercase tracking-wider shadow-sm hover:bg-[#2a2a2c] hover:text-[#ebb2ff] focus:outline-none focus:ring-2 focus:ring-[#bc00ff] disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
