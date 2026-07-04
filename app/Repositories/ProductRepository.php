<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductRepository implements ProductRepositoryInterface
{
    public function getAll()
    {
        return Product::with('shipment')->get();
    }

    public function getProductsData(Request $request)
    {
        $products = Product::with('shipment')->select('products.*');
        return DataTables::of($products)
            ->addIndexColumn()
            ->addColumn('shipment_info', function ($product) {
                return $product->shipment ? "Lô #" . $product->shipment->id : 'Không có';
            })
            ->addColumn('action', function ($product) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $product->id . '" data-name="' . htmlspecialchars($product->name) . '" data-price="' . $product->price . '" data-number-in="' . $product->number_in . '" data-number-out="' . $product->number_out . '" data-shipment-id="' . $product->shipment_id . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $product->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(array $validated)
    {
        return Product::create([
            'name' => $validated['name'],
            'price' => $validated['price'] ?? 0,
            'number_in' => $validated['number_in'] ?? 0,
            'number_out' => $validated['number_out'] ?? 0,
            'shipment_id' => $validated['shipment_id'] ?? null,
        ]);
    }

    public function update(array $validated, Product $product)
    {
        return $product->update([
            'name' => $validated['name'],
            'price' => $validated['price'] ?? 0,
            'number_in' => $validated['number_in'] ?? 0,
            'number_out' => $validated['number_out'] ?? 0,
            'shipment_id' => $validated['shipment_id'] ?? null,
        ]);
    }

    public function destroy(Product $product)
    {
        return $product->delete();
    }
}
