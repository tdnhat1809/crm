<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\SalesRepositoryInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Models\Sell;
use App\Models\SellProduct;
use App\Models\Storage;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\Atm;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    protected $salesRepository;
    protected $productRepository;

    public function __construct(
        SalesRepositoryInterface $salesRepository,
        ProductRepositoryInterface $productRepository
    ) {
        $this->salesRepository = $salesRepository;
        $this->productRepository = $productRepository;
    }

    public function indexSells()
    {
        $shipments = Shipment::all();
        return view('sales.sells', compact('shipments'));
    }

    public function getSellsData(Request $request)
    {
        return $this->salesRepository->getSellsData($request);
    }

    public function storeSell(Request $request)
    {
        $validated = $request->validate([
            'shipment_id' => 'nullable|exists:shipments,id',
            'status' => 'required|integer',
            'name' => 'required|string|max:255',
            'shipment_revenue' => 'nullable|integer|min:0',
            'profit' => 'nullable|integer|min:0',
            'storage' => 'required|integer',
        ]);

        $this->salesRepository->storeSell($validated);
        return response()->json(['success' => true, 'message' => 'Lưu đơn bán hàng thành công.']);
    }

    public function updateSell(Request $request, Sell $sell)
    {
        $validated = $request->validate([
            'shipment_id' => 'nullable|exists:shipments,id',
            'status' => 'required|integer',
            'name' => 'required|string|max:255',
            'shipment_revenue' => 'nullable|integer|min:0',
            'profit' => 'nullable|integer|min:0',
            'storage' => 'required|integer',
        ]);

        $this->salesRepository->updateSell($validated, $sell);
        return response()->json(['success' => true, 'message' => 'Cập nhật đơn bán hàng thành công.']);
    }

    public function destroySell(Sell $sell)
    {
        $this->salesRepository->destroySell($sell);
        return response()->json(['success' => true, 'message' => 'Xóa đơn bán hàng thành công.']);
    }

    public function indexSellProducts()
    {
        $products = Product::all();
        $sells = Sell::all();
        $atms = Atm::all();
        return view('sales.sell_products', compact('products', 'sells', 'atms'));
    }

    public function getSellProductsData(Request $request)
    {
        return $this->salesRepository->getSellProductsData($request);
    }

    public function storeSellProduct(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'sell_id' => 'nullable|exists:sells,id',
            'sell_day' => 'required|date',
            'fullname_customer' => 'required|string|max:255',
            'number_sell' => 'required|integer|min:0',
            'price_sell' => 'required|integer|min:0',
            'revenue' => 'required|integer|min:0',
            'atm_id' => 'nullable|exists:atms,id',
            'number_product' => 'nullable|integer|min:0',
            'bagging' => 'required|integer',
            'number_bagging' => 'nullable|integer|min:0',
            'transport' => 'nullable|string|max:255',
            'note' => 'nullable|string',
        ]);

        $this->salesRepository->storeSellProduct($validated);
        return response()->json(['success' => true, 'message' => 'Lưu sản phẩm bán hàng thành công.']);
    }

    public function updateSellProduct(Request $request, SellProduct $sellproduct)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'sell_id' => 'nullable|exists:sells,id',
            'sell_day' => 'required|date',
            'fullname_customer' => 'required|string|max:255',
            'number_sell' => 'required|integer|min:0',
            'price_sell' => 'required|integer|min:0',
            'revenue' => 'required|integer|min:0',
            'atm_id' => 'nullable|exists:atms,id',
            'number_product' => 'nullable|integer|min:0',
            'bagging' => 'required|integer',
            'number_bagging' => 'nullable|integer|min:0',
            'transport' => 'nullable|string|max:255',
            'note' => 'nullable|string',
        ]);

        $this->salesRepository->updateSellProduct($validated, $sellproduct);
        return response()->json(['success' => true, 'message' => 'Cập nhật bán sản phẩm thành công.']);
    }

    public function destroySellProduct(SellProduct $sellproduct)
    {
        $this->salesRepository->destroySellProduct($sellproduct);
        return response()->json(['success' => true, 'message' => 'Xóa bán sản phẩm thành công.']);
    }

    public function indexStorages()
    {
        $shipments = Shipment::all();
        return view('sales.storages', compact('shipments'));
    }

    public function getStoragesData(Request $request)
    {
        return $this->salesRepository->getStoragesData($request);
    }

    public function storeStorage(Request $request)
    {
        $validated = $request->validate([
            'shipment_id' => 'nullable|exists:shipments,id',
            'name_storage' => 'required|string|max:255',
        ]);

        $this->salesRepository->storeStorage($validated);
        return response()->json(['success' => true, 'message' => 'Lưu kho bãi thành công.']);
    }

    public function updateStorage(Request $request, Storage $storage)
    {
        $validated = $request->validate([
            'shipment_id' => 'nullable|exists:shipments,id',
            'name_storage' => 'required|string|max:255',
        ]);

        $this->salesRepository->updateStorage($validated, $storage);
        return response()->json(['success' => true, 'message' => 'Cập nhật kho bãi thành công.']);
    }

    public function destroyStorage(Storage $storage)
    {
        $this->salesRepository->destroyStorage($storage);
        return response()->json(['success' => true, 'message' => 'Xóa kho bãi thành công.']);
    }

    public function indexProducts()
    {
        $shipments = Shipment::all();
        return view('sales.products', compact('shipments'));
    }

    public function getProductsData(Request $request)
    {
        return $this->productRepository->getProductsData($request);
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|integer|min:0',
            'number_in' => 'nullable|integer|min:0',
            'number_out' => 'nullable|integer|min:0',
            'shipment_id' => 'nullable|exists:shipments,id',
        ]);

        $this->productRepository->store($validated);
        return response()->json(['success' => true, 'message' => 'Lưu sản phẩm thành công.']);
    }

    public function updateProduct(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'nullable|integer|min:0',
            'number_in' => 'nullable|integer|min:0',
            'number_out' => 'nullable|integer|min:0',
            'shipment_id' => 'nullable|exists:shipments,id',
        ]);

        $this->productRepository->update($validated, $product);
        return response()->json(['success' => true, 'message' => 'Cập nhật sản phẩm thành công.']);
    }

    public function destroyProduct(Product $product)
    {
        $this->productRepository->destroy($product);
        return response()->json(['success' => true, 'message' => 'Xóa sản phẩm thành công.']);
    }
}
