@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'bag' => 'default', 'id' => null])
@php
    $id ??= $bag.'_'.$name;
    $failed = $errors->getBag($bag);
    $secret = in_array($type, ['password', 'file'], true);
@endphp
<div>
    <label for="{{ $id }}" class="label">{{ $label }}</label>
    @if ($type === 'password')
        <div class="relative" x-data="{ show: false }">
            <input id="{{ $id }}" name="{{ $name }}" type="password" :type="show ? 'text' : 'password'" dir="ltr" {{ $attributes->merge(['class' => 'input pl-16 text-right']) }}>
            <button type="button" @click="show = !show" x-text="show ? 'إخفاء' : 'إظهار'" class="absolute inset-y-0 left-0 px-3 text-sm font-bold text-brand">إظهار</button>
        </div>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" @unless($secret) value="{{ $failed->any() || ! $errors->any() ? old($name, $value) : $value }}" @endunless {{ $attributes->merge(['class' => 'input']) }}>
    @endif
    @if ($hint)<p class="hint">{{ $hint }}</p>@endif
    @foreach ($failed->get($name) as $message)<p class="error">{{ $message }}</p>@endforeach
</div>
