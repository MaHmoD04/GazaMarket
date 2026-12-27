@props(['product', 'alt' => ''])
@if ($product?->primaryImage)
    <img src="{{ $product->primaryImage->url }}" alt="{{ $alt }}" loading="lazy" {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}>
@else
    <span {{ $attributes->merge(['class' => 'flex h-full w-full items-center justify-center bg-brand-soft text-brand']) }}><x-icon name="image" class="h-8 w-8" /></span>
@endif
