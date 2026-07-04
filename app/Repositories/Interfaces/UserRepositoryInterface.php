<?php


namespace App\Repositories\Interfaces;

use Illuminate\Http\Request;
use App\Models\User;

interface UserRepositoryInterface
{
    public function getFilters(): array;
    public function getUsersData(Request $request);
    public function formOptions(): array;
    public function store(array $validated): User;
    public function update(array $validated, User $user): bool;
    public function destroy(User $user): bool;
}