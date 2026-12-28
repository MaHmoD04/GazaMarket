<x-app-layout title="الإشعارات">
    <div class="wrap max-w-3xl py-6 sm:py-8">
        <x-page-title title="الإشعارات" />
        <button type="button" data-mute class="btn mb-4"></button>
        @if ($items->isEmpty())
            <div class="empty">لا توجد إشعارات بعد.</div>
        @else
            <ul class="card rows">
                @foreach ($items as $item)
                    <li class="p-4 {{ $item->read_at ? '' : 'bg-brand-soft' }}">
                        <p class="break-words font-bold">{{ $item->data['message'] }}</p>
                        <p class="text-sm text-muted">{{ $item->created_at->diffForHumans() }}</p>
                        @if ($item->data['url'])<a href="{{ $item->data['url'] }}" class="text-link text-sm">عرض المنتج</a>@endif
                    </li>
                @endforeach
            </ul>
        @endif
        {{ $items->links() }}
    </div>
</x-app-layout>
