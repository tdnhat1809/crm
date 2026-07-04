<?php

namespace App\Repositories\Interfaces;

use App\Models\Recruitment;
use App\Models\ListRecruitment;
use App\Models\Facility;
use Illuminate\Http\Request;

interface HRRepositoryInterface
{
    public function getTimesheetsData(Request $request);
    public function storeTimesheet(array $validated);

    public function getRecruitmentsData(Request $request);
    public function storeRecruitment(array $validated);
    public function updateRecruitment(array $validated, Recruitment $recruitment);
    public function destroyRecruitment(Recruitment $recruitment);

    public function getCandidatesData(Request $request);
    public function storeCandidate(array $validated);
    public function updateCandidate(array $validated, ListRecruitment $candidate);
    public function destroyCandidate(ListRecruitment $candidate);

    public function getFacilitiesData(Request $request);
    public function storeFacility(array $validated);
    public function updateFacility(array $validated, Facility $facility);
    public function destroyFacility(Facility $facility);
}
