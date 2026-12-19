<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private DashboardService $dashboardService
    ) {}

    public function index(): View
    {
        $user = auth()->user();
        $statistics = $this->dashboardService->getStatistics(
            $user
        );

        return view('dashboard.index', compact('statistics'));
    }
}
