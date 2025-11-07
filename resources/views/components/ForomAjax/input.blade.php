@props([
'id' => '',
'name' => '',
'class' => 'form-control',
'type' => 'text',
'placeholder' => '',
'value' => '',
])

<input
    id="{{ $id }}"
    name="{{ $name }}"
    type="{{ $type }}"
    value="{{ old($name, $value) }}"
    placeholder="{{ $placeholder }}"
    class="{{ $class }}"
    {{ $attributes }}>