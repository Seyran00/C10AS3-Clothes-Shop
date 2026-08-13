<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $brands = ['Nike', 'Adidas', 'Puma', 'Gucci', 'Zara'];
        $categories = Category::all();

        if ($categories->isEmpty()) {
            return;
        }

        $futbolkaId = Category::where('name', 'Futbolkalar')->first()->id ?? $categories->first()->id;
        $ayakgapId  = Category::where('name', 'Aýakgaplar')->first()->id ?? $categories->first()->id;
        $kurtkaId   = Category::where('name', 'Kurtkalar')->first()->id ?? $categories->first()->id;
        $balakId    = Category::where('name', 'Balaklar')->first()->id ?? $categories->first()->id;
        $realProducts = [
            [
                'name' => 'Adidas Sport Training Shorts',
                'brand' => 'Adidas',
                'price' => 320,
                'category_id' => $balakId,
                'image' => 'images/1.jfif',
                'description' => 'Futbol we türgenleşikler üçin ýeňil Adidas şortik.',
            ],
            [
                'name' => 'Adidas Ultraboost Light Running Shoes',
                'brand' => 'Adidas',
                'price' => 2200,
                'category_id' => $ayakgapId,
                'image' => 'images/2.jfif',
                'description' => 'Ylgaw we sport üçin ýörite döredilen ýeňil Adidas aýakgap.',
            ],
            [
                'name' => 'Gucci Heritage Leather Jacket',
                'brand' => 'Gucci',
                'price' => 4900,
                'category_id' => $kurtkaId,
                'image' => 'images/3.jfif',
                'description' => 'Hakyky deriden taýýarlanan, tapawutly Gucci derili kurtka.',
            ],
            [
                'name' => 'Gucci Luxury Classic Polo',
                'brand' => 'Gucci',
                'price' => 3800,
                'category_id' => $futbolkaId,
                'image' => 'images/4.jfif',
                'description' => 'Arassa ýüňden dokalan, premium Gucci polo kofta.',
            ],
            [
                'name' => 'Nike Air Max 270 Sneakers',
                'brand' => 'Nike',
                'price' => 1850,
                'category_id' => $ayakgapId,
                'image' => 'images/5.jfif',
                'description' => 'Gyzyl we ak reňkli dizaýnly, rahat Nike krossowka.',
            ],
            [
                'name' => 'Nike Sportswear Club T-Shirt',
                'brand' => 'Nike',
                'price' => 450,
                'category_id' => $futbolkaId,
                'image' => 'images/6.jfif',
                'description' => '100% pagta, amala ýeňil we rahat ak Nike futbolka.',
            ],
            [
                'name' => 'Puma Classic White Sneakers',
                'brand' => 'Puma',
                'price' => 950,
                'category_id' => $ayakgapId,
                'image' => 'images/7.jfif',
                'description' => 'Her günki geýmäge niýetlenen ak Puma köwüş.',
            ],
            [
                'name' => 'Puma Essentials Black Hoodie',
                'brand' => 'Puma',
                'price' => 850,
                'category_id' => $kurtkaId,
                'image' => 'images/8.jfif',
                'description' => 'Gara reňkli, ýyly saklaýan Puma sport kofta.',
            ],
            [
                'name' => 'Zara Winter Puffer Jacket',
                'brand' => 'Zara',
                'price' => 1400,
                'category_id' => $kurtkaId,
                'image' => 'images/9.jfif',
                'description' => 'Gyş üçin niýetlenen ýyly we suv geçirmeýän Zara kurtka.',
            ],
            [
                'name' => 'Zara Slim Fit Denim Jeans',
                'brand' => 'Zara',
                'price' => 620,
                'category_id' => $balakId,
                'image' => 'images/10.jfif',
                'description' => 'Gök reňkli, häzirki zaman stilindäki Zara jinsi balak.',
            ],
        ];
        foreach ($realProducts as $productData) {
            Product::create($productData);
        }
        $categoryImages = [
            $futbolkaId => ['images/4.jfif', 'images/6.jfif'],
            $ayakgapId  => ['images/2.jfif', 'images/5.jfif', 'images/7.jfif'],
            $kurtkaId   => ['images/3.jfif', 'images/8.jfif', 'images/9.jfif'],
            $balakId    => ['images/1.jfif', 'images/10.jfif'],
        ];

        $types = [
            'Futbolkalar' => ['Sport Futbolka', 'Casual T-Shirt', 'Oversize T-Shirt', 'Polo Futbolka'],
            'Aýakgaplar' => ['Air Sneakers', 'Running Shoes', 'Classic Boots', 'Sport Shoes'],
            'Kurtkalar' => ['Winter Jacket', 'Windbreaker', 'Leather Jacket', 'Hoodie'],
            'Balaklar' => ['Jeans Pants', 'Sport Sweatpants', 'Shorts', 'Cargo Pants'],
        ];
        for ($i = 11; $i <= 500; $i++) {
            $category = $categories->random();
            $brand = $brands[array_rand($brands)];
            
            $categoryName = $category->name;
            $typeList = $types[$categoryName] ?? ['Eşik'];
            $typeName = $typeList[array_rand($typeList)];

            $availableImages = $categoryImages[$category->id] ?? ['images/6.jfif'];
            $selectedImage = $availableImages[array_rand($availableImages)];

            Product::create([
                'name' => $brand . ' ' . $typeName,
                'brand' => $brand,
                'price' => rand(150, 4500),
                'category_id' => $category->id,
                'image' => $selectedImage,
                'description' => 'Aşgabat dükanyndan täze gelen ' . $brand . ' harydy.',
            ]);
        }
    }
}