@props([
    'name',
    'label',
    'options' => [],
    'required' => false,
    'placeholder' => 'اختر من القائمة',
    'selected' => null,
])

<div style="margin-bottom: 24px;">
    <label for="{{ $name }}" style="display: block; font-weight: 600; color: #2c3e50; margin-bottom: 8px; font-size: 14px;">
        {{ $label }}
        @if($required)
            <span style="color: #dc3545;">*</span>
        @endif
    </label>
    
    <select 
        name="{{ $name }}" 
        id="{{ $name }}" 
        style="width: 100%; padding: 12px 16px; border: 1px solid #dee2e6; border-radius: 8px; font-size: 14px; color: #495057; background-color: white;"
        @if($required) required @endif
    >
        <option value="">{{ $placeholder }}</option>
        @foreach($options as $key => $value)
            @if(is_object($value))
                {{-- Collection of objects (e.g. projects) --}}
                <option 
                    value="{{ $value->id }}" 
                    {{ old($name, $selected) == $value->id ? 'selected' : '' }}
                >
                    {{ $value->title }}
                </option>
            @else
                {{-- Associative array (e.g. ['client' => 'عميل']) --}}
                <option 
                    value="{{ $key }}" 
                    {{ old($name, $selected) == $key ? 'selected' : '' }}
                >
                    {{ $value }}
                </option>
            @endif
        @endforeach
    </select>
    
    @error($name)
        <span style="color: #dc3545; font-size: 13px; margin-top: 4px; display: block;">{{ $message }}</span>
    @enderror
</div>
