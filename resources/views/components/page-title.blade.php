@props(['title', 'text' => null])
<div class="mb-6 flex flex-wrap items-end justify-between gap-4">
    <div>
        <h1>{{ $title }}</h1>
        @if ($text)<p class="mt-1 text-muted">{{ $text }}</p>@endif
    </div>
    {{ $slot }}
</div>
