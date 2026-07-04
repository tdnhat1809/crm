<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SalaryMechanism;
use App\Models\Part;
use App\Models\Position;
use App\Models\Team;
use App\Models\Type_account;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ConfigController extends Controller
{
    public function indexSalaryMechanisms()
    {
        $users = User::where('status', 0)->get();
        return view('config.salary_mechanisms', compact('users'));
    }

    public function getSalaryMechanismsData(Request $request)
    {
        $mechanisms = SalaryMechanism::with('user')->select('salary_mechanisms.*');
        return DataTables::of($mechanisms)
            ->addIndexColumn()
            ->addColumn('user_name', function ($mech) {
                return $mech->user ? $mech->user->name : 'N/A';
            })
            ->editColumn('salary', function ($mech) {
                return number_format($mech->salary) . ' đ';
            })
            ->addColumn('action', function ($mech) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $mech->id . '" data-user-id="' . $mech->user_id . '" data-salary="' . $mech->salary . '" data-ot-day="' . $mech->ot_day . '" data-ot-hours="' . $mech->ot_hours . '" data-responsibility="' . $mech->responsibility . '" data-enthusiasm="' . $mech->enthusiasm . '" data-support="' . $mech->support . '" data-salary-keep="' . $mech->salary_keep . '" data-salary-need-keep="' . $mech->salary_need_keep . '" data-month-keep="' . $mech->month_keep . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $mech->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function storeSalaryMechanism(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|unique:salary_mechanisms,user_id|exists:users,id',
            'salary' => 'required|integer|min:0',
            'ot_day' => 'nullable|integer|min:0',
            'ot_hours' => 'nullable|integer|min:0',
            'responsibility' => 'nullable|integer|min:0',
            'enthusiasm' => 'nullable|integer|min:0',
            'support' => 'nullable|integer|min:0',
            'salary_keep' => 'nullable|integer|min:0',
            'salary_need_keep' => 'nullable|integer|min:0',
            'month_keep' => 'nullable|integer|min:0|max:12',
        ]);

        SalaryMechanism::create($validated);
        return response()->json(['success' => true, 'message' => 'Lưu cơ chế lương thành công.']);
    }

    public function updateSalaryMechanism(Request $request, SalaryMechanism $salarymechanism)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id|unique:salary_mechanisms,user_id,' . $salarymechanism->id,
            'salary' => 'required|integer|min:0',
            'ot_day' => 'nullable|integer|min:0',
            'ot_hours' => 'nullable|integer|min:0',
            'responsibility' => 'nullable|integer|min:0',
            'enthusiasm' => 'nullable|integer|min:0',
            'support' => 'nullable|integer|min:0',
            'salary_keep' => 'nullable|integer|min:0',
            'salary_need_keep' => 'nullable|integer|min:0',
            'month_keep' => 'nullable|integer|min:0|max:12',
        ]);

        $salarymechanism->update($validated);
        return response()->json(['success' => true, 'message' => 'Cập nhật cơ chế lương thành công.']);
    }

    public function destroySalaryMechanism(SalaryMechanism $salarymechanism)
    {
        $salarymechanism->delete();
        return response()->json(['success' => true, 'message' => 'Xóa cơ chế lương thành công.']);
    }

    public function indexTypeAccounts()
    {
        $roles = Type_account::all();
        $parts = Part::all();
        $positions = Position::all();
        $teams = Team::all();

        return view('config.type_accounts', compact('roles', 'parts', 'positions', 'teams'));
    }

    // Role (Type Accounts) CRUDS
    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        Type_account::create($validated);
        return redirect()->back()->with('success', 'Thêm vai trò thành công.');
    }

    // Parts CRUD
    public function storePart(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        Part::create($validated);
        return redirect()->back()->with('success', 'Thêm bộ phận thành công.');
    }

    // Position CRUD
    public function storePosition(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        Position::create($validated);
        return redirect()->back()->with('success', 'Thêm vị trí thành công.');
    }

    // Team CRUD
    public function storeTeam(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        Team::create($validated);
        return redirect()->back()->with('success', 'Thêm đội nhóm thành công.');
    }
}
