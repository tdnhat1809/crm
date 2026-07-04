<?php

namespace App\Repositories;

use App\Models\Recruitment;
use App\Models\ListRecruitment;
use App\Models\Facility;
use App\Models\Timesheet;
use App\Models\User;
use App\Repositories\Interfaces\HRRepositoryInterface;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class HRRepository implements HRRepositoryInterface
{
    public function getTimesheetsData(Request $request)
    {
        $year = $request->input('year', date('Y'));
        $month = $request->input('month', date('m'));

        $users = User::where('status', 0)->with(['timesheets' => function($q) use ($year, $month) {
            $q->whereYear('day', $year)->whereMonth('day', $month);
        }])->get();

        // Calculate aggregate summaries for view
        $data = [];
        foreach ($users as $user) {
            $totalDays = $user->timesheets->sum('number');
            $totalOtHours = $user->timesheets->sum('hour');
            $data[] = [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'total_days' => $totalDays,
                'total_ot_hours' => $totalOtHours
            ];
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) use ($month, $year) {
                return '<button class="btn btn-xs btn-primary btn-log" data-id="' . $row['user_id'] . '" data-name="' . htmlspecialchars($row['name']) . '" data-month="' . $month . '" data-year="' . $year . '"><i class="fas fa-calendar-check"></i> Chấm công</button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function storeTimesheet(array $validated)
    {
        // Add or update timesheet log
        return Timesheet::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'day' => $validated['day']
            ],
            [
                'number' => $validated['number'] ?? 0,
                'hour' => $validated['hour'] ?? 0
            ]
        );
    }

    public function getRecruitmentsData(Request $request)
    {
        $recruitments = Recruitment::with(['part', 'position', 'user'])->select('recruitments.*');

        return DataTables::of($recruitments)
            ->addIndexColumn()
            ->editColumn('prioritize', function ($rec) {
                if ($rec->prioritize == 2) return '<span class="badge badge-danger">Cao</span>';
                if ($rec->prioritize == 1) return '<span class="badge badge-primary">Trung bình</span>';
                return '<span class="badge badge-secondary">Thấp</span>';
            })
            ->editColumn('status', function ($rec) {
                if ($rec->status == 1) return '<span class="badge badge-success">Hoàn thành</span>';
                if ($rec->status == 2) return '<span class="badge badge-danger">Trễ</span>';
                return '<span class="badge badge-warning">Đang tuyển</span>';
            })
            ->addColumn('part_name', function ($rec) {
                return $rec->part ? $rec->part->name : '';
            })
            ->addColumn('position_name', function ($rec) {
                return $rec->position ? $rec->position->name : '';
            })
            ->addColumn('user_name', function ($rec) {
                return $rec->user ? $rec->user->name : '';
            })
            ->addColumn('action', function ($rec) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $rec->id . '" data-part-id="' . $rec->part_id . '" data-position-id="' . $rec->position_id . '" data-number="' . $rec->number . '" data-prioritize="' . $rec->prioritize . '" data-deadline="' . ($rec->deadline ? date('Y-m-d', strtotime($rec->deadline)) : '') . '" data-user-id="' . $rec->user_id . '" data-social="' . htmlspecialchars($rec->social) . '" data-result="' . $rec->result . '" data-status="' . $rec->status . '" data-obstacle="' . htmlspecialchars($rec->obstacle) . '" data-solution="' . htmlspecialchars($rec->solution) . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $rec->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['prioritize', 'status', 'action'])
            ->make(true);
    }

    public function storeRecruitment(array $validated)
    {
        return Recruitment::create([
            'part_id' => $validated['part_id'] ?? null,
            'position_id' => $validated['position_id'] ?? null,
            'number' => $validated['number'] ?? 0,
            'prioritize' => $validated['prioritize'] ?? 0,
            'deadline' => $validated['deadline'] ?? null,
            'user_id' => $validated['user_id'] ?? null,
            'social' => $validated['social'] ?? null,
            'result' => $validated['result'] ?? 0,
            'status' => $validated['status'] ?? 0,
            'obstacle' => $validated['obstacle'] ?? null,
            'solution' => $validated['solution'] ?? null,
        ]);
    }

    public function updateRecruitment(array $validated, Recruitment $recruitment)
    {
        return $recruitment->update([
            'part_id' => $validated['part_id'] ?? null,
            'position_id' => $validated['position_id'] ?? null,
            'number' => $validated['number'] ?? 0,
            'prioritize' => $validated['prioritize'] ?? 0,
            'deadline' => $validated['deadline'] ?? null,
            'user_id' => $validated['user_id'] ?? null,
            'social' => $validated['social'] ?? null,
            'result' => $validated['result'] ?? 0,
            'status' => $validated['status'] ?? 0,
            'obstacle' => $validated['obstacle'] ?? null,
            'solution' => $validated['solution'] ?? null,
        ]);
    }

    public function destroyRecruitment(Recruitment $recruitment)
    {
        return $recruitment->delete();
    }

    public function getCandidatesData(Request $request)
    {
        $candidates = ListRecruitment::with(['recruitment.position', 'interviewer'])->select('lists_recruitments.*');

        return DataTables::of($candidates)
            ->addIndexColumn()
            ->editColumn('day', function ($cand) {
                return $cand->day ? date('d-m-Y', strtotime($cand->day)) : '';
            })
            ->editColumn('interview', function ($cand) {
                return $cand->interview == 1 ? '<span class="badge badge-success">Có</span>' : '<span class="badge badge-warning">Không</span>';
            })
            ->editColumn('result', function ($cand) {
                return $cand->result == 1 ? '<span class="badge badge-success">Đạt</span>' : '<span class="badge badge-danger">Không đạt</span>';
            })
            ->addColumn('recruitment_name', function ($cand) {
                return $cand->recruitment && $cand->recruitment->position ? $cand->recruitment->position->name : 'N/A';
            })
            ->addColumn('interviewer_name', function ($cand) {
                return $cand->interviewer ? $cand->interviewer->name : 'N/A';
            })
            ->addColumn('action', function ($cand) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $cand->id . '" data-recruitment-id="' . $cand->recruitment_id . '" data-day="' . ($cand->day ? date('Y-m-d\TH:i', strtotime($cand->day)) : '') . '" data-name="' . htmlspecialchars($cand->name) . '" data-phone="' . htmlspecialchars($cand->phone) . '" data-birthday="' . $cand->birthday . '" data-interview="' . $cand->interview . '" data-user-id="' . $cand->user_id . '" data-result="' . $cand->result . '" data-day-work="' . ($cand->day_work ? date('Y-m-d\TH:i', strtotime($cand->day_work)) : '') . '" data-note="' . htmlspecialchars($cand->note) . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $cand->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['interview', 'result', 'action'])
            ->make(true);
    }

    public function storeCandidate(array $validated)
    {
        return ListRecruitment::create([
            'recruitment_id' => $validated['recruitment_id'] ?? null,
            'day' => $validated['day'] ?? null,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'birthday' => $validated['birthday'] ?? null,
            'interview' => $validated['interview'] ?? 0,
            'user_id' => $validated['user_id'] ?? null,
            'result' => $validated['result'] ?? 0,
            'day_work' => $validated['day_work'] ?? null,
            'note' => $validated['note'] ?? null,
        ]);
    }

    public function updateCandidate(array $validated, ListRecruitment $candidate)
    {
        return $candidate->update([
            'recruitment_id' => $validated['recruitment_id'] ?? null,
            'day' => $validated['day'] ?? null,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'birthday' => $validated['birthday'] ?? null,
            'interview' => $validated['interview'] ?? 0,
            'user_id' => $validated['user_id'] ?? null,
            'result' => $validated['result'] ?? 0,
            'day_work' => $validated['day_work'] ?? null,
            'note' => $validated['note'] ?? null,
        ]);
    }

    public function destroyCandidate(ListRecruitment $candidate)
    {
        return $candidate->delete();
    }

    public function getFacilitiesData(Request $request)
    {
        $facilities = Facility::with(['needUser', 'managerUser'])->select('facilities.*');

        return DataTables::of($facilities)
            ->addIndexColumn()
            ->addColumn('need_user_name', function ($fac) {
                return $fac->needUser ? $fac->needUser->name : '';
            })
            ->addColumn('manager_name', function ($fac) {
                return $fac->managerUser ? $fac->managerUser->name : '';
            })
            ->editColumn('day', function ($fac) {
                return $fac->day ? date('d-m-Y', strtotime($fac->day)) : '';
            })
            ->addColumn('action', function ($fac) {
                return '<div class="btn-group">
                            <button class="btn btn-xs btn-primary btn-edit" data-id="' . $fac->id . '" data-name="' . htmlspecialchars($fac->name) . '" data-number="' . $fac->number . '" data-description="' . htmlspecialchars($fac->description) . '" data-status="' . htmlspecialchars($fac->status) . '" data-position="' . htmlspecialchars($fac->position) . '" data-need-user-id="' . $fac->need_user_id . '" data-manager-user-id="' . $fac->manager_user_id . '" data-day="' . ($fac->day ? date('Y-m-d', strtotime($fac->day)) : '') . '" data-note="' . htmlspecialchars($fac->note) . '"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-xs btn-danger ml-1 btn-delete" data-id="' . $fac->id . '"><i class="fas fa-trash"></i></button>
                        </div>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function storeFacility(array $validated)
    {
        return Facility::create([
            'name' => $validated['name'],
            'number' => $validated['number'] ?? 0,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? null,
            'position' => $validated['position'] ?? null,
            'need_user_id' => $validated['need_user_id'] ?? null,
            'manager_user_id' => $validated['manager_user_id'] ?? null,
            'day' => $validated['day'] ?? null,
            'note' => $validated['note'] ?? null,
        ]);
    }

    public function updateFacility(array $validated, Facility $facility)
    {
        return $facility->update([
            'name' => $validated['name'],
            'number' => $validated['number'] ?? 0,
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? null,
            'position' => $validated['position'] ?? null,
            'need_user_id' => $validated['need_user_id'] ?? null,
            'manager_user_id' => $validated['manager_user_id'] ?? null,
            'day' => $validated['day'] ?? null,
            'note' => $validated['note'] ?? null,
        ]);
    }

    public function destroyFacility(Facility $facility)
    {
        return $facility->delete();
    }
}
