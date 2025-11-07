@props([
'id' => '',
'name' => '',
'class' => '',
'placeholder' => '',
'value' => '',
'required' => '',
'disabled' => '',
'autofocus' => '',
'options' => [],
'default' => "",

])
<select 
    id="{{ $id }}" 
    name="{{ $name }}" 
    value="{{ $value }}" 
    placeholder="{{ $placeholder }}" 
    {{ $required }}
    {{ $disabled }}
    {{ $autofocus }}
    class="form-control">
    @if($default)
        <option disabled value="" selected>{{ $placeholder }}</option>
    @endif

    @foreach ($options as $keys => $values)
        <option value="{{ $keys }}" {{ $keys == $value ? 'selected' : '' }}>{{ $values }}</option>
    @endforeach
</select>

 