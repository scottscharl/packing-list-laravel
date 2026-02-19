@props(['dayName', 'isActive' => false, 'label' => ''])

@php
$activeClasses = 'p-1.5 rounded px-3 border-gray-800 bg-gray-200 text-black border flex flex-col items-center uppercase font-mono';
$inactiveClasses = 'p-1.5 rounded px-3 border border-gray-200 hover:text-black flex flex-col items-center uppercase font-mono';
@endphp

<div class="flex flex-col text-center">
    <a class="{{ $isActive ? $activeClasses : $inactiveClasses }}" href="/{{ strtolower($dayName) }}">
        <div>{{ $dayName }}</div>
    </a>
    @if($label)
        <div class="rounded-full text-gray-500 p-1 font-light text-xs">{{ $label }}</div>
    @endif
</div>
