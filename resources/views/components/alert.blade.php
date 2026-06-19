@props(['type' => 'success'])

@php
    $styles = [
        'success' => 'background: #d4edda; color: #155724; border: 1px solid #c3e6cb;',
        'error' => 'background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;',
        'warning' => 'background: #fff3cd; color: #856404; border: 1px solid #ffeaa7;',
        'info' => 'background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb;',
    ];
@endphp

<div style="{{ $styles[$type] }} padding: 16px; border-radius: 8px; margin-bottom: 24px;">
    {{ $slot }}
</div>
