
{{--
@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-white'])

@php
$alignmentClasses = match ($align) {
    'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
    'top' => 'origin-top',
    default => 'ltr:origin-top-right rtl:origin-top-left end-0',
};

$width = match ($width) {
    '48' => 'w-48',
    default => $width,
};
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute z-50 mt-2 {{ $width }} rounded-md shadow-lg {{ $alignmentClasses }}"
            style="display: none;"
            @click="open = false">
        <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>

--}}

{{-- 
    CHANGED FROM ALPINE.JS TO BOOTSTRAP DROPDOWN
    Reason: Our project uses Bootstrap for styling, so we should use Bootstrap's 
    native dropdown system for consistency and to avoid JavaScript conflicts.
    
    Removed: All Alpine.js directives (x-data, x-show, x-transition, @click.outside)
    Added: Bootstrap dropdown classes and data attributes
--}}

@props(['align' => 'end', 'width' => null])

{{-- 
    CHANGED: Alignment mapping from Tailwind to Bootstrap classes
    'left'  → 'dropdown-menu-start' (aligns dropdown to left)
    'top'   → 'dropdown-menu-center' (centers dropdown)
    'right' → 'dropdown-menu-end' (aligns dropdown to right - Bootstrap default)
--}}
@php
$alignmentClass = match ($align) {
    'left' => 'dropdown-menu-start',
    'top' => 'dropdown-menu-center',
    default => 'dropdown-menu-end', // Bootstrap's 'end' is equivalent to 'right'
};
@endphp

{{-- 
    CHANGED: Wrapper div from Alpine.js to Bootstrap dropdown structure
    Removed: x-data, @click.outside, @close.stop Alpine.js directives
    Added: Standard Bootstrap dropdown container
--}}
<div class="dropdown">
    {{-- 
        TRIGGER SLOT: This is where the dropdown toggle button/content goes
        IMPORTANT: The trigger element must have:
        1. class="dropdown-toggle"
        2. data-bs-toggle="dropdown"
        3. type="button" (if it's a button)
        
        Example trigger in your view:
        <x-slot name="trigger">
            <button class="btn btn-secondary dropdown-toggle" 
                    type="button" 
                    data-bs-toggle="dropdown">
                Menu
            </button>
        </x-slot>
    --}}
    {{ $trigger }}
    
    {{-- 
        CHANGED: Dropdown menu from Alpine.js transition div to Bootstrap ul
        Removed: x-show, x-transition, @click Alpine.js directives
        Removed: Inline style="display: none;"
        Added: Bootstrap dropdown-menu class structure
        
        CONTENT SLOT: This is where dropdown items go
        Items should use the <x-dropdown-link> component we already updated
        OR use Bootstrap's <li><a class="dropdown-item"> structure
    --}}
    <ul class="dropdown-menu {{ $alignmentClass }} {{ $width ? 'w-' . $width : '' }} shadow-lg">
        {{ $content }}
    </ul>
</div>