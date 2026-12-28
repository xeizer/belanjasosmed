<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_three_newest_active_products_newest_first(): void
    {
        $products = Product::factory()->count(5)->sequence(fn ($sequence) => ['code' => 100 + $sequence->index])->create();
        Product::factory()->inactive()->create(['code' => 999, 'name' => 'Produk Tersembunyi']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Produk terbaru')
            ->assertViewHas('latestProducts', fn (Collection $latest) => $latest->pluck('code')->all() === [104, 103, 102])
            ->assertDontSee('Produk Tersembunyi')
            ->assertSee('href="'.route('products.show', 104).'"', false);

        $this->assertCount(5, $products);
    }

    public function test_random_products_exclude_the_newest_ones_and_are_limited_to_six(): void
    {
        Product::factory()->count(12)->sequence(fn ($sequence) => ['code' => 200 + $sequence->index])->create();
        Product::factory()->inactive()->count(3)->sequence(fn ($sequence) => ['code' => 900 + $sequence->index])->create();

        $response = $this->get('/')->assertOk()->assertSee('Produk lainnya');

        $latestCodes = $response->viewData('latestProducts')->pluck('code');
        $randomCodes = $response->viewData('randomProducts')->pluck('code');

        $this->assertCount(6, $randomCodes);
        $this->assertCount(6, $randomCodes->unique());
        $this->assertEmpty($randomCodes->intersect($latestCodes));
        $this->assertTrue($randomCodes->every(fn (int $code) => $code >= 200 && $code < 212), 'Inactive products must not appear.');
    }

    public function test_random_section_is_hidden_when_only_three_products_exist(): void
    {
        Product::factory()->count(3)->sequence(fn ($sequence) => ['code' => 300 + $sequence->index])->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('Produk terbaru')
            ->assertDontSee('Produk lainnya')
            ->assertViewHas('randomProducts', fn (Collection $random) => $random->isEmpty());
    }

    public function test_home_without_products_shows_only_the_search_form(): void
    {
        Product::factory()->inactive()->create();

        $this->get('/')
            ->assertOk()
            ->assertSee('name="kode"', false)
            ->assertDontSee('Produk terbaru')
            ->assertDontSee('Produk lainnya');
    }

    public function test_product_card_uses_default_image_when_product_has_none(): void
    {
        Product::factory()->create(['code' => 400, 'name' => 'Tanpa Gambar', 'image_url' => null]);

        $this->get('/')
            ->assertOk()
            ->assertSee(Product::PLACEHOLDER_IMAGE_BASE_URL, false)
            ->assertSee('#400');
    }
}
