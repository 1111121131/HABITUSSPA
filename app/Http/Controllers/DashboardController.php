<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $consultations = Consultation::with(['services', 'latestReply'])
            ->withCount('replies')
            ->latest()
            ->paginate(10);

        return view('dashboard.index', compact('consultations'));
    }
}
