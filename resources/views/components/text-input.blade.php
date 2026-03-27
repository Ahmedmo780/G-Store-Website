@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full bg-[#0e0e10] border border-[#504255]/30 rounded-lg px-4 py-3 text-[#e5e1e4] placeholder-[#9d8ba0] focus:outline-none focus:ring-2 focus:ring-[#bc00ff] focus:border-transparent transition-all duration-300']) }}>
