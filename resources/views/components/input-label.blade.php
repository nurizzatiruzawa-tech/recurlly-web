@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-xs uppercase tracking-wider text-slate-700 dark:text-slate-300']) }}>
    {{ $value ?? $slot }}
</label>
