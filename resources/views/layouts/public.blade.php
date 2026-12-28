<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#ee4d2d">

        <title>@yield('title', config('app.name'))</title>

        @include('partials.favicon')

        @yield('meta')

        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.5"></script>
        <style type="text/tailwindcss">
            @theme {
                --font-sans: ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
                --color-shopee: #ee4d2d;
                --color-shopee-dark: #d73211;
                --color-tiktok: #161823;
            }
        </style>
    </head>
    <body class="min-h-screen bg-gray-100 font-sans text-gray-900 antialiased">
        <div class="mx-auto flex min-h-screen w-full max-w-md flex-col bg-white shadow-sm">
            <header class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight">
                    Belanja<span class="text-shopee">Sosmed</span>
                </a>

                {{-- Falls back to the home page search when <dialog> is not supported. --}}
                <a
                    href="{{ route('home') }}"
                    data-search-open
                    aria-label="Cari produk"
                    aria-haspopup="dialog"
                    class="-mr-2 rounded-full p-2 text-gray-700 hover:bg-gray-100 active:bg-gray-200"
                >
                    <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                    </svg>
                </a>
            </header>

            <main class="flex-1 px-4 py-5">
                @yield('content')
            </main>

            <footer class="border-t border-gray-100 px-4 py-4 text-center text-xs text-gray-500">
                Halaman ini berisi link affiliate. Kami dapat menerima komisi dari setiap pembelian
                tanpa biaya tambahan untuk Anda.
            </footer>
        </div>

        <dialog
            id="search-dialog"
            aria-labelledby="search-dialog-title"
            class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-white p-5 text-gray-900 shadow-xl backdrop:bg-black/50"
        >
            <div class="flex items-center justify-between">
                <h2 id="search-dialog-title" class="text-lg font-bold">Cari produk</h2>
                <form method="dialog">
                    <button type="submit" aria-label="Tutup" class="-mr-2 rounded-full p-2 text-gray-500 hover:bg-gray-100">
                        <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" />
                        </svg>
                    </button>
                </form>
            </div>
            <p class="mt-1 text-sm text-gray-600">Masukkan kode produk dari video atau postingan.</p>

            @include('partials.search-form', ['inputId' => 'kode-modal', 'formClass' => 'mt-4 space-y-3', 'showErrors' => false])
        </dialog>

        <script>
            (() => {
                const dialog = document.getElementById('search-dialog');

                if (! dialog || typeof dialog.showModal !== 'function') {
                    return;
                }

                document.querySelectorAll('[data-search-open]').forEach((trigger) => {
                    trigger.addEventListener('click', (event) => {
                        event.preventDefault();
                        dialog.showModal();
                        dialog.querySelector('input[name="kode"]')?.focus();
                    });
                });

                dialog.addEventListener('click', (event) => {
                    if (event.target === dialog) {
                        dialog.close();
                    }
                });
            })();
        </script>
    </body>
</html>
