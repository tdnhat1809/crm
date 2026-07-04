<?php

namespace App\Repositories;

use App\Models\Sell;
use App\Models\SellProduct;
use App\Models\Storage;
use App\Repositories\Interfaces\SalesRepositoryInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SalesRepository implements SalesRepositoryInterface
{
    public function getSellsData(Request $request)
    {
        $sells = Sell::with('shipment')->select('sells.*');
        return DataTables::of($sells)
            ->addIndexColumn()
            ->editColumn('status', function ($sell) {
                if ($sell->status == 1) return '<span class="badge badge-success">Đã bán xong</span>';
                if ($sell->status == 2) return '<span class="badge badge-primary">Lưu kho</span>';
                return '<span class="badge badge-warning">Chưa bán</span>';
            })
            ->editColumn('shipment_revenue', function ($sell) {
                return number_format($sell->shipment_revenue) . ' đ';
            })
            ->editColumn('profit', function ($sell) {
                return number_format($sell->profit) . ' đ';
            })
            ->addColumn('shipment_info', function ($sell) {
                return $sell->shipment ? 'Lô #' . $sell->shipment->id : 'N/A';
            })
            ->addColumn('action', function ($sell) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $sell->id . '" data-shipment-id="' . $sell->shipment_id . '" data-status="' . $sell->status . '" data-name="' . htmlspecialchars($sell->name) . '" data-revenue="' . $sell->shipment_revenue . '" data-profit="' . $sell->profit . '" data-storage="' . $sell->storage . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $sell->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function storeSell(array $validated)
    {
        return Sell::create([
            'shipment_id' => $validated['shipment_id'] ?? null,
            'status' => $validated['status'] ?? 0,
            'name' => $validated['name'],
            'shipment_revenue' => $validated['shipment_revenue'] ?? 0,
            'profit' => $validated['profit'] ?? 0,
            'storage' => $validated['storage'] ?? 0,
        ]);
    }

    public function updateSell(array $validated, Sell $sell)
    {
        return $sell->update([
            'shipment_id' => $validated['shipment_id'] ?? null,
            'status' => $validated['status'] ?? 0,
            'name' => $validated['name'],
            'shipment_revenue' => $validated['shipment_revenue'] ?? 0,
            'profit' => $validated['profit'] ?? 0,
            'storage' => $validated['storage'] ?? 0,
        ]);
    }

    public function destroySell(Sell $sell)
    {
        return $sell->delete();
    }

    public function getSellProductsData(Request $request)
    {
        $sp = SellProduct::with(['product', 'sell', 'atm'])->select('sell_products.*');
        return DataTables::of($sp)
            ->addIndexColumn()
            ->editColumn('sell_day', function ($item) {
                return $item->sell_day ? date('d-m-Y', strtotime($item->sell_day)) : '';
            })
            ->editColumn('bagging', function ($item) {
                return $item->bagging == 1 ? '<span class="badge badge-success">Đã đóng bao</span>' : '<span class="badge badge-warning">Chưa đóng bao</span>';
            })
            ->editColumn('revenue', function ($item) {
                return number_format($item->revenue) . ' đ';
            })
            ->addColumn('product_name', function ($item) {
                return $item->product ? $item->product->name : 'N/A';
            })
            ->addColumn('action', function ($item) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $item->id . '" data-product-id="' . $item->product_id . '" data-sell-id="' . $item->sell_id . '" data-sell-day="' . $item->sell_day . '" data-fullname-customer="' . htmlspecialchars($item->fullname_customer) . '" data-number-sell="' . $item->number_sell . '" data-price-sell="' . $item->price_sell . '" data-revenue="' . $item->revenue . '" data-atm-id="' . $item->atm_id . '" data-number-product="' . $item->number_product . '" data-bagging="' . $item->bagging . '" data-number-bagging="' . $item->number_bagging . '" data-transport="' . htmlspecialchars($item->transport) . '" data-note="' . htmlspecialchars($item->note) . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $item->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['bagging', 'action'])
            ->make(true);
    }

    public function storeSellProduct(array $validated)
    {
        return SellProduct::create([
            'product_id' => $validated['product_id'] ?? null,
            'sell_id' => $validated['sell_id'] ?? null,
            'sell_day' => $validated['sell_day'] ?? null,
            'fullname_customer' => $validated['fullname_customer'],
            'number_sell' => $validated['number_sell'] ?? 0,
            'price_sell' => $validated['price_sell'] ?? 0,
            'revenue' => $validated['revenue'] ?? 0,
            'atm_id' => $validated['atm_id'] ?? null,
            'number_product' => $validated['number_product'] ?? 0,
            'bagging' => $validated['bagging'] ?? 0,
            'number_bagging' => $validated['number_bagging'] ?? 0,
            'transport' => $validated['transport'] ?? null,
            'note' => $validated['note'] ?? null,
        ]);
    }

    public function updateSellProduct(array $validated, SellProduct $sellProduct)
    {
        return $sellProduct->update([
            'product_id' => $validated['product_id'] ?? null,
            'sell_id' => $validated['sell_id'] ?? null,
            'sell_day' => $validated['sell_day'] ?? null,
            'fullname_customer' => $validated['fullname_customer'],
            'number_sell' => $validated['number_sell'] ?? 0,
            'price_sell' => $validated['price_sell'] ?? 0,
            'revenue' => $validated['revenue'] ?? 0,
            'atm_id' => $validated['atm_id'] ?? null,
            'number_product' => $validated['number_product'] ?? 0,
            'bagging' => $validated['bagging'] ?? 0,
            'number_bagging' => $validated['number_bagging'] ?? 0,
            'transport' => $validated['transport'] ?? null,
            'note' => $validated['note'] ?? null,
        ]);
    }

    public function destroySellProduct(SellProduct $sellProduct)
    {
        return $sellProduct->delete();
    }

    public function getStoragesData(Request $request)
    {
        $storages = Storage::with('shipment')->select('storages.*');
        return DataTables::of($storages)
            ->addIndexColumn()
            ->addColumn('shipment_info', function ($storage) {
                return $storage->shipment ? 'Lô #' . $storage->shipment->id : 'N/A';
            })
            ->addColumn('action', function ($storage) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $storage->id . '" data-shipment-id="' . $storage->shipment_id . '" data-name-storage="' . htmlspecialchars($storage->name_storage) . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $storage->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function storeStorage(array $validated)
    {
        return Storage::create([
            'shipment_id' => $validated['shipment_id'] ?? null,
            'name_storage' => $validated['name_storage'],
        ]);
    }

    public function updateStorage(array $validated, Storage $storage)
    {
        return $storage->update([
            'shipment_id' => $validated['shipment_id'] ?? null,
            'name_storage' => $validated['name_storage'],
        ]);
    }

    public function destroyStorage(Storage $storage)
    {
        return $storage->delete();
    }
}
