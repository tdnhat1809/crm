<?php

namespace App\Repositories;

use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Models\Part;
use App\Models\Team;
use App\Models\Type_account;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserRepository implements UserRepositoryInterface {
    public function getFilters(): array {
        $status_f = collect([
            ['id' => 0, 'text' => 'Đang làm'],
            ['id' => 1, 'text' => 'Nghỉ việc'],
        ]);
        $part_f = Part::select('id', 'name as text')->orderBy('name')->get();
        $team_f = Team::select('id', 'name as text')->orderBy('name')->get();
        $role_f = Type_account::select('id', 'name as text')->orderBy('name')->get();
        return [
            'status_f' => $status_f,
            'part_f' => $part_f,
            'team_f' => $team_f,
            'role_f' => $role_f,
        ];
    }
    public function getUsersData(Request $request){
        $users = User::with(['part', 'position', 'team', 'typeAccount'])->select('users.*');
            $users->orderByDesc('created_at');

            if($request->filled('part_id')){
                $users->where('part_id', $request->part_id);
            }

            if($request->filled('status')){
                $users->where('status', $request->status);
            }

            if($request->filled('team_id')){
                $users->where('team_id', $request->team_id);
            }
            if($request->filled('type_account_id')){
                $users->where('type_account_id', $request->type_account_id);
            }
        
        
        
            return DataTables::of($users)
            ->addIndexColumn()
            ->editColumn('sex', function($user) {
                return $user->sex == 1 ? 'Nữ' : 'Nam';
            })
            ->editColumn('type_work', function($user) {
                return $user->type_work == 1 ? 'Parttime' : 'Fulltime';
            })
            ->editColumn('status', function($user) {
                return $user->status == 1 ? '<span class="badge badge-danger">Nghỉ việc</span>' : '<span class="badge badge-success">Đang làm</span>';
            })
            ->addColumn('part_name', function($user) {
                return $user->part ? $user->part->name : '';
            })
            ->addColumn('position_name', function($user) {
                return $user->position ? $user->position->name : '';
            })
            ->addColumn('team_name', function($user) {
                return $user->team ? $user->team->name : '';
            })
            ->addColumn('type_account_name', function($user) {
                return $user->typeAccount ? $user->typeAccount->name : '';
            })
            ->addColumn('action', function($user) {
                return '<div class="btn-group">
                            <a href="' . route('users.edit', $user->id) . '" class="btn btn-xs btn-primary"><i class="fas fa-edit"></i></a>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $user->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }
    public function formOptions(): array{
        return [
            'part' =>Part::select('id', 'name as text')->orderBy('name')->get(),
            'position' =>Position::select('id', 'name as text')->orderBy('name')->get(),
            'team' =>Team::select('id', 'name as text')->orderBy('name')->get(),
            'type_account' =>Type_account::select('id', 'name as text')->orderBy('name')->get(),
            'genders' => [
                ['id' => 0, 'text' => 'Nam'],
                ['id' => 1, 'text' => 'Nữ']
            ],

            'type_work' => [
                ['id' => 0, 'text' => 'Fulltime'],
                ['id' => 1, 'text' => 'Parttime']
            ],
            'status' => [
                ['id' => 0, 'text' => 'Đang làm'],
                ['id' => 1, 'text' => 'Nghỉ việc']
            ],
        ];
    }
    public function store(array $validated): User {
        return User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'birthday' => $validated['birthday'],
            'sex' => $validated['sex'],
            'part_id' => $validated['part'],
            'position_id' => $validated['position'],
            'team_id' => $validated['team'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'start_day' => $validated['start_day'],
            'end_day' => $validated['end_day'],
            'type_account_id' => $validated['type_account'],
            'type_work' => $validated['type_work'],
            'status' => $validated['status']
        ]);
    }
    public function update(array $validated, User $user): bool {
        $dataUpdate = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'birthday' => $validated['birthday'],
            'sex' => $validated['sex'],
            'part_id' => $validated['part'],
            'position_id' => $validated['position'],
            'team_id' => $validated['team'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'start_day' => $validated['start_day'],
            'end_day' => $validated['end_day'],
            'type_account_id' => $validated['type_account'],
            'type_work' => $validated['type_work'],
            'status' => $validated['status']
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = bcrypt($validated['password']);
        }
        return $user->update($dataUpdate);
    
    }
    public function destroy(User $user): bool{
        return $user->delete();
    }

}