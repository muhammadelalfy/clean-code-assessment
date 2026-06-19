@extends('layouts.app')
@section('title', 'سحب - منصة باشونورز')
@section('page-title', 'سحب جديد')

@section('content')
<x-container>
    <x-page-header 
        title="عملية سحب جديدة" 
        :description="auth()->guard('freelancer')->check() ? 'قم بسحب أرباحك من تنفيذ المشاريع' : 'قم باسترداد المبلغ المدفوع مسبقاً'" 
    />

    @if(session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    @if(session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    <x-card>
        <form action="{{ auth()->guard('client')->check() ? route('client.withdrawals.store') : route('freelancer.withdrawals.store') }}" method="POST">
            @csrf

            <x-form-select 
                name="project_id" 
                label="المشروع" 
                :options="$availableProjects"
                placeholder="اختر المشروع"
                required 
            />

            <x-form-input 
                name="amount" 
                label="المبلغ الأساسي (ريال)" 
                type="number"
                step="0.01"
                min="1"
                placeholder="أدخل المبلغ المراد سحبه"
                required
            >
                <x-calculation-display type="withdrawal" />
            </x-form-input>

            <x-alert type="info">
                <strong>ملاحظة:</strong> سيتم خصم العمولة (8%) وضريبة القيمة المضافة (15% من العمولة) من المبلغ الأساسي.
            </x-alert>

            <div style="display: flex; gap: 12px;">
                <x-button type="submit" variant="primary" style="flex: 1;">
                    تأكيد السحب
                </x-button>
                <a href="{{ route('operations.index') }}" 
                   style="flex: 1; background: white; color: #495057; padding: 12px 24px; border: 2px solid #dee2e6; border-radius: 8px; font-size: 14px; font-weight: 600; text-align: center; text-decoration: none; display: block;">
                    إلغاء
                </a>
            </div>
        </form>
    </x-card>
</x-container>
@endsection

@push('scripts')
<script>
(function() {
    const COMMISSION_RATE = 0.08;
    const TAX_RATE = 0.15;
    
    function calculate() {
        const amount = parseFloat(document.getElementById('amount').value) || 0;
        
        if (amount <= 0) {
            document.getElementById('calculationDisplay').style.display = 'none';
            return;
        }
        
        const commission = amount * COMMISSION_RATE;
        const tax = commission * TAX_RATE;
        const finalAmount = amount - commission - tax;
        
        document.getElementById('baseAmountDisplay').textContent = amount.toFixed(2) + ' ريال';
        document.getElementById('commissionRateDisplay').textContent = (COMMISSION_RATE * 100).toFixed(0);
        document.getElementById('commissionDisplay').textContent = commission.toFixed(2) + ' ريال';
        document.getElementById('taxDisplay').textContent = tax.toFixed(2) + ' ريال';
        document.getElementById('finalAmountDisplay').textContent = finalAmount.toFixed(2) + ' ريال';
        document.getElementById('calculationDisplay').style.display = 'block';
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('amount').addEventListener('input', calculate);
        
        if (document.getElementById('amount').value) {
            calculate();
        }
    });
})();
</script>
@endpush
