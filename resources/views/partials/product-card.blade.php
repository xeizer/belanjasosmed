<a
    href="{{ route('products.show', $product->code) }}"
    class="group block overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm active:scale-[0.99]"
>
    <img
        src="{{ $product->displayImageUrl() }}"
        alt="{{ $product->name }}"
        referrerpolicy="no-referrer"
        loading="lazy"
        class="aspect-square w-full bg-gray-100 object-cover"
    >
    <div class="p-2.5">
        <p class="text-xs font-medium text-gray-500">#{{ $product->code }}</p>
        <p class="mt-0.5 line-clamp-2 text-sm font-semibold leading-snug group-hover:text-shopee">{{ $product->name }}</p>
    </div>
</a>
