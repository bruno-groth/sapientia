<?php

namespace App\Http\Controllers;

use App\Services\ProgressService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProgressController extends Controller
{
    public function __construct(private readonly ProgressService $progressService)
    {
    }

    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('Progress/Index', [
            'domains'         => $this->progressService->detailedProgress($user),
            'overallProgress' => $this->progressService->overallProgress($user),
        ]);
    }
}
