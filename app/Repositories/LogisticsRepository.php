<?php

namespace App\Repositories;

use App\Models\Arrange;
use App\Models\Shipment;
use App\Models\Customer;
use App\Repositories\Interfaces\LogisticsRepositoryInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LogisticsRepository implements LogisticsRepositoryInterface
{
    public function getArrangesData(Request $request)
    {
        $arranges = Arrange::with(['saleUser', 'part', 'team', 'user', 'supportUser'])->select('arranges.*');

        if ($request->filled('result')) {
            $arranges->where('result', $request->result);
        }

        return DataTables::of($arranges)
            ->addIndexColumn()
            ->editColumn('day', function ($arrange) {
                return $arrange->day ? date('d-m-Y', strtotime($arrange->day)) : '';
            })
            ->editColumn('result', function ($arrange) {
                if ($arrange->result == 1) {
                    return '<span class="badge badge-success">Hoàn thành</span>';
                } elseif ($arrange->result == 2) {
                    return '<span class="badge badge-danger">Fail</span>';
                }
                return '<span class="badge badge-warning">Chưa bốc</span>';
            })
            ->addColumn('sale_name', function ($arrange) {
                return $arrange->saleUser ? $arrange->saleUser->name : 'N/A';
            })
            ->addColumn('executor_name', function ($arrange) {
                return $arrange->user ? $arrange->user->name : 'N/A';
            })
            ->addColumn('action', function ($arrange) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $arrange->id . '" data-day="' . $arrange->day . '" data-name-arrange="' . htmlspecialchars($arrange->name_arrange) . '" data-name-customer="' . htmlspecialchars($arrange->name_customer) . '" data-address="' . htmlspecialchars($arrange->address) . '" data-phone-customer="' . htmlspecialchars($arrange->phone_customer) . '" data-sale-id="' . $arrange->sale_user_id . '" data-part-id="' . $arrange->part_id . '" data-team-id="' . $arrange->team_id . '" data-user-id="' . $arrange->user_id . '" data-support-id="' . $arrange->support_user_id . '" data-type-arrange="' . $arrange->type_arrange . '" data-result="' . $arrange->result . '" data-reason-fail="' . htmlspecialchars($arrange->reason_fail) . '" data-total-arrange="' . $arrange->total_arrange . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $arrange->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['result', 'action'])
            ->make(true);
    }

    public function storeArrange(array $validated)
    {
        return Arrange::create([
            'day' => $validated['day'],
            'name_arrange' => $validated['name_arrange'],
            'name_customer' => $validated['name_customer'],
            'address' => $validated['address'],
            'phone_customer' => $validated['phone_customer'],
            'sale_user_id' => $validated['sale_user_id'] ?? null,
            'part_id' => $validated['part_id'] ?? null,
            'team_id' => $validated['team_id'] ?? null,
            'user_id' => $validated['user_id'] ?? null,
            'support_user_id' => $validated['support_user_id'] ?? null,
            'type_arrange' => $validated['type_arrange'] ?? 0,
            'result' => $validated['result'] ?? 0,
            'reason_fail' => $validated['reason_fail'] ?? null,
            'total_arrange' => $validated['total_arrange'] ?? 0,
        ]);
    }

    public function updateArrange(array $validated, Arrange $arrange)
    {
        return $arrange->update([
            'day' => $validated['day'],
            'name_arrange' => $validated['name_arrange'],
            'name_customer' => $validated['name_customer'],
            'address' => $validated['address'],
            'phone_customer' => $validated['phone_customer'],
            'sale_user_id' => $validated['sale_user_id'] ?? null,
            'part_id' => $validated['part_id'] ?? null,
            'team_id' => $validated['team_id'] ?? null,
            'user_id' => $validated['user_id'] ?? null,
            'support_user_id' => $validated['support_user_id'] ?? null,
            'type_arrange' => $validated['type_arrange'] ?? 0,
            'result' => $validated['result'] ?? 0,
            'reason_fail' => $validated['reason_fail'] ?? null,
            'total_arrange' => $validated['total_arrange'] ?? 0,
        ]);
    }

    public function destroyArrange(Arrange $arrange)
    {
        return $arrange->delete();
    }

    public function getShipmentsData(Request $request)
    {
        $shipments = Shipment::with(['arrange', 'customer'])->select('shipments.*');
        return DataTables::of($shipments)
            ->addIndexColumn()
            ->addColumn('arrange_info', function ($shipment) {
                return $shipment->arrange ? $shipment->arrange->name_arrange : 'N/A';
            })
            ->addColumn('customer_info', function ($shipment) {
                return $shipment->customer ? $shipment->customer->fullname . ' (' . $shipment->customer->phone . ')' : 'N/A';
            })
            ->editColumn('car_money', function ($shipment) {
                return number_format($shipment->car_money) . ' đ';
            })
            ->addColumn('action', function ($shipment) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $shipment->id . '" data-car-money="' . $shipment->car_money . '" data-arrange-id="' . $shipment->arrange_id . '" data-customer-id="' . $shipment->customer_id . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $shipment->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function storeShipment(array $validated)
    {
        return Shipment::create([
            'car_money' => $validated['car_money'],
            'arrange_id' => $validated['arrange_id'] ?? null,
            'customer_id' => $validated['customer_id'] ?? null,
        ]);
    }

    public function updateShipment(array $validated, Shipment $shipment)
    {
        return $shipment->update([
            'car_money' => $validated['car_money'],
            'arrange_id' => $validated['arrange_id'] ?? null,
            'customer_id' => $validated['customer_id'] ?? null,
        ]);
    }

    public function destroyShipment(Shipment $shipment)
    {
        return $shipment->delete();
    }

    public function getCustomersData(Request $request)
    {
        $customers = Customer::with('careUser')->select('customers.*');

        if ($request->filled('classify')) {
            $customers->where('classify', $request->classify);
        }
        if ($request->filled('potential')) {
            $customers->where('potential', $request->potential);
        }

        return DataTables::of($customers)
            ->addIndexColumn()
            ->editColumn('classify', function ($customer) {
                return $customer->classify == 1 ? '<span class="badge badge-success">Còn hàng</span>' : '<span class="badge badge-warning">Hết hàng</span>';
            })
            ->editColumn('potential', function ($customer) {
                if ($customer->potential == 2) return '<span class="badge badge-danger">Lớn</span>';
                if ($customer->potential == 1) return '<span class="badge badge-primary">Vừa</span>';
                return '<span class="badge badge-secondary">Nhỏ</span>';
            })
            ->addColumn('care_user_name', function ($customer) {
                return $customer->careUser ? $customer->careUser->name : 'Chưa phân công';
            })
            ->addColumn('action', function ($customer) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $customer->id . '" data-fullname="' . htmlspecialchars($customer->fullname) . '" data-phone="' . htmlspecialchars($customer->phone) . '" data-address="' . htmlspecialchars($customer->address) . '" data-source="' . htmlspecialchars($customer->source) . '" data-classify="' . $customer->classify . '" data-product-sale="' . htmlspecialchars($customer->product_sale) . '" data-scale="' . $customer->scale . '" data-care-user-id="' . $customer->care_customer_id . '" data-information="' . htmlspecialchars($customer->information) . '" data-potential="' . $customer->potential . '" data-note="' . htmlspecialchars($customer->note) . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $customer->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['classify', 'potential', 'action'])
            ->make(true);
    }

    public function storeCustomer(array $validated)
    {
        return Customer::create([
            'fullname' => $validated['fullname'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'source' => $validated['source'] ?? null,
            'classify' => $validated['classify'] ?? 0,
            'product_sale' => $validated['product_sale'] ?? null,
            'scale' => $validated['scale'] ?? 0,
            'care_customer_id' => $validated['care_customer_id'] ?? null,
            'information' => $validated['information'] ?? null,
            'potential' => $validated['potential'] ?? 0,
            'note' => $validated['note'] ?? null,
        ]);
    }

    public function updateCustomer(array $validated, Customer $customer)
    {
        return $customer->update([
            'fullname' => $validated['fullname'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'source' => $validated['source'] ?? null,
            'classify' => $validated['classify'] ?? 0,
            'product_sale' => $validated['product_sale'] ?? null,
            'scale' => $validated['scale'] ?? 0,
            'care_customer_id' => $validated['care_customer_id'] ?? null,
            'information' => $validated['information'] ?? null,
            'potential' => $validated['potential'] ?? 0,
            'note' => $validated['note'] ?? null,
        ]);
    }

    public function destroyCustomer(Customer $customer)
    {
        return $customer->delete();
    }
}
