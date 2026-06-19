@props(['title', 'description'])

<div style="margin-bottom: 32px;">
    <h1 style="font-size: 28px; font-weight: 700; color: #2c3e50; margin-bottom: 8px;">
        {{ $title }}
    </h1>
    @if($description)
        <p style="color: #6c757d; font-size: 14px;">
            {{ $description }}
        </p>
    @endif
</div>
