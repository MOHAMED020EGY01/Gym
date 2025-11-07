@props([
'id' => '',
'name' => '',
'class' => '',
'type' => 'text',
'label' => '',
'placeholder' => '',
'value' => '',
'required' => "",
'disabled' => "",
'autofocus' => "",
'prefix' => '',
'suffix' => '',
'button' => false,
'reset' => false,
])
<div class="input-group">
    @if($prefix)
    <span for="{{ $id }}" class="input-group-text">{!! $prefix !!}</span>
    @endif

    <input 
    id="{{ $id }}" 
    name="{{ $name }}" 
    type="{{ $type }}" 
    value="{{ $value }}" 
    placeholder="{{ $placeholder }}" 
    {{ $required }}
    {{ $disabled }}
    {{ $autofocus }}
    class="form-control
    @error($name) is-invalid @enderror 
    {{ $class }}
    ">

    @if($suffix)
        <span for="{{ $id }}" class="input-group-text">{!! $suffix !!}</span>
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

