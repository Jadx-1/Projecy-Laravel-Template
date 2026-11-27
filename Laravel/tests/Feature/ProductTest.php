<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProductTest extends TestCase
{

    public function test_user_can_open_product_page_with_modal(): void
    {
        $response = $this->get('/products');

        $response->assertStatus(200);
        $response->assertSee('createProductModal');
    }

    public function test_user_can_store_product(): void
    {
        $file = UploadedFile::fake()->image('laptop.jpg');

        $response = $this->post('/products', [
            'name' => 'Laptop Acer',
            'description' => 'Laptop gaming',
            'price' => 15000000,
            'stock' => 10,
            'image' => $file,
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'name' => 'Laptop Acer',
            'price' => 15000000,
            'stock' => 10,
        ]);
    }

    public function test_user_can_update_product(): void
    {
        $product = Product::create([
            'name' => 'Laptop Lama',
            'description' => 'Deskripsi lama',
            'price' => 8000000,
            'stock' => 3,
            'image' => 'lama.jpg',
        ]);

        $response = $this->put('/products/' . $product->id, [
            'name' => 'Laptop Baru',
            'description' => 'Deskripsi baru',
            'price' => 9000000,
            'stock' => 5,
            'image' => 'baru.jpg',
        ]);

        $response->assertRedirect('/products');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Laptop Baru',
            'price' => 9000000,
            'stock' => 5,
        ]);
    }

    public function test_user_can_delete_product(): void
    {
        $product = Product::create([
            'name' => 'Laptop Delete',
            'description' => 'Akan dihapus',
            'price' => 5000000,
            'stock' => 2,
            'image' => 'delete.jpg',
        ]);

        $response = $this->delete('/products/' . $product->id);

        $response->assertRedirect('/products');
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }
}
