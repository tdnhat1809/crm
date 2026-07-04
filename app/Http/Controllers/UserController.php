<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Part;
use App\Models\Position;
use App\Models\Team;
use App\Models\Type_account;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Hash;
use App\Repositories\Interfaces\UserRepositoryInterface;

class UserController extends Controller
{
    protected $userRepository;

    public function __construct(UserRepositoryInterface $userRepository){
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        return view('users.list');
    }

    public function getFilters(){
        return response()->json($this->userRepository->getFilters());
    }


    public function getUsersData(Request $request)
    {
        if($request->ajax()){
            return $this->userRepository->getUsersData($request);
        }
    }

   

    public function create(){
        $option = $this->userRepository->formOptions();
        
        return view('users.add', [
            'option' => $option,
            'mode' => 'create',
            'user' => new User(),
        ]);
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'birthday' => ['date', 'nullable'],
            'sex' => ['required'],
            'part' => ['nullable', 'integer', 'exists:parts,id'],
            'position' => ['nullable', 'integer', 'exists:positions,id'],
            'team' => ['nullable', 'integer', 'exists:teams,id'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'], 
            'start_day' => ['date', 'nullable'],
            'end_day' => ['date', 'nullable'],
            'type_account' => ['nullable', 'integer', 'exists:type_accounts,id'],
            'type_work' => ['required'],
            'status' => ['required'],
        ], [
            'name.required' => 'Họ tên bắt buộc phải nhập',
            'email.required' => 'Email bắt buộc phải nhập',
            'email.unique' => 'Email đã tồn tại',
            'password.required' => 'Mật khẩu bắt buộc phải nhập',
            'sex.required' => 'Giới tính bắt buộc phải chọn',
            'type_work.required' => 'Loại công việc bắt buộc phải chọn',
            'status.required' => 'Trạng thái bắt buộc phải chọn',
        ]);

        
        $this->userRepository->store($validated);
        return redirect()->route('users.list')->with('success', 'Thêm mới tài khoản thành công');
    }

    public function edit(User $user){
        $option = $this->userRepository->formOptions();

        
        return view('users.edit', [
            'option' => $option,
            'mode' => 'edit',
            'user' => $user,
        ]);
    }

    public function update(Request $request, User $user){
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'birthday' => ['date', 'nullable'],
            'sex' => ['required'],
            'part' => ['nullable', 'integer', 'exists:parts,id'],
            'position' => ['nullable', 'integer', 'exists:positions,id'],
            'team' => ['nullable', 'integer', 'exists:teams,id'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:255'], 
            'start_day' => ['date', 'nullable'],
            'end_day' => ['date', 'nullable'],
            'type_account' => ['nullable', 'integer', 'exists:type_accounts,id'],
            'type_work' => ['required'],
            'status' => ['required'],
        ], [
            'name.required' => 'Họ tên bắt buộc phải nhập',
            'email.required' => 'Email bắt buộc phải nhập',
            'email.unique' => 'Email đã tồn tại',
            'sex.required' => 'Giới tính bắt buộc phải chọn',
            'type_work.required' => 'Loại công việc bắt buộc phải chọn',
            'status.required' => 'Trạng thái bắt buộc phải chọn',
        ]);

        $this->userRepository->update($validated, $user);

        return redirect()->route('users.list')->with('success', 'Cập nhật tài khoản thành công');
    }

    public function destroy(User $user){
        $this->userRepository->destroy($user);
        return response()->json([
            'success' => true,
            'message' => 'Xóa tài khoản thành công'
        ]);
    }
}