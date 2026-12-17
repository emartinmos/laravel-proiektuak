<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductReviewCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_crud_and_reviews_flow(): void
    {
        $category = Category::create(['name' => 'Electrónica']);

        $this->get(route('home'))->assertOk()->assertSee('Lista de Productos');
        $this->get(route('products.create'))->assertOk();

        $this->post(route('products.store'), [
            'name' => 'Auriculares Pro',
            'category_id' => $category->id,
            'description' => 'Sonido de alta fidelidad',
            'price' => '129.99',
            'stock' => 15,
        ])->assertRedirect(route('products.index'));

        $product = Product::firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Auriculares Pro')
            ->assertSee('Electrónica');

        $this->post(route('reviews.store', $product), [
            'reviewer_name' => 'Ane',
            'rating' => 5,
            'comment' => 'Oso onak!',
        ])->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'reviewer_name' => 'Ane',
            'rating' => 5,
        ]);

        $this->get(route('products.edit', $product))->assertOk();

        $this->put(route('products.update', $product), [
            'name' => 'Auriculares Max',
            'category_id' => $category->id,
            'description' => 'Actualizado',
            'price' => '149.99',
            'stock' => 10,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Auriculares Max',
        ]);

        $this->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
