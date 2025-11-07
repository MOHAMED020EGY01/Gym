@props([
'id' => '',
'name' => '',
'class' => '',
'label' => '',
'placeholder' => '',
'value' => '',
'required' => '',
'disabled' => '',
'autofocus' => '',
'prefix' => '',
'suffix' => '',
'options' => [],
'default' => true,
'button' => false,
'reset' => false,
])
<div class="input-group">
    @if($prefix)
        <span class="input-group-text">{!! $prefix !!}</span>
    @endif

    <select 
    id="{{ $id }}" 
    name="{{ $name }}" 
    value="{{ $value }}" 
    placeholder="{{ $placeholder }}" 
    {{ $required }}
    {{ $disabled }}
    {{ $autofocus }}
    class="form-control  @error($name) is-invalid @enderror {{ $class }}">
    @if($default)
        <option disabled selected>{{ $placeholder }}</option>
    @endif

    @foreach ($options as $keys => $values)
        <option value="{{ $keys }}" {{ $keys == $values ? 'selected' : '' }}>{{ $values }}</option>
    @endforeach

    </select>
    @if($suffix)
        <span class="input-group-text">{!! $suffix !!}</span>
    @endif



    @if($button)
        <button type="submit" class="btn btn-outline-primary mx-2">
            <i class="fas fa-search"></i>
        </button>
    @endif

    @if($reset)
    <button type="reset" class="btn btn-outline-secondary mx-2">
        <i class="fas fa-redo-alt"></i>
    </button>
    @endif

    @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>