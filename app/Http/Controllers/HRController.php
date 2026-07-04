<?php

namespace App\Http\Controllers;

use App\Repositories\Interfaces\HRRepositoryInterface;
use App\Models\Recruitment;
use App\Models\ListRecruitment;
use App\Models\Facility;
use App\Models\User;
use App\Models\Part;
use App\Models\Position;
use Illuminate\Http\Request;

class HRController extends Controller
{
    protected $hrRepository;

    public function __construct(HRRepositoryInterface $hrRepository)
    {
        $this->hrRepository = $hrRepository;
    }

    public function indexTimesheets(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));

        return view('hr.timesheets', compact('month', 'year'));
    }

    public function getTimesheetsData(Request $request)
    {
        return $this->hrRepository->getTimesheetsData($request);
    }

    public function storeTimesheet(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'day' => 'required|date',
            'number' => 'nullable|numeric|min:0|max:1',
            'hour' => 'nullable|numeric|min:0',
        ]);

        $this->hrRepository->storeTimesheet($validated);
        return response()->json(['success' => true, 'message' => 'Lưu chấm công thành công.']);
    }

    public function indexRecruitments()
    {
        $parts = Part::all();
        $positions = Position::all();
        $users = User::where('status', 0)->get();

        return view('hr.recruitments', compact('parts', 'positions', 'users'));
    }

    public function getRecruitmentsData(Request $request)
    {
        return $this->hrRepository->getRecruitmentsData($request);
    }

    public function storeRecruitment(Request $request)
    {
        $validated = $request->validate([
            'part_id' => 'nullable|exists:parts,id',
            'position_id' => 'nullable|exists:positions,id',
            'number' => 'required|integer|min:1',
            'prioritize' => 'required|integer',
            'deadline' => 'nullable|date',
            'user_id' => 'nullable|exists:users,id',
            'social' => 'nullable|string|max:255',
            'result' => 'required|integer',
            'status' => 'required|integer',
            'obstacle' => 'nullable|string',
            'solution' => 'nullable|string',
        ]);

        $this->hrRepository->storeRecruitment($validated);
        return response()->json(['success' => true, 'message' => 'Tạo kế hoạch tuyển dụng thành công.']);
    }

    public function updateRecruitment(Request $request, Recruitment $recruitment)
    {
        $validated = $request->validate([
            'part_id' => 'nullable|exists:parts,id',
            'position_id' => 'nullable|exists:positions,id',
            'number' => 'required|integer|min:1',
            'prioritize' => 'required|integer',
            'deadline' => 'nullable|date',
            'user_id' => 'nullable|exists:users,id',
            'social' => 'nullable|string|max:255',
            'result' => 'required|integer',
            'status' => 'required|integer',
            'obstacle' => 'nullable|string',
            'solution' => 'nullable|string',
        ]);

        $this->hrRepository->updateRecruitment($validated, $recruitment);
        return response()->json(['success' => true, 'message' => 'Cập nhật tuyển dụng thành công.']);
    }

    public function destroyRecruitment(Recruitment $recruitment)
    {
        $this->hrRepository->destroyRecruitment($recruitment);
        return response()->json(['success' => true, 'message' => 'Xóa tuyển dụng thành công.']);
    }

    public function indexCandidates()
    {
        $recruitments = Recruitment::with('position')->get();
        $users = User::where('status', 0)->get();

        return view('hr.candidates', compact('recruitments', 'users'));
    }

    public function getCandidatesData(Request $request)
    {
        return $this->hrRepository->getCandidatesData($request);
    }

    public function storeCandidate(Request $request)
    {
        $validated = $request->validate([
            'recruitment_id' => 'nullable|exists:recruitments,id',
            'day' => 'required|date',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'birthday' => 'nullable|date',
            'interview' => 'required|integer',
            'user_id' => 'nullable|exists:users,id',
            'result' => 'required|integer',
            'day_work' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $this->hrRepository->storeCandidate($validated);
        return response()->json(['success' => true, 'message' => 'Thêm ứng viên thành công.']);
    }

    public function updateCandidate(Request $request, ListRecruitment $candidate)
    {
        $validated = $request->validate([
            'recruitment_id' => 'nullable|exists:recruitments,id',
            'day' => 'required|date',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'birthday' => 'nullable|date',
            'interview' => 'required|integer',
            'user_id' => 'nullable|exists:users,id',
            'result' => 'required|integer',
            'day_work' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $this->hrRepository->updateCandidate($validated, $candidate);
        return response()->json(['success' => true, 'message' => 'Cập nhật ứng viên thành công.']);
    }

    public function destroyCandidate(ListRecruitment $candidate)
    {
        $this->hrRepository->destroyCandidate($candidate);
        return response()->json(['success' => true, 'message' => 'Xóa ứng viên thành công.']);
    }

    public function indexFacilities()
    {
        $users = User::where('status', 0)->get();
        return view('hr.facilities', compact('users'));
    }

    public function getFacilitiesData(Request $request)
    {
        return $this->hrRepository->getFacilitiesData($request);
    }

    public function storeFacility(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'need_user_id' => 'nullable|exists:users,id',
            'manager_user_id' => 'nullable|exists:users,id',
            'day' => 'nullable|date',
            'note' => 'nullable|string',
        ]);

        $this->hrRepository->storeFacility($validated);
        return response()->json(['success' => true, 'message' => 'Thêm cơ sở vật chất thành công.']);
    }

    public function updateFacility(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'number' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'status' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'need_user_id' => 'nullable|exists:users,id',
            'manager_user_id' => 'nullable|exists:users,id',
            'day' => 'nullable|date',
            'note' => 'nullable|string',
        ]);

        $this->hrRepository->updateFacility($validated, $facility);
        return response()->json(['success' => true, 'message' => 'Cập nhật cơ sở vật chất thành công.']);
    }

    public function destroyFacility(Facility $facility)
    {
        $this->hrRepository->destroyFacility($facility);
        return response()->json(['success' => true, 'message' => 'Xóa cơ sở vật chất thành công.']);
    }
}
