<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),  // Nama produk (satu kata)
            'price' => number_format($this->faker->randomFloat(2, 100, 5000), 2, '.', ''),  // Harga dengan 2 angka desimal
            'imageUrl' => $this->faker->imageUrl(640, 480, 'technics', true),  // URL gambar acak
            'rating' => number_format($this->faker->randomFloat(1, 1, 5), 1, '.', ''),  // Rating antara 1 dan 5 dengan 1 angka desimal
            'isPowered' => $this->faker->boolean(90),  // 90% kemungkinan produk bertenaga
            'category' => $this->faker->randomElement(['Electronics', 'Fashion', 'Furniture', 'Toys', 'Books']),  // Pilih kategori yang lebih realistis
        ];
    }
}
