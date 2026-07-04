<?php

namespace App\Repositories\Interfaces;

use App\Models\Product;
use Illuminate\Http\Request;

interface ProductRepositoryInterface
{
    public function getAll();
    public function getProductsData(Request $request);
    public function store(array $validated);
    public function update(array $validated, Product $product);
    public function destroy(Product $product);
}
