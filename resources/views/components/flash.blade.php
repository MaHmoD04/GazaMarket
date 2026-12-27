@foreach (['success' => 'border-brand-line bg-brand-soft text-brand', 'error' => 'border-red-200 bg-red-50 text-red-800'] as $key => $style)
    @if (session($key))
        <div role="status" class="mb-5 rounded-xl border px-4 py-3 font-bold {{ $style }}">{{ session($key) }}</div>
    @endif
@endforeach
