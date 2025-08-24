<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name'        => 'Oversize shirt',
                'slug'        => 'oversize-shirt',
                'category'    => 'Men',
                'size'        => 'M',
                'color'       => 'Black',
                'price'       => 19.99,
                'description' => 'Stylish oversize shirt for a casual look.',
                'image'       => 'images/products/oversize-shirt.jpg',
            ],
            [
                'name'        => 'Leather Jacket',
                'slug'        => 'leather-jacket',
                'category'    => 'Women',
                'size'        => 'L',
                'color'       => 'Blue',
                'price'       => 59.99,
                'description' => 'Stylish leather jacket, perfect for casual look.',
                'image'       => 'images/products/leather-jacket.jpg',
            ],
            [
                'name'        => 'Slim Fit Jeans',
                'slug'        => 'slim-fit-jeans',
                'category'    => 'Men',
                'size'        => '32',
                'color'       => 'Dark Blue',
                'price'       => 49.99,
                'description' => 'Stylish slim fit jeans, perfect for casual look.',
                'image'       => 'images/products/slim-fit-jeans.jpg',
            ],
            [
                'name'        => 'Basketball Cap',
                'slug'        => 'basketball-cap',
                'category'    => 'Unisex',
                'size'        => 'S',
                'color'       => 'Red',
                'price'       => 39.99,
                'description' => 'Stylish basketball cap, perfect for casual look.',
                'image'       => 'images/products/basketball-cap.jpg',
            ],
            [
                'name'        => 'Running Shoes',
                'slug'        => 'running-shoes',
                'category'    => 'Unisex',
                'size'        => '42',
                'color'       => 'White',
                'price'       => 79.99,
                'description' => 'Comfortable running shoes with great cushioning.',
                'image'       => 'images/products/running-shoes.jpg',
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['slug' => $data['slug']], // find by unique key
                $data                        
            );
        }
    }
}
