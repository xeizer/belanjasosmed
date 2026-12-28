{{-- Options: $inputId (unique per page), $formClass, $showErrors. --}}
@php
    $inputId ??= 'kode';
    $formClass ??= 'mt-6 space-y-3';
    $showErrors ??= true;
    $hasError = $showErrors && $errors->search->has('kode');
@endphp
<form action="{{ route('products.search') }}" method="GET" class="{{ $formClass }}">
    <label for="{{ $inputId }}" class="sr-only">Kode produk</label>
    <input
        id="{{ $inputId }}"
        name="kode"
        type="text"
        inputmode="numeric"
        pattern="[0-9]*"
        autocomplete="off"
        value="{{ old('kode') }}"
        placeholder="Contoh: 101"
        required
        @class([
            'w-full rounded-xl border px-4 py-3 text-center text-lg tracking-widest focus:outline-none focus:ring-2',
            'border-red-400 focus:ring-red-300' => $hasError,
            'border-gray-300 focus:ring-shopee/40' => ! $hasError,
        ])
    >

    @if ($hasError)
        <p class="text-center text-sm text-red-600">{{ $errors->search->first('kode') }}</p>
    @endif

    <button
        type="submit"
        class="w-full rounded-xl bg-shopee px-4 py-3 text-base font-semibold text-white hover:bg-shopee-dark active:scale-[0.99]"
    >
        Lihat Produk
    </button>
</form>
