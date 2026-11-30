<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Client;
use App\Models\ClientSession;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Constructor - Apply authorization middleware
     */
    public function __construct()
    {
        $this->middleware(['auth', 'can:access-dashboard']);
    }

    /**
     * Display main dashboard page
     * صفحة Dashboard الرئيسية
     * Data is now handled by Livewire components (LiveDashboardStats, LiveClientsTable)
     */
    public function index()
    {
        return view('admin.dashboard.index');
    }
}
