{{--
@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl'
])

@php
$maxWidth = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth];
@endphp

<div
    x-data="{
        show: @js($show),
        focusables() {
            // All focusable element types...
            let selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])'
            return [...$el.querySelectorAll(selector)]
                // All non-disabled elements...
                .filter(el => ! el.hasAttribute('disabled'))
        },
        firstFocusable() { return this.focusables()[0] },
        lastFocusable() { return this.focusables().slice(-1)[0] },
        nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
        prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable() },
        nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1) },
        prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) -1 },
    }"
    x-init="$watch('show', value => {
        if (value) {
            document.body.classList.add('overflow-y-hidden');
            {{ $attributes->has('focusable') ? 'setTimeout(() => firstFocusable().focus(), 100)' : '' }}
        } else {
            document.body.classList.remove('overflow-y-hidden');
        }
    })"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"
    x-on:keydown.shift.tab.prevent="prevFocusable().focus()"
    x-show="show"
    class="fixed inset-0 overflow-y-auto px-4 py-6 sm:px-0 z-50"
    style="display: {{ $show ? 'block' : 'none' }};"
>
    <div
        x-show="show"
        class="fixed inset-0 transform transition-all"
        x-on:click="show = false"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
    </div>

    <div
        x-show="show"
        class="mb-6 bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:w-full {{ $maxWidth }} sm:mx-auto"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
    >
        {{ $slot }}
    </div>
</div>
--}}

{{--
    COMPLETELY REPLACED ALPINE.JS MODAL WITH BOOTSTRAP MODAL
    Reason: Our project uses Bootstrap, which has its own robust modal system.
    Alpine.js modal conflicts with Bootstrap and adds unnecessary complexity.
    
    Removed: All Alpine.js directives (x-data, x-show, x-transition, x-on)
    Added: Bootstrap modal structure with data attributes
--}}

@props([
    'name',          // Modal identifier name
    'show' => false, // Whether modal should be shown initially
    'maxWidth' => 'lg', // Bootstrap size classes: sm, md, lg, xl
    'static' => false, // Whether modal is static (doesn't close on backdrop click)
])

{{--
    CHANGED: Size mapping from Tailwind to Bootstrap classes
    Bootstrap modal size classes:
    'sm'  → 'modal-sm'   (Small)
    'md'  → ''           (Medium - default)
    'lg'  → 'modal-lg'   (Large)
    'xl'  → 'modal-xl'   (Extra Large)
    '2xl' → Custom class for extra extra large
--}}
@php
$sizeClass = match ($maxWidth) {
    'sm' => 'modal-sm',
    'lg' => 'modal-lg',
    'xl' => 'modal-xl',
    '2xl' => 'modal-xxl', // Custom class, need to define CSS
    default => '', // 'md' size is default
};
@endphp

{{--
    CHANGED: Entire modal structure
    Removed: Alpine.js x-data, x-show, x-transition, x-on directives
    Added: Bootstrap modal HTML structure with proper data attributes
--}}
<div class="modal fade" 
     id="{{ $name }}-modal" 
     tabindex="-1" 
     aria-labelledby="{{ $name }}-modal-label" 
     aria-hidden="true"
     data-bs-backdrop="{{ $static ? 'static' : 'true' }}"
     data-bs-keyboard="{{ $static ? 'false' : 'true' }}"
     {{ $attributes }}>
    
    {{-- Modal Dialog - CHANGED: From Alpine.js div to Bootstrap modal-dialog --}}
    <div class="modal-dialog {{ $sizeClass }} modal-dialog-centered">
        
        {{-- Modal Content - CHANGED: From Alpine.js div to Bootstrap modal-content --}}
        <div class="modal-content shadow-lg">
            
            {{-- 
                SLOT STRUCTURE:
                Your modal content should be structured like this:
                
                <x-modal name="exampleModal">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h5 class="modal-title">Title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    
                    <!-- Modal Body -->
                    <div class="modal-body">
                        Your content here
                    </div>
                    
                    <!-- Modal Footer (Optional) -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save</button>
                    </div>
                </x-modal>
            --}}
            {{ $slot }}
        </div>
    </div>
</div>

{{-- 
    OPTIONAL: Custom CSS for 2xl modal size if needed
    Add to your custom.css if using '2xl' size:
    .modal-xxl {
        max-width: 90%;
    }
--}}

{{--
    HOW TO USE THIS MODAL:
    
    1. In your view, include the modal component:
    
    <x-modal name="exampleModal">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModal-label">Modal Title</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            Modal content here
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Save changes</button>
        </div>
    </x-modal>
    
    2. To open the modal, use a button with data attributes:
    
    <button type="button" 
            class="btn btn-primary" 
            data-bs-toggle="modal" 
            data-bs-target="#exampleModal-modal">
        Open Modal
    </button>
    
    3. To open via JavaScript:
    <script>
        var myModal = new bootstrap.Modal(document.getElementById('exampleModal-modal'));
        myModal.show();
    </script>
--}}
