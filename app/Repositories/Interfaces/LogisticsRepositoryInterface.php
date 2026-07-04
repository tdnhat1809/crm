<?php

namespace App\Repositories\Interfaces;

use App\Models\Arrange;
use App\Models\Shipment;
use App\Models\Customer;
use Illuminate\Http\Request;

interface LogisticsRepositoryInterface
{
    public function getArrangesData(Request $request);
    public function storeArrange(array $validated);
    public function updateArrange(array $validated, Arrange $arrange);
    public function destroyArrange(Arrange $arrange);

    public function getShipmentsData(Request $request);
    public function storeShipment(array $validated);
    public function updateShipment(array $validated, Shipment $shipment);
    public function destroyShipment(Shipment $shipment);

    public function getCustomersData(Request $request);
    public function storeCustomer(array $validated);
    public function updateCustomer(array $validated, Customer $customer);
    public function destroyCustomer(Customer $customer);
}
