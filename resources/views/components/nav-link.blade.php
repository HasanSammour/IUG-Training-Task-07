{{--
@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-indigo-400 text-sm font-medium leading-5 text-gray-900 focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
--}}

{{-- Change Style classes from Tailwind to bootstrap --}}
@props(['active' => false])

@php
$baseClasses = 'nav-link d-flex align-items-center';
$activeClasses = $active ? 'active fw-bold text-primary' : 'text-muted';
$hoverClasses = 'hover:text-dark hover-bg-light rounded px-2 py-1';
$classes = $baseClasses . ' ' . $activeClasses . ' ' . $hoverClasses;
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}
   @if($active) aria-current="page" @endif>
    {{ $slot }}
</a>

<style>
    .nav-link.hover-bg-light:hover {
        background-color: rgba(0, 0, 0, 0.05);
    }
    
    .nav-link.active {
        color: #0d6efd !important; /* Bootstrap primary color */
        position: relative;
    }
    
    .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 20px;
        height: 3px;
        background-color: #0d6efd;
        border-radius: 2px;
    }
</style>