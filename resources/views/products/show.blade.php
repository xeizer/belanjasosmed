@extends('layouts.public')

@section('title', $product->name.' - '.config('app.name'))

@section('meta')
    <meta name="description" content="{{ \Illuminate\Support\Str::limit($product->description ?? $product->name, 155) }}">
    <meta property="og:type" content="product">
    <meta property="og:title" content="{{ $product->name }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($product->description ?? $product->name, 155) }}">
    <meta property="og:url" content="{{ route('products.show', $product->code) }}">
    <meta property="og:image" content="{{ $product->displayImageUrl() }}">
    @if ($isInactivePreview)
        <meta name="robots" content="noindex, nofollow">
    @endif
@endsection

@section('content')
    @if ($canManageProduct)
        <div @class([
            'mb-4 rounded-xl px-3 py-2 text-sm',
            'bg-yellow-50 text-yellow-800 ring-1 ring-yellow-200' => $isInactivePreview,
            'bg-gray-900 text-white' => ! $isInactivePreview,
        ])>
            <div class="flex items-center justify-between gap-3">
                <span class="font-medium">{{ $isInactivePreview ? 'Pratinjau · Produk nonaktif' : 'Mode admin' }}</span>
                <a
                    href="{{ route('admin.products.edit', $product) }}"
                    @class([
                        'shrink-0 rounded-lg px-3 py-1.5 font-semibold',
                        'bg-yellow-600 text-white hover:bg-yellow-700' => $isInactivePreview,
                        'bg-white text-gray-900 hover:bg-gray-100' => ! $isInactivePreview,
                    ])
                >Edit produk</a>
            </div>
            @if ($isInactivePreview)
                <p class="mt-1 text-xs">
                    Hanya terlihat oleh admin. Pengunjung melihat halaman 404.
                    Tombol beli di bawah langsung ke link affiliate tanpa menghitung klik.
                </p>
            @endif
        </div>
    @endif

    <article>
        <header class="flex gap-3">
            <a
                href="{{ $product->displayImageUrl() }}"
                target="_blank"
                rel="noopener"
                class="shrink-0"
                aria-label="Lihat gambar {{ $product->name }} ukuran penuh"
            >
                <img
                    src="{{ $product->displayImageUrl() }}"
                    alt="{{ $product->name }}"
                    referrerpolicy="no-referrer"
                    class="size-28 rounded-2xl bg-gray-100 object-cover"
                >
            </a>

            <div class="min-w-0 flex-1">
                <p class="text-xs font-medium uppercase tracking-wider text-gray-500">Kode #{{ $product->code }}</p>
                <h1 class="mt-1 line-clamp-3 text-lg font-bold leading-snug">{{ $product->name }}</h1>
            </div>
        </header>

        @if ($product->description)
            @php($isLongDescription = mb_strlen($product->description) > 140 || substr_count($product->description, "\n") >= 3)
            <div class="mt-3">
                <p
                    id="product-description"
                    @class(['whitespace-pre-line text-sm leading-relaxed text-gray-700', 'line-clamp-3' => $isLongDescription])
                >{{ $product->description }}</p>
                @if ($isLongDescription)
                    <button
                        type="button"
                        aria-controls="product-description"
                        aria-expanded="false"
                        onclick="const text = document.getElementById('product-description'); const expanded = text.classList.toggle('line-clamp-3') === false; this.setAttribute('aria-expanded', expanded); this.textContent = expanded ? 'tutup' : 'selengkapnya';"
                        class="mt-1 text-sm font-medium text-shopee"
                    >selengkapnya</button>
                @endif
            </div>
        @endif

        @if ($linksByPlatform->isEmpty())
            <p class="mt-5 rounded-xl bg-gray-50 px-4 py-3 text-center text-sm text-gray-600">
                Link pembelian untuk produk ini belum tersedia.
            </p>
        @else
            <div @class(['mt-5 grid gap-3', 'grid-cols-2' => $linksByPlatform->count() > 1])>
                @foreach (\App\Enums\Platform::cases() as $platform)
                    @continue(! $linksByPlatform->has($platform->value))

                    @php($platformLinks = $linksByPlatform->get($platform->value))

                    <section class="min-w-0">
                        <h2 class="mb-2 text-sm font-semibold text-gray-700">{{ $platform->label() }}</h2>

                        <div class="space-y-2">
                            @foreach ($platformLinks as $affiliateLink)
                                @php($buttonText = $affiliateLink->label ?: ($platformLinks->count() > 1 ? 'Beli '.$loop->iteration : 'Beli'))
                                <a
                                    href="{{ $isInactivePreview ? $affiliateLink->url : route('affiliate-links.redirect', ['product' => $product->code, 'affiliateLink' => $affiliateLink->id]) }}"
                                    rel="sponsored nofollow noopener"
                                    aria-label="Beli di {{ $platform->label() }} · {{ $buttonText }}"
                                    title="Beli di {{ $platform->label() }} · {{ $buttonText }}"
                                    class="{{ $platform->buttonClasses() }} flex min-h-11 w-full items-center justify-center rounded-xl px-3 py-2.5 text-sm font-semibold active:scale-[0.99]"
                                ><span class="truncate">{{ $buttonText }}</span></a>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        @endif

        @php($productUrl = route('products.show', $product->code))
        <section class="mt-6" aria-labelledby="share-heading">
            <h2 id="share-heading" class="mb-2 text-sm font-semibold text-gray-700">Bagikan produk ini</h2>
            <div class="grid grid-cols-2 gap-2">
                <a
                    href="https://wa.me/?text={{ rawurlencode($product->name."\n".$productUrl) }}"
                    target="_blank"
                    rel="noopener"
                    class="flex min-h-11 items-center justify-center gap-1.5 rounded-xl border border-green-600 px-3 py-2.5 text-sm font-semibold text-green-700 hover:bg-green-50"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1-.7-.3-1.4-.7-2-1.3-.6-.5-1-1.1-1.4-1.8-.1-.2 0-.4.1-.5l.4-.5.2-.4v-.4l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.6.3-.6.6-.9 1.4-.9 2.2 0 1 .6 2 .7 2.1.1.1 1.3 2 3.2 2.8 1.2.5 1.7.6 2.3.5.4-.1 1.3-.5 1.5-1 .2-.5.2-.9.1-1l-.4-.2Z"/></svg>
                    Bagikan ke WhatsApp
                </a>
                <button
                    type="button"
                    data-copy-url="{{ $productUrl }}"
                    onclick="copyProductLink(this)"
                    class="flex min-h-11 items-center justify-center rounded-xl border border-gray-300 px-3 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                >Salin link</button>
            </div>
        </section>
    </article>

    @if ($otherProducts->isNotEmpty())
        <section class="mt-10" aria-labelledby="other-products">
            <div class="mb-4 flex items-center gap-3">
                <span class="h-px flex-1 bg-shopee/40" aria-hidden="true"></span>
                <h2 id="other-products" class="rounded-full bg-shopee px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-white shadow-sm">Produk lainnya</h2>
                <span class="h-px flex-1 bg-shopee/40" aria-hidden="true"></span>
            </div>
            <div class="grid grid-cols-2 gap-3">
                @foreach ($otherProducts as $otherProduct)
                    @include('partials.product-card', ['product' => $otherProduct])
                @endforeach
            </div>
        </section>
    @endif

    <section class="mt-8" aria-labelledby="search-heading">
        <h2 id="search-heading" class="text-base font-bold">Cari kode produk lain</h2>
        @include('partials.search-form')
    </section>

    {{-- Salin link produk; execCommand dipakai bila Clipboard API tidak tersedia. --}}
    <script>
        async function copyProductLink(button) {
            const url = button.dataset.copyUrl;
            let isCopied = false;

            try {
                await navigator.clipboard.writeText(url);
                isCopied = true;
            } catch {
                const textarea = document.createElement('textarea');
                textarea.value = url;
                textarea.setAttribute('readonly', '');
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();

                try {
                    isCopied = document.execCommand('copy');
                } catch {
                    isCopied = false;
                }

                textarea.remove();
            }

            const originalText = 'Salin link';
            button.textContent = isCopied ? 'Tersalin \u2713' : 'Gagal menyalin';
            clearTimeout(button.resetTimer);
            button.resetTimer = setTimeout(() => button.textContent = originalText, 2000);
        }
    </script>
@endsection
