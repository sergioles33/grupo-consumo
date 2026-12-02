@props(['disabled' => false])

@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'rounded-xl border border-[#1B3B2B]/25 dark:border-[#EBE5DC]/20 bg-[#FAF7F2] dark:bg-[#10241A] text-[#1B3B2B] dark:text-[#EBE5DC] placeholder-[#1B3B2B]/45 dark:placeholder-[#EBE5DC]/45 shadow-sm focus:outline-none focus:ring-0 focus:border-[#FF6B35] dark:focus:border-[#8FB996] transition-colors duration-200']) !!}>