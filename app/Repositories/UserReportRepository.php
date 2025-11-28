<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\LoginLog;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class UserReportRepository
{
    public function getUserReportStats(string $month, int $perPage = 15): LengthAwarePaginator
    {
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

        $query = User::select(
            'users.id',
            'users.name',
            'users.email',
            DB::raw('COUNT(login_logs.id) as login_count'),
            DB::raw('MAX(login_logs.created_at) as last_login')
        )
        ->leftJoin('login_logs', function ($join) use ($startDate, $endDate){
            $join->on('users.id', '=', 'login_logs.user_id')
                    ->whereBetween('login_logs.created_at', [$startDate, $endDate]);
        })
        ->groupBy('users.id', 'users.name', 'users.email')
        ->orderByDesc('login_count');

        return $query->paginate($perPage);
    }
}