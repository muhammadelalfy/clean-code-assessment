@props(['maxWidth' => '700px'])

<div class="min-h-screen" style="background-color: #f8f9fa;">
    <div class="container" style="max-width: {{ $maxWidth }}; margin: 0 auto; padding: 32px 20px;">
        {{ $slot }}
    </div>
</div>
