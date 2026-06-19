@props(['padding' => '32px'])

<div style="background: #ffffff; border-radius: 14px; padding: {{ $padding }}; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); border: 1px solid #e9ecef;">
    {{ $slot }}
</div>
