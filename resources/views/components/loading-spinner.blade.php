@props([
    'size' => 'default',
    'text' => null,
])

@php
    $sizeClasses = [
        'small' => 'width: 20px; height: 20px; border-width: 2px;',
        'default' => 'width: 40px; height: 40px; border-width: 4px;',
        'large' => 'width: 60px; height: 60px; border-width: 5px;',
    ];
    $style = $sizeClasses[$size] ?? $sizeClasses['default'];
@endphp

<div style="text-align: center; padding: {{ $text ? '60px 20px' : '0' }};">
    <div class="loading-spinner" style="{{ $style }}"></div>
    @if($text)
        <p style="margin-top: 20px; color: #6c757d;">{{ $text }}</p>
    @endif
</div>
