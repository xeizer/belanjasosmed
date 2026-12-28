<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Number of other products suggested below the buy buttons.
     */
    public const int OTHER_PRODUCTS_COUNT = 6;

    /**
     * Display the public product page with its affiliate links grouped by platform.
     *
     * Inactive products are hidden (404) from visitors but can be previewed by users
     * who may manage the product.
     */
    public function show(Request $request, Product $product): View
    {
        $canManageProduct = (bool) $request->user()?->can('update', $product);

        abort_unless($product->is_active || $canManageProduct, 404);

        $product->load('affiliateLinks');

        $otherProducts = Product::active()
            ->whereKeyNot($product->getKey())
            ->inRandomOrder()
            ->limit(self::OTHER_PRODUCTS_COUNT)
            ->get(['id', 'code', 'name', 'image_url', 'image_path']);

        return view('products.show', [
            'product' => $product,
            'canManageProduct' => $canManageProduct,
            'isInactivePreview' => ! $product->is_active,
            'otherProducts' => $otherProducts,
            'linksByPlatform' => $product->affiliateLinks->groupBy(
                fn ($affiliateLink) => $affiliateLink->platform->value
            ),
        ]);
    }
}
