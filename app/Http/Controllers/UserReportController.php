<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserReportRequest;
use App\Models\User;
use App\Repositories\UserReportRepository;
use Illuminate\Http\Request;
use Nette\Utils\Json;
use Symfony\Component\HttpFoundation\JsonResponse;

class UserReportController extends Controller
{
    protected UserReportRepository $reportRepository;
    public function __construct(UserReportRepository $reportRepository)
    {
        $this->reportRepository = $reportRepository;
    }   

    public function __invoke(UserReportRequest $request)
    {
        $validated = $request->validated();
        $month = $validated['month'];
        $perPage = $validated['per_page'] ?? 15;


        $reportStats = $this->reportRepository->getUserReportStats($month, $perPage);

        return response()->json([
            'month' => $month,
            'data' => $reportStats,
            'pagination' => [
                'per_page' => $perPage,
                'current_page' => $reportStats->currentPage(),
                'last_page' => $reportStats->lastPage(),
                'total' => $reportStats->total(),
            ],
        ]);


    }
}
