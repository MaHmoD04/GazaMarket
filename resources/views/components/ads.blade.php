@props(['placement'])
@php $ads = \App\Models\Ad::shownIn($placement)->limit(6)->get(); @endphp
@if ($ads->isNotEmpty())
    <section aria-label="إعلانات" {{ $attributes->merge(['class' => 'mb-8 flex snap-x gap-4 overflow-x-auto overflow-y-hidden pb-1']) }}>
        @foreach ($ads as $ad)
            @php $tag = $ad->href() ? 'a' : 'div'; @endphp
            <{{ $tag }} @if($ad->href()) href="{{ $ad->href() }}" @if(str_starts_with($ad->href(), 'http')) target="_blank" rel="noopener noreferrer sponsored" @endif @endif
                class="card relative w-[88%] shrink-0 snap-start overflow-hidden {{ $ads->count() === 1 ? 'sm:w-full' : 'sm:w-[calc(50%-8px)]' }}">
                <img src="{{ asset('storage/'.$ad->image_path) }}" alt="" class="w-full object-cover {{ $ads->count() === 1 ? 'aspect-[5/2] sm:aspect-[5/1]' : 'aspect-[5/2]' }}">
                <span class="badge absolute right-3 top-3 border border-line bg-white">إعلان</span>
                <p class="border-t border-line px-4 py-2.5 font-bold">{{ $ad->title }}</p>
            </{{ $tag }}>
        @endforeach
    </section>
@endif
