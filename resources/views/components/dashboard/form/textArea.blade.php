@props([
    'id' => '',
    'name' => '', 
    'class' => '', 
    'label' => '',
    'placeholder' => '', 
    'value' => '', 
    'required' => '', 
    'autofocus' => '', 
    'disabled' => '',
])
<div>
    <label for="{{ $id }}" class="form-label fw-semibold">{{ $label }}</label>
    <textarea
            id="{{ $id }}"
            name="{{ $name }}"
            class="{{ $class }} @error('{{ $name }}') is-invalid @enderror"
            placeholder="{{ $placeholder }}"
            {{ $required }}
            {{ $autofocus }}
            {{ $disabled }}
            >
            {{ $value }}
        </textarea>
    @error('{{ $name }}')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
