@extends('layouts.public')

@section('title', 'Cari Produk - '.config('app.name'))

@section('content')
    <div class="pt-6 text-center">
        <h1 class="text-2xl font-bold">Cari produk dari konten kami</h1>
        <p class="mt-2 text-sm text-gray-600">
            Masukkan kode produk yang disebutkan di video atau postingan.
        </p>
    </div>

    @include('partials.search-form')

    @if ($latestProducts->isNotEmpty())
        <section class="mt-8" aria-labelledby="latest-products">
            <h2 id="latest-products" class="mb-3 text-base font-bold">Produk terbaru</h2>
            <div class="grid grid-cols-3 gap-2">
                @foreach ($latestProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif

    @if ($randomProducts->isNotEmpty())
        <section class="mt-8" aria-labelledby="random-products">
            <h2 id="random-products" class="mb-3 text-base font-bold">Produk lainnya</h2>
            <div class="grid grid-cols-2 gap-3">
                @foreach ($randomProducts as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif
@endsection
