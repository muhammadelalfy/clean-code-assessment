@props([
    'name',
    'label',
    'type' => 'text',
    'required' => false,
    'placeholder' => '',
    'value' => '',
    'min' => null,
    'step' => null,
])

<div style="margin-bottom: 24px;">
    <label for="{{ $name }}" style="display: block; font-weight: 600; color: #2c3e50; margin-bottom: 8px; font-size: 14px;">
        {{ $label }}
        @if($required)
            <span style="color: #dc3545;">*</span>
        @endif
    </label>
    
    <input 
        type="{{ $type }}" 
        name="{{ $name }}" 
        id="{{ $name }}" 
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        style="width: 100%; padding: 12px 16px; border: 1px solid #dee2e6; border-radius: 8px; font-size: 14px; color: #495057;"
        @if($required) required @endif
        @if($min !== null) min="{{ $min }}" @endif
        @if($step !== null) step="{{ $step }}" @endif
    >
    
    @error($name)
        <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">{{ $message }}</span>
    @enderror
    
    {{ $slot }}
</div>
