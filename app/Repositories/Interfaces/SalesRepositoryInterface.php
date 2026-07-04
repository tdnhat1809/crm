<?php

namespace App\Repositories\Interfaces;

use App\Models\Sell;
use App\Models\SellProduct;
use App\Models\Storage;
use Illuminate\Http\Request;

interface SalesRepositoryInterface
{
    public function getSellsData(Request $request);
    public function storeSell(array $validated);
    public function updateSell(array $validated, Sell $sell);
    public function destroySell(Sell $sell);

    public function getSellProductsData(Request $request);
    public function storeSellProduct(array $validated);
    public function updateSellProduct(array $validated, SellProduct $sellProduct);
    public function destroySellProduct(SellProduct $sellProduct);

    public function getStoragesData(Request $request);
    public function storeStorage(array $validated);
    public function updateStorage(array $validated, Storage $storage);
    public function destroyStorage(Storage $storage);
}
