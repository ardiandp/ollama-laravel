<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_products(): void
    {
        $user = User::factory()->create();
        Product::create([
            'name' => 'Keyboard Baru',
            'slug' => 'keyboard-baru',
            'price' => 100000,
            'stock' => 5,
            'category' => 'Keyboard',
        ]);

        $this->actingAs($user)
            ->get('/admin/products')
            ->assertOk()
            ->assertSee('Keyboard Baru');
    }

    public function test_admin_can_create_product(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/products', [
                'name' => 'Keyboard Baru',
                'price' => 100000,
                'stock' => 5,
                'category' => 'Keyboard',
                'description' => 'Deskripsi keyboard baru.',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Keyboard Baru',
            'slug' => 'keyboard-baru',
            'price' => 100000,
            'stock' => 5,
            'is_active' => true,
        ]);
    }

    public function test_duplicate_names_get_unique_slugs(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/products', [
            'name' => 'Keyboard Baru', 'price' => 100, 'stock' => 1,
        ]);
        $this->actingAs($user)->post('/admin/products', [
            'name' => 'Keyboard Baru', 'price' => 200, 'stock' => 2,
        ]);

        $this->assertDatabaseCount('products', 2);
        $this->assertDatabaseHas('products', ['slug' => 'keyboard-baru']);
        $this->assertDatabaseHas('products', ['slug' => 'keyboard-baru-2']);
    }

    public function test_product_store_validates_name(): void
    {
        $user = User::factory()->create();

        $this->from('/admin/products/create')->actingAs($user)
            ->post('/admin/products', [
                'name' => '',
                'price' => 100,
                'stock' => 1,
            ])
            ->assertRedirect('/admin/products/create')
            ->assertSessionHasErrors('name');
    }

    public function test_admin_can_edit_product(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Keyboard Baru',
            'slug' => 'keyboard-baru',
            'price' => 100000,
            'stock' => 5,
        ]);

        $this->actingAs($user)
            ->get("/admin/products/{$product->id}/edit")
            ->assertOk()
            ->assertSee('Edit Produk');
    }

    public function test_admin_can_update_product_and_rebuilds_slug(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Keyboard Baru',
            'slug' => 'keyboard-baru',
            'price' => 100000,
            'stock' => 5,
        ]);

        $this->actingAs($user)
            ->put("/admin/products/{$product->id}", [
                'name' => 'Keyboard Pro',
                'price' => 150000,
                'stock' => 8,
                'category' => 'Keyboard',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Keyboard Pro',
            'slug' => 'keyboard-pro',
            'price' => 150000,
            'stock' => 8,
        ]);
    }

    public function test_admin_can_delete_product(): void
    {
        $user = User::factory()->create();
        $product = Product::create([
            'name' => 'Keyboard Baru',
            'slug' => 'keyboard-baru',
            'price' => 100000,
            'stock' => 5,
        ]);

        $this->actingAs($user)
            ->delete("/admin/products/{$product->id}")
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
