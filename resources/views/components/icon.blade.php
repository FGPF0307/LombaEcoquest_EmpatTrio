@props(['name', 'class' => ''])
@php
$icons = config('icons');
$path = $icons[$name] ?? $icons['sprout'] ?? '';
@endphp
<svg class="ic {{ $class }}" viewBox="0 0 24 24" aria-hidden="true">{!! $path !!}</svg>
