@props(['type' => 'deposit'])

<div id="calculationDisplay" style="display: none; margin-top: 16px; padding: 16px; background: #f8f9fa; border-radius: 8px; border: 1px solid #dee2e6;">
    <div style="margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #dee2e6;">
        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
            <span style="color: #6c757d; font-size: 14px;">المبلغ الأساسي:</span>
            <span style="color: #2c3e50; font-weight: 600; font-size: 14px;" id="baseAmountDisplay">0.00 ريال</span>
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
            <span style="color: {{ $type === 'deposit' ? '#2c3e50' : '#dc3545' }}; font-size: 14px;">
                العمولة (<span id="commissionRateDisplay">8</span>%):
            </span>
            <span style="color: {{ $type === 'deposit' ? '#2c3e50' : '#dc3545' }}; font-weight: 600; font-size: 14px;" id="commissionDisplay">0.00 ريال</span>
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
            <span style="color: {{ $type === 'deposit' ? '#2c3e50' : '#dc3545' }}; font-size: 14px;">الضريبة (15%):</span>
            <span style="color: {{ $type === 'deposit' ? '#2c3e50' : '#dc3545' }}; font-weight: 600; font-size: 14px;" id="taxDisplay">0.00 ريال</span>
        </div>
        
        @if($type === 'deposit')
            <div id="discountRow" style="display: none; justify-content: space-between; margin-bottom: 8px;">
                <span style="color: #28a745; font-size: 14px;">الخصم:</span>
                <span style="color: #28a745; font-weight: 600; font-size: 14px;" id="discountDisplay">0.00 ريال</span>
            </div>
        @endif
    </div>
    
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <span style="color: #2c3e50; font-weight: 700; font-size: 16px;">
            {{ $type === 'deposit' ? 'المبلغ الإجمالي المستحق:' : 'المبلغ الذي سيصل لحسابك:' }}
        </span>
        <span style="color: #495057; font-weight: 700; font-size: 18px;" id="totalAmountDisplay">0.00 ريال</span>
    </div>
</div>
