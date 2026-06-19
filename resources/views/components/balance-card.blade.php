@props([
    'label' => 'إجمالي الرصيد',
])

<div class="balance-card">
    <div class="balance-amount" id="total-operations">
        <x-loading-spinner size="small" />
    </div>
    <div class="balance-label">{{ $label }}</div>
</div>
