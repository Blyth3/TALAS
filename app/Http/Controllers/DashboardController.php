<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ReadingAssessment;

class DashboardController extends Controller
{
    /**
     * Display the reading assessment dashboard.
     */
    public function index()
    {
        // Reading Assessment Statistics
        $totalAssessments = ReadingAssessment::count();
        $todayAssessments = ReadingAssessment::whereDate('assessment_date', today())->count();
        $thisWeekAssessments = ReadingAssessment::whereBetween('assessment_date', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $averageScore = ReadingAssessment::avg('percentage') ?? 0;
        
        // Assessment types breakdown
        $assessmentTypes = ReadingAssessment::selectRaw('assessment_type, COUNT(*) as count')
            ->groupBy('assessment_type')
            ->get();
        
        // Performance levels
        $performanceLevels = ReadingAssessment::selectRaw('level, COUNT(*) as count')
            ->groupBy('level')
            ->get();
        
        // Recent assessments
        $recentAssessments = ReadingAssessment::with('user')
            ->orderBy('assessment_date', 'desc')
            ->take(10)
            ->get();
        
        // Grade level distribution
        $gradeDistribution = ReadingAssessment::selectRaw('grade_level, COUNT(*) as count')
            ->groupBy('grade_level')
            ->orderBy('grade_level')
            ->get();

        return view('admin.dashboard', compact(
            'totalAssessments',
            'todayAssessments',
            'thisWeekAssessments',
            'averageScore',
            'assessmentTypes',
            'performanceLevels',
            'recentAssessments',
            'gradeDistribution'
        ));
    }
}
