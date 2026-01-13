@props(['messages'])

{{--
@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
--}}

{{-- Change Style classes from Tailwind to bootstrap --}}
@if ($messages)
    <div {{ $attributes->merge(['class' => 'invalid-feedback d-block']) }}>
        @foreach ((array) $messages as $message)
            {{ $message }}
            {{-- Add line break between multiple errors except the last one --}}
            @if (!$loop->last)<br>@endif
        @endforeach
    </div>
@endif