<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\LogisticsRepositoryInterface;
use App\Models\Arrange;
use App\Models\Shipment;
use App\Models\Customer;
use App\Models\User;
use App\Models\Part;
use App\Models\Team;
use Illuminate\Http\Request;

class LogisticsController extends Controller
{
    protected $logisticsRepository;

    public function __construct(LogisticsRepositoryInterface $logisticsRepository)
    {
        $this->logisticsRepository = $logisticsRepository;
    }

    public function indexArranges()
    {
        $users = User::where('status', 0)->get();
        $parts = Part::all();
        $teams = Team::all();

        return view('logistics.arranges', compact('users', 'parts', 'teams'));
    }

    public function getArrangesData(Request $request)
    {
        return $this->logisticsRepository->getArrangesData($request);
    }

    public function storeArrange(Request $request)
    {
        $validated = $request->validate([
            'day' => 'required|date',
            'name_arrange' => 'required|string|max:255',
            'name_customer' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone_customer' => 'required|string|max:20',
            'sale_user_id' => 'nullable|exists:users,id',
            'part_id' => 'nullable|exists:parts,id',
            'team_id' => 'nullable|exists:teams,id',
            'user_id' => 'nullable|exists:users,id',
            'support_user_id' => 'nullable|exists:users,id',
            'type_arrange' => 'required|integer',
            'result' => 'required|integer',
            'reason_fail' => 'nullable|string',
            'total_arrange' => 'nullable|integer',
        ]);

        $this->logisticsRepository->storeArrange($validated);
        return response()->json(['success' => true, 'message' => 'Tạo lịch xếp lô thành công.']);
    }

    public function updateArrange(Request $request, Arrange $arrange)
    {
        $validated = $request->validate([
            'day' => 'required|date',
            'name_arrange' => 'required|string|max:255',
            'name_customer' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone_customer' => 'required|string|max:20',
            'sale_user_id' => 'nullable|exists:users,id',
            'part_id' => 'nullable|exists:parts,id',
            'team_id' => 'nullable|exists:teams,id',
            'user_id' => 'nullable|exists:users,id',
            'support_user_id' => 'nullable|exists:users,id',
            'type_arrange' => 'required|integer',
            'result' => 'required|integer',
            'reason_fail' => 'nullable|string',
            'total_arrange' => 'nullable|integer',
        ]);

        $this->logisticsRepository->updateArrange($validated, $arrange);
        return response()->json(['success' => true, 'message' => 'Cập nhật xếp lô thành công.']);
    }

    public function destroyArrange(Arrange $arrange)
    {
        $this->logisticsRepository->destroyArrange($arrange);
        return response()->json(['success' => true, 'message' => 'Xóa lịch xếp lô thành công.']);
    }

    public function indexShipments()
    {
        $arranges = Arrange::all();
        $customers = Customer::all();

        return view('logistics.shipments', compact('arranges', 'customers'));
    }

    public function getShipmentsData(Request $request)
    {
        return $this->logisticsRepository->getShipmentsData($request);
    }

    public function storeShipment(Request $request)
    {
        $validated = $request->validate([
            'car_money' => 'required|integer|min:0',
            'arrange_id' => 'nullable|exists:arranges,id',
            'customer_id' => 'nullable|exists:customers,id',
        ]);

        $this->logisticsRepository->storeShipment($validated);
        return response()->json(['success' => true, 'message' => 'Thêm đơn giao hàng thành công.']);
    }

    public function updateShipment(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'car_money' => 'required|integer|min:0',
            'arrange_id' => 'nullable|exists:arranges,id',
            'customer_id' => 'nullable|exists:customers,id',
        ]);

        $this->logisticsRepository->updateShipment($validated, $shipment);
        return response()->json(['success' => true, 'message' => 'Cập nhật đơn giao hàng thành công.']);
    }

    public function destroyShipment(Shipment $shipment)
    {
        $this->logisticsRepository->destroyShipment($shipment);
        return response()->json(['success' => true, 'message' => 'Xóa đơn giao hàng thành công.']);
    }

    public function indexCustomers()
    {
        $users = User::where('status', 0)->get();
        return view('logistics.customers', compact('users'));
    }

    public function getCustomersData(Request $request)
    {
        return $this->logisticsRepository->getCustomersData($request);
    }

    public function storeCustomer(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'source' => 'nullable|string|max:255',
            'classify' => 'required|integer',
            'product_sale' => 'nullable|string|max:255',
            'scale' => 'required|integer',
            'care_customer_id' => 'nullable|exists:users,id',
            'information' => 'nullable|string',
            'potential' => 'required|integer',
            'note' => 'nullable|string',
        ]);

        $this->logisticsRepository->storeCustomer($validated);
        return response()->json(['success' => true, 'message' => 'Thêm khách hàng thành công.']);
    }

    public function updateCustomer(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'source' => 'nullable|string|max:255',
            'classify' => 'required|integer',
            'product_sale' => 'nullable|string|max:255',
            'scale' => 'required|integer',
            'care_customer_id' => 'nullable|exists:users,id',
            'information' => 'nullable|string',
            'potential' => 'required|integer',
            'note' => 'nullable|string',
        ]);

        $this->logisticsRepository->updateCustomer($validated, $customer);
        return response()->json(['success' => true, 'message' => 'Cập nhật khách hàng thành công.']);
    }

    public function destroyCustomer(Customer $customer)
    {
        $this->logisticsRepository->destroyCustomer($customer);
        return response()->json(['success' => true, 'message' => 'Xóa khách hàng thành công.']);
    }
}
