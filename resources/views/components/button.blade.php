@props([
    'type' => 'submit',
    'variant' => 'primary',
    'size' => 'md',
])

@php
    $variants = [
        'primary' => 'background: #495057; color: white; border: none;',
        'secondary' => 'background: #6c757d; color: white; border: none;',
        'success' => 'background: #28a745; color: white; border: none;',
        'danger' => 'background: #dc3545; color: white; border: none;',
        'outline' => 'background: white; color: #495057; border: 2px solid #dee2e6;',
    ];
    
    $sizes = [
        'sm' => 'padding: 8px 16px; font-size: 13px;',
        'md' => 'padding: 12px 24px; font-size: 14px;',
        'lg' => 'padding: 16px 32px; font-size: 16px;',
    ];
@endphp

<button 
    type="{{ $type }}" 
    style="{{ $variants[$variant] }} {{ $sizes[$size] }} border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s;"
    {{ $attributes }}
>
    {{ $slot }}
</button>
