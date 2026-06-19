@props([
    'id',
    'title',
    'bodyId' => null,
])

@php
    $bodyId = $bodyId ?? ($id === 'operation-modal' ? 'modal-body' : ($id === 'invoice-modal' ? 'invoice-modal-body' : $id . '-body'));
    $closeClass = $id === 'invoice-modal' ? 'close close-invoice' : 'close';
@endphp

<div id="{{ $id }}" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <span class="{{ $closeClass }}">&times;</span>
            <h2>{{ $title }}</h2>
        </div>
        <div class="modal-body" id="{{ $bodyId }}">
            {{ $slot }}
        </div>
    </div>
</div>
