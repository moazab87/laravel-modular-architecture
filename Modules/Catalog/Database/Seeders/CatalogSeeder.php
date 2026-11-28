<?php

namespace Modules\Catalog\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Catalog\Models\Product;

final class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->firstOrCreate(['name' => 'Cloudberry Desk Lamp']);
        Product::query()->firstOrCreate(['name' => 'Cedar Sketchbook']);
    }
}
