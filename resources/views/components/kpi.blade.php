@props(['title', 'value', 'color'])

<div class="bg-white rounded-xl p-6 shadow border border-slate-100">
    <p class="text-sm text-slate-500">{{ $title }}</p>
    <p class="text-3xl font-semibold text-{{ $color }}-600 mt-2">
        {{ $value }}
    </p>
</div>
