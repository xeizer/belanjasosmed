<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Number of newest products shown on the home page.
     */
    public const int LATEST_COUNT = 3;

    /**
     * Number of random products shown below the newest ones.
     */
    public const int RANDOM_COUNT = 6;

    /**
     * Columns needed to render a product card.
     */
    private const array CARD_COLUMNS = ['id', 'code', 'name', 'image_url', 'image_path'];

    /**
     * Show the search form with the newest and a random selection of active products.
     */
    public function __invoke(): View
    {
        $latestProducts = Product::active()
            ->latest('id')
            ->limit(self::LATEST_COUNT)
            ->get(self::CARD_COLUMNS);

        $randomProducts = Product::active()
            ->whereNotIn('id', $latestProducts->modelKeys())
            ->inRandomOrder()
            ->limit(self::RANDOM_COUNT)
            ->get(self::CARD_COLUMNS);

        return view('home', [
            'latestProducts' => $latestProducts,
            'randomProducts' => $randomProducts,
        ]);
    }
}
