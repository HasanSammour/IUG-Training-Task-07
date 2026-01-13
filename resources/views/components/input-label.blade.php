@props(['value'])
{{--  
    <label {{ $attributes->merge(['class' => 'block font-medium text-sm text-gray-700']) }}>
--}}
{{-- Change Style classes from Tailwind to bootstrap --}}
<label {{ $attributes->merge(['class' => 'form-label fw-bold']) }}>
    {{ $value ?? $slot }}
</label>