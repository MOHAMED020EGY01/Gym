@props([
    'id' => '',
    'name' => '', 
    'class' => '', 
    'label' => '',
    'value' => '', 
    'options' => [],
    'required' => '', 
    'autofocus' => '', 
    'disabled' => '',
    'prefix' => '',
    'suffix' => '',
])

<div>
    <label for="{{ $id }}" class="form-label fw-semibold">{{ $label }}</label>
    <div class="input-group">
        @if ($prefix)
            <span class="input-group-text">{{ $prefix }}</span>
        @endif
            <select 
            id="{{ $id }}" 
            name="{{ $name }}" 
            {{ $disabled }} 
            {{ $required }} 
            {{ $autofocus }}
            class="{{ $class }} @error('{{ $name }}') is-invalid @enderror"
            >
                <option disabled selected>Select</option>
                @foreach ($options as $option)
                    <option value="{{ $option->id }}" {{ $option->id == $value ? 'selected' : '' }}>{{ $option->name }}</option>
                @endforeach
            </select>
        @if ($suffix)
            <span class="input-group-text">{{ $suffix }}</span>
        @endif
    </div>
    @error('{{ $name }}')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
