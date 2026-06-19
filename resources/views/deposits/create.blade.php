@extends('layouts.app')
@section('title', 'إيداع - منصة باشونورز')
@section('page-title', 'إيداع جديد')

@section('content')
<x-container>
    <x-page-header 
        title="عملية إيداع جديدة" 
        description="قم بإيداع المبلغ على أحد مشاريعك" 
    />

    @if(session('success'))
        <x-alert type="success">{{ session('success') }}</x-alert>
    @endif

    @if(session('error'))
        <x-alert type="error">{{ session('error') }}</x-alert>
    @endif

    <x-card>
        <form action="{{ route('deposits.store') }}" method="POST">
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
                label="المبلغ (ريال)" 
                type="number"
                step="0.01"
                min="1"
                placeholder="أدخل المبلغ"
                required
            >
                <x-calculation-display type="deposit" />
            </x-form-input>

            <x-form-input 
                name="voucher_code" 
                label="كود الخصم (اختياري)"
                placeholder="أدخل كود الخصم إن وجد"
            />

            <x-alert type="info">
                <strong>ملاحظة:</strong> سيتم إضافة العمولة (8%) وضريبة القيمة المضافة (15% من العمولة) إلى المبلغ الأساسي.
            </x-alert>

            <div style="display: flex; gap: 12px;">
                <x-button type="submit" variant="primary" style="flex: 1;">
                    تأكيد الإيداع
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
    let currentDiscount = 0;
    
    function calculate() {
        const amount = parseFloat(document.getElementById('amount').value) || 0;
        
        if (amount <= 0) {
            document.getElementById('calculationDisplay').style.display = 'none';
            return;
        }
        
        const commission = amount * COMMISSION_RATE;
        const tax = commission * TAX_RATE;
        const total = amount + commission + tax - currentDiscount;
        
        document.getElementById('baseAmountDisplay').textContent = amount.toFixed(2) + ' ريال';
        document.getElementById('commissionDisplay').textContent = commission.toFixed(2) + ' ريال';
        document.getElementById('taxDisplay').textContent = tax.toFixed(2) + ' ريال';
        document.getElementById('discountDisplay').textContent = currentDiscount.toFixed(2) + ' ريال';
        document.getElementById('totalAmountDisplay').textContent = total.toFixed(2) + ' ريال';
        document.getElementById('calculationDisplay').style.display = 'block';
        
        if (currentDiscount > 0) {
            document.getElementById('discountRow').style.display = 'flex';
        } else {
            document.getElementById('discountRow').style.display = 'none';
        }
    }
    
    function checkVoucher() {
        const voucherCode = document.getElementById('voucher_code').value.trim();
        const amount = parseFloat(document.getElementById('amount').value) || 0;
        const projectId = document.getElementById('project_id').value;
        
        if (!voucherCode || amount <= 0 || !projectId) {
            currentDiscount = 0;
            calculate();
            return;
        }
        
        fetch('/api/vouchers/calculate-discount', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                voucher_code: voucherCode,
                amount: amount,
                project_id: projectId
            })
        })
        .then(response => response.json())
        .then(data => {
            currentDiscount = data.discount || 0;
            calculate();
        })
        .catch(() => {
            currentDiscount = 0;
            calculate();
        });
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('amount').addEventListener('input', calculate);
        document.getElementById('project_id').addEventListener('change', checkVoucher);
        
        let voucherTimeout;
        document.getElementById('voucher_code').addEventListener('input', function() {
            clearTimeout(voucherTimeout);
            voucherTimeout = setTimeout(checkVoucher, 500);
        });
        
        if (document.getElementById('amount').value) {
            calculate();
        }
    });
})();
</script>
@endpush
