@props([
    'id' => '',
    'name' => '', 
    'type' => 'text', 
    'class' => '', 
    'label' => '',
    'placeholder' => '', 
    'value' => '', 
    'required' => '', 
    'autofocus' => '', 
    'disabled' => '',
    'checked' => '',
    'multiple' => '',
    'prefix' => '',
    'suffix' => '',
])

<div>
    <label for="{{ $id }}" class="form-label fw-semibold">{{ $label }}</label>
    <div class="input-group">
        @if ($prefix)
            <span class="input-group-text">{!! $prefix !!}</span>
        @endif
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            class="{{ $class }} @error('{{ $name }}') is-invalid @enderror"
            placeholder="{{ $placeholder }}"
            value="{{ $value }}"
            {{ $required }}
            {{ $autofocus }}
            {{ $disabled }}
            {{ $checked }}
            {{ $multiple }}>
        @if ($suffix)
            <span class="input-group-text">{!! $suffix !!}</span>
        @endif
    </div>
    @error('{{ $name }}')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
