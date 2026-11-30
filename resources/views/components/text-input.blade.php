@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
    'class' => 'mt-1.5 block w-full rounded-xl border border-neutral-800 bg-black px-4 py-3 text-base text-white placeholder-neutral-500 transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/30 disabled:opacity-50'
]) }}>