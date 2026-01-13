@props(['active'])

{{--
@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-indigo-400 text-start text-base font-medium text-indigo-700 bg-indigo-50 focus:outline-none focus:text-indigo-800 focus:bg-indigo-100 focus:border-indigo-700 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
--}}

{{-- Change Style classes from Tailwind to bootstrap --}}
@php
$classes = ($active ?? false)
            ? 'nav-link active fw-bold ps-3 border-start border-3 border-primary bg-primary bg-opacity-10'
            : 'nav-link ps-3 border-start border-3 border-transparent hover-bg-light';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

<style>
    .nav-link.hover-bg-light:hover {
        background-color: rgba(0,0,0,0.05);
    }
</style>