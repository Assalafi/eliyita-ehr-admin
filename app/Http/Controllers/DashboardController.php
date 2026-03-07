<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Encounter;
use App\Models\Facility;
use App\Models\Drug;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the comprehensive EHR administration dashboard
     */
    public function index(Request $request)
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // Patient Statistics
        $totalPatients = Patient::count();
        $newPatientsThisMonth = Patient::where('created_at', '>=', $thisMonth)->count();
        $newPatientsLastMonth = Patient::whereBetween('created_at', [$lastMonth, $lastMonthEnd])->count();
        $malePatients = Patient::where('gender', 'Male')->count();
        $femalePatients = Patient::where('gender', 'Female')->count();

        // Encounter Statistics
        $totalEncounters = Encounter::count();
        $todayEncounters = Encounter::whereDate('created_at', $today)->count();
        $monthlyEncounters = Encounter::where('created_at', '>=', $thisMonth)->count();
        $completedEncounters = Encounter::where('status', 'Completed')->count();
        $activeEncounters = Encounter::whereNotIn('status', ['Completed', 'Cancelled'])->count();

        // Encounter status breakdown
        $encountersByStatus = Encounter::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Facility Statistics
        $totalFacilities = Facility::count();
        $activeFacilities = Facility::where('status', 'Active')->count();

        // Top facilities by encounters
        $topFacilities = Facility::select('facilities.*')
            ->withCount('encounters')
            ->orderBy('encounters_count', 'desc')
            ->take(10)
            ->get();

        // Staff/User Statistics
        $totalUsers = User::count();

        // Drug Statistics
        $totalDrugs = Drug::count();

        // Daily encounters for the last 14 days (chart data)
        $dailyEncounters = Encounter::where('created_at', '>=', Carbon::now()->subDays(14))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        // Recent encounters
        $recentEncounters = Encounter::with(['patient', 'facility'])
            ->latest()
            ->take(10)
            ->get();

        // Recently registered patients
        $recentPatients = Patient::with('facility')
            ->latest()
            ->take(10)
            ->get();

        // Patients per facility (top 10)
        $patientsByFacility = Facility::select('facilities.id', 'facilities.name')
            ->withCount('patients')
            ->orderBy('patients_count', 'desc')
            ->take(10)
            ->get();

        $page = 'admin.dashboard';
        return view('page', compact(
            'page',
            'totalPatients',
            'newPatientsThisMonth',
            'newPatientsLastMonth',
            'malePatients',
            'femalePatients',
            'totalEncounters',
            'todayEncounters',
            'monthlyEncounters',
            'completedEncounters',
            'activeEncounters',
            'encountersByStatus',
            'totalFacilities',
            'activeFacilities',
            'topFacilities',
            'totalUsers',
            'totalDrugs',
            'dailyEncounters',
            'recentEncounters',
            'recentPatients',
            'patientsByFacility'
        ));
    }
}
