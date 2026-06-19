@props([
    'name',
    'label',
    'required' => false,
    'placeholder' => '',
    'value' => '',
    'rows' => 4,
])

<div style="margin-bottom: 24px;">
    <label for="{{ $name }}" style="display: block; font-weight: 600; color: #2c3e50; margin-bottom: 8px; font-size: 14px;">
        {{ $label }}
        @if($required)
            <span style="color: #dc3545;">*</span>
        @endif
    </label>
    
    <textarea 
        name="{{ $name }}" 
        id="{{ $name }}" 
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        style="width: 100%; padding: 12px 16px; border: 1px solid #dee2e6; border-radius: 8px; font-size: 14px; color: #495057; resize: vertical;"
        @if($required) required @endif
    >{{ old($name, $value) }}</textarea>
    
    @error($name)
        <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">{{ $message }}</span>
    @enderror
</div>
