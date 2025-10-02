<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        if ($user->role === 'teacher') {
            return $this->teacherDashboard();
        } elseif ($user->role === 'school_coordinator') {
            return $this->schoolCoordinatorDashboard();
        } elseif ($user->role === 'district_coordinator') {
            return $this->districtCoordinatorDashboard($request);
        } elseif ($user->role === 'division_coordinator') {
            return $this->divisionCoordinatorDashboard($request);
        } elseif ($user->role === 'clmd_coordinator') {
            return $this->clmdCoordinatorDashboard($request);
        } else {
            // Default fallback
            return redirect()->route('dashboard');
        }
    }
    
    private function teacherDashboard()
    {
        $teacher = auth()->user();
        
        // Get assessment statistics
        $totalAssessments = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)->count();
        
        // Get Pre-Test assessment statistics
        $preTestQuery = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('test_type', 'pre-test');
        $preTestIndependentCount = (clone $preTestQuery)->where('assessment_level', 'Independent')->count();
        $preTestInstructionalCount = (clone $preTestQuery)->where('assessment_level', 'Instructional')->count();
        $preTestFrustrationCount = (clone $preTestQuery)->where('assessment_level', 'Frustration')->count();
        
        // Get Post-Test assessment statistics
        $postTestQuery = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('test_type', 'post-test');
        $postTestIndependentCount = (clone $postTestQuery)->where('assessment_level', 'Independent')->count();
        $postTestInstructionalCount = (clone $postTestQuery)->where('assessment_level', 'Instructional')->count();
        $postTestFrustrationCount = (clone $postTestQuery)->where('assessment_level', 'Frustration')->count();
        
        // Keep original combined counts for backward compatibility
        $independentCount = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('assessment_level', 'Independent')->count();
        $instructionalCount = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('assessment_level', 'Instructional')->count();
        $frustrationCount = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('assessment_level', 'Frustration')->count();
        
        // Get reading level statistics
        $wordLevelCount = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('level', 'word')->count();
        $phraseLevelCount = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('level', 'phrase')->count();
        $sentenceLevelCount = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('level', 'sentence')->count();
        $paragraphLevelCount = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('level', 'paragraph')->count();
        
        // Get recent assessments (5 most recent)
        $recentAssessments = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->with(['student', 'library'])
            ->orderBy('completed_at', 'desc')
            ->take(5)
            ->get();
        
        // Get score patterns for predictive analysis
        $scorePatterns = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->whereNotNull('percentage')
            ->whereNotNull('completed_at')
            ->orderBy('completed_at', 'asc')
            ->get(['percentage', 'completed_at', 'assessment_level', 'reading_level'])
            ->groupBy(function($assessment) {
                return $assessment->completed_at ? $assessment->completed_at->format('Y-m') : 'unknown';
            });
        
        // Calculate monthly averages and trends
        $monthlyAverages = [];
        $monthlyLabels = [];
        $monthlyCounts = [];
        
        foreach($scorePatterns as $month => $assessments) {
            $monthlyAverages[] = round($assessments->avg('percentage'), 1);
            $monthlyLabels[] = date('M Y', strtotime($month . '-01'));
            $monthlyCounts[] = $assessments->count();
        }
        
        // Get performance trends by reading level
        $readingLevelTrends = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->whereNotNull('percentage')
            ->whereNotNull('completed_at')
            ->get()
            ->groupBy('level')
            ->map(function($assessments) {
                return [
                    'average' => round($assessments->avg('percentage'), 1),
                    'count' => $assessments->count(),
                    'trend' => $this->calculateTrend($assessments->sortBy('completed_at')->pluck('percentage')->toArray())
                ];
            });
        
        // Get assessment level distribution over time
        $levelDistribution = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->whereNotNull('assessment_level')
            ->get()
            ->groupBy('assessment_level')
            ->map(function($assessments) {
                return $assessments->count();
            });
        
        // Get class statistics
        $totalClasses = \App\Models\ClassRoom::where('teacher_id', $teacher->id)->count();
        $totalStudents = \App\Models\Student::whereHas('classRoom', function($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->count();
        
        // Calculate score improvement data
        $preTestAvgScore = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('test_type', 'pre-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        $postTestAvgScore = \App\Models\ReadingAssessment::where('teacher_id', $teacher->id)
            ->where('test_type', 'post-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        // Calculate improvement percentage
        $improvementPercentage = 0;
        if ($preTestAvgScore > 0) {
            $improvementPercentage = (($postTestAvgScore - $preTestAvgScore) / $preTestAvgScore) * 100;
        }
        
        return view('teacher.dashboard', compact(
            'totalAssessments', 'independentCount', 'instructionalCount', 'frustrationCount',
            'preTestIndependentCount', 'preTestInstructionalCount', 'preTestFrustrationCount',
            'postTestIndependentCount', 'postTestInstructionalCount', 'postTestFrustrationCount',
            'wordLevelCount', 'phraseLevelCount', 'sentenceLevelCount', 'paragraphLevelCount',
            'recentAssessments', 'totalClasses', 'totalStudents',
            'monthlyAverages', 'monthlyLabels', 'monthlyCounts', 'readingLevelTrends', 'levelDistribution',
            'preTestAvgScore', 'postTestAvgScore', 'improvementPercentage'
        ));
    }

    public function getLocationData(Request $request)
    {
        $data = [];
        
        if ($request->has('region_id')) {
            $region = \App\Models\Region::find($request->region_id);
            if ($region) {
                $data['divisions'] = $region->divisions()->active()->get(['id', 'name']);
            }
        } elseif ($request->has('division_id')) {
            $division = \App\Models\Division::find($request->division_id);
            if ($division) {
                $data['districts'] = $division->districts()->active()->get(['id', 'name']);
            }
        } elseif ($request->has('district_id')) {
            $district = \App\Models\District::find($request->district_id);
            if ($district) {
                $data['schools'] = $district->schools()->active()->get(['id', 'name']);
            }
        }

        return response()->json($data);
    }
    
    /**
     * Calculate trend direction from an array of values
     */
    private function calculateTrend($values)
    {
        if (count($values) < 2) {
            return 'stable';
        }
        
        $firstHalf = array_slice($values, 0, ceil(count($values) / 2));
        $secondHalf = array_slice($values, ceil(count($values) / 2));
        
        $firstAvg = array_sum($firstHalf) / count($firstHalf);
        $secondAvg = array_sum($secondHalf) / count($secondHalf);
        
        $difference = $secondAvg - $firstAvg;
        
        if ($difference > 5) {
            return 'improving';
        } elseif ($difference < -5) {
            return 'declining';
        } else {
            return 'stable';
        }
    }

    private function schoolCoordinatorDashboard()
    {
        $coordinator = auth()->user();
        
        // Get school-specific data
        $school = $coordinator->school;
        $totalTeachers = \App\Models\User::where('school_id', $coordinator->school_id)
            ->where('role', 'teacher')->count();
        $totalStudents = \App\Models\Student::where('school_id', $coordinator->school_id)->count();
        $totalClasses = \App\Models\Student::where('school_id', $coordinator->school_id)
            ->distinct('class_room_id')->count('class_room_id');
        
        // Base query for assessments
        $assessmentQuery = \App\Models\ReadingAssessment::whereHas('teacher', function($query) use ($coordinator) {
            $query->where('school_id', $coordinator->school_id);
        });
        
        $totalAssessments = $assessmentQuery->count();
        
        // Get Pre-Test assessment statistics
        $preTestQuery = (clone $assessmentQuery)->where('test_type', 'pre-test');
        $preTestIndependentCount = (clone $preTestQuery)->where('assessment_level', 'Independent')->count();
        $preTestInstructionalCount = (clone $preTestQuery)->where('assessment_level', 'Instructional')->count();
        $preTestFrustrationCount = (clone $preTestQuery)->where('assessment_level', 'Frustration')->count();
        
        // Get Post-Test assessment statistics
        $postTestQuery = (clone $assessmentQuery)->where('test_type', 'post-test');
        $postTestIndependentCount = (clone $postTestQuery)->where('assessment_level', 'Independent')->count();
        $postTestInstructionalCount = (clone $postTestQuery)->where('assessment_level', 'Instructional')->count();
        $postTestFrustrationCount = (clone $postTestQuery)->where('assessment_level', 'Frustration')->count();
        
        // Keep original combined counts for backward compatibility
        $independentCount = (clone $assessmentQuery)->where('assessment_level', 'Independent')->count();
        $instructionalCount = (clone $assessmentQuery)->where('assessment_level', 'Instructional')->count();
        $frustrationCount = (clone $assessmentQuery)->where('assessment_level', 'Frustration')->count();
        
        // Reading level statistics
        $wordLevelCount = (clone $assessmentQuery)->where('level', 'word')->count();
        $phraseLevelCount = (clone $assessmentQuery)->where('level', 'phrase')->count();
        $sentenceLevelCount = (clone $assessmentQuery)->where('level', 'sentence')->count();
        $paragraphLevelCount = (clone $assessmentQuery)->where('level', 'paragraph')->count();
        
        // Monthly trends data
        $monthlyData = $this->getMonthlyTrendsData($assessmentQuery);
        
        // Reading level trends
        $readingLevelTrends = $this->getReadingLevelTrends($assessmentQuery);
        
        // Recent assessments (5 most recent)
        $recentAssessments = (clone $assessmentQuery)
            ->with(['library', 'teacher'])
            ->orderBy('completed_at', 'desc')
            ->take(5)
            ->get();
        
        // Calculate score improvement data
        $preTestAvgScore = (clone $assessmentQuery)
            ->where('test_type', 'pre-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        $postTestAvgScore = (clone $assessmentQuery)
            ->where('test_type', 'post-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        // Calculate improvement percentage
        $improvementPercentage = 0;
        if ($preTestAvgScore > 0) {
            $improvementPercentage = (($postTestAvgScore - $preTestAvgScore) / $preTestAvgScore) * 100;
        }
        
        return view('coordinators.school-dashboard', compact(
            'school', 'totalTeachers', 'totalStudents', 'totalClasses', 'totalAssessments',
            'independentCount', 'instructionalCount', 'frustrationCount',
            'preTestIndependentCount', 'preTestInstructionalCount', 'preTestFrustrationCount',
            'postTestIndependentCount', 'postTestInstructionalCount', 'postTestFrustrationCount',
            'wordLevelCount', 'phraseLevelCount', 'sentenceLevelCount', 'paragraphLevelCount',
            'monthlyData', 'readingLevelTrends', 'recentAssessments',
            'preTestAvgScore', 'postTestAvgScore', 'improvementPercentage'
        ));
    }

    private function districtCoordinatorDashboard(Request $request = null)
    {
        $coordinator = auth()->user();
        
        // Get filter parameters
        $selectedSchoolId = $request ? $request->get('school_id') : null;
        
        // Get district-specific data
        $district = $coordinator->district;
        $schools = \App\Models\School::where('district_id', $coordinator->district_id)->get();
        
        // Build query based on filters
        $teacherQuery = \App\Models\User::where('district_id', $coordinator->district_id)->where('role', 'teacher');
        $studentQuery = \App\Models\Student::whereIn('school_id', $schools->pluck('id'));
        $assessmentQuery = \App\Models\ReadingAssessment::whereHas('teacher', function($query) use ($coordinator, $selectedSchoolId) {
            $query->where('district_id', $coordinator->district_id);
            if ($selectedSchoolId) {
                $query->where('school_id', $selectedSchoolId);
            }
        });
        
        // Apply school filter if selected
        if ($selectedSchoolId) {
            $teacherQuery->where('school_id', $selectedSchoolId);
            $studentQuery->where('school_id', $selectedSchoolId);
        }
        
        $totalTeachers = $teacherQuery->count();
        $totalStudents = $studentQuery->count();
        $totalClasses = \App\Models\Student::whereIn('school_id', $schools->pluck('id'))
            ->distinct('class_room_id')->count('class_room_id');
        $totalAssessments = $assessmentQuery->count();
        
        // Get Pre-Test assessment statistics
        $preTestQuery = (clone $assessmentQuery)->where('test_type', 'pre-test');
        $preTestIndependentCount = (clone $preTestQuery)->where('assessment_level', 'Independent')->count();
        $preTestInstructionalCount = (clone $preTestQuery)->where('assessment_level', 'Instructional')->count();
        $preTestFrustrationCount = (clone $preTestQuery)->where('assessment_level', 'Frustration')->count();
        
        // Get Post-Test assessment statistics
        $postTestQuery = (clone $assessmentQuery)->where('test_type', 'post-test');
        $postTestIndependentCount = (clone $postTestQuery)->where('assessment_level', 'Independent')->count();
        $postTestInstructionalCount = (clone $postTestQuery)->where('assessment_level', 'Instructional')->count();
        $postTestFrustrationCount = (clone $postTestQuery)->where('assessment_level', 'Frustration')->count();
        
        // Keep original combined counts for backward compatibility
        $independentCount = (clone $assessmentQuery)->where('assessment_level', 'Independent')->count();
        $instructionalCount = (clone $assessmentQuery)->where('assessment_level', 'Instructional')->count();
        $frustrationCount = (clone $assessmentQuery)->where('assessment_level', 'Frustration')->count();
        
        // Reading level statistics
        $wordLevelCount = (clone $assessmentQuery)->where('level', 'word')->count();
        $phraseLevelCount = (clone $assessmentQuery)->where('level', 'phrase')->count();
        $sentenceLevelCount = (clone $assessmentQuery)->where('level', 'sentence')->count();
        $paragraphLevelCount = (clone $assessmentQuery)->where('level', 'paragraph')->count();
        
        // Monthly trends data
        $monthlyData = $this->getMonthlyTrendsData($assessmentQuery);
        
        // Reading level trends
        $readingLevelTrends = $this->getReadingLevelTrends($assessmentQuery);
        
        // Recent assessments (5 most recent)
        $recentAssessments = (clone $assessmentQuery)
            ->with(['library', 'teacher'])
            ->orderBy('completed_at', 'desc')
            ->take(5)
            ->get();
        
        // Calculate score improvement data
        $preTestAvgScore = (clone $assessmentQuery)
            ->where('test_type', 'pre-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        $postTestAvgScore = (clone $assessmentQuery)
            ->where('test_type', 'post-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        // Calculate improvement percentage
        $improvementPercentage = 0;
        if ($preTestAvgScore > 0) {
            $improvementPercentage = (($postTestAvgScore - $preTestAvgScore) / $preTestAvgScore) * 100;
        }
        
        // Calculate Grade 11 and Grade 12 specific data
        $grade11Data = $this->getGradeSpecificData($assessmentQuery, '11');
        $grade12Data = $this->getGradeSpecificData($assessmentQuery, '12');
        $overallData = [
            'preTestAvg' => round($preTestAvgScore, 2),
            'postTestAvg' => round($postTestAvgScore, 2),
            'improvement' => round($improvementPercentage, 2)
        ];
        
        return view('coordinators.district-dashboard', compact(
            'district', 'schools', 'totalTeachers', 'totalStudents', 'totalClasses', 'totalAssessments',
            'independentCount', 'instructionalCount', 'frustrationCount', 'selectedSchoolId',
            'preTestIndependentCount', 'preTestInstructionalCount', 'preTestFrustrationCount',
            'postTestIndependentCount', 'postTestInstructionalCount', 'postTestFrustrationCount',
            'wordLevelCount', 'phraseLevelCount', 'sentenceLevelCount', 'paragraphLevelCount',
            'monthlyData', 'readingLevelTrends', 'recentAssessments',
            'preTestAvgScore', 'postTestAvgScore', 'improvementPercentage',
            'grade11Data', 'grade12Data', 'overallData'
        ));
    }

    private function divisionCoordinatorDashboard(Request $request = null)
    {
        $coordinator = auth()->user();
        
        // Get filter parameters
        $selectedDistrictId = $request ? $request->get('district_id') : null;
        $selectedSchoolId = $request ? $request->get('school_id') : null;
        
        // Get division-specific data
        $division = $coordinator->division;
        $districts = \App\Models\District::where('division_id', $coordinator->division_id)->get();
        $schools = \App\Models\School::whereIn('district_id', $districts->pluck('id'))->get();
        
        // Build query based on filters
        $teacherQuery = \App\Models\User::where('division_id', $coordinator->division_id)->where('role', 'teacher');
        $studentQuery = \App\Models\Student::whereIn('school_id', $schools->pluck('id'));
        $assessmentQuery = \App\Models\ReadingAssessment::whereHas('teacher', function($query) use ($coordinator, $selectedDistrictId, $selectedSchoolId) {
            $query->where('division_id', $coordinator->division_id);
            if ($selectedDistrictId) {
                $query->where('district_id', $selectedDistrictId);
            }
            if ($selectedSchoolId) {
                $query->where('school_id', $selectedSchoolId);
            }
        });
        
        // Apply filters
        if ($selectedDistrictId) {
            $teacherQuery->where('district_id', $selectedDistrictId);
            $studentQuery->whereHas('school', function($query) use ($selectedDistrictId) {
                $query->where('district_id', $selectedDistrictId);
            });
        }
        
        if ($selectedSchoolId) {
            $teacherQuery->where('school_id', $selectedSchoolId);
            $studentQuery->where('school_id', $selectedSchoolId);
        }
        
        $totalTeachers = $teacherQuery->count();
        $totalStudents = $studentQuery->count();
        $totalClasses = \App\Models\Student::whereIn('school_id', $schools->pluck('id'))
            ->distinct('class_room_id')->count('class_room_id');
        $totalAssessments = $assessmentQuery->count();
        
        // Get Pre-Test assessment statistics
        $preTestQuery = (clone $assessmentQuery)->where('test_type', 'pre-test');
        $preTestIndependentCount = (clone $preTestQuery)->where('assessment_level', 'Independent')->count();
        $preTestInstructionalCount = (clone $preTestQuery)->where('assessment_level', 'Instructional')->count();
        $preTestFrustrationCount = (clone $preTestQuery)->where('assessment_level', 'Frustration')->count();
        
        // Get Post-Test assessment statistics
        $postTestQuery = (clone $assessmentQuery)->where('test_type', 'post-test');
        $postTestIndependentCount = (clone $postTestQuery)->where('assessment_level', 'Independent')->count();
        $postTestInstructionalCount = (clone $postTestQuery)->where('assessment_level', 'Instructional')->count();
        $postTestFrustrationCount = (clone $postTestQuery)->where('assessment_level', 'Frustration')->count();
        
        // Keep original combined counts for backward compatibility
        $independentCount = (clone $assessmentQuery)->where('assessment_level', 'Independent')->count();
        $instructionalCount = (clone $assessmentQuery)->where('assessment_level', 'Instructional')->count();
        $frustrationCount = (clone $assessmentQuery)->where('assessment_level', 'Frustration')->count();
        
        // Reading level statistics
        $wordLevelCount = (clone $assessmentQuery)->where('level', 'word')->count();
        $phraseLevelCount = (clone $assessmentQuery)->where('level', 'phrase')->count();
        $sentenceLevelCount = (clone $assessmentQuery)->where('level', 'sentence')->count();
        $paragraphLevelCount = (clone $assessmentQuery)->where('level', 'paragraph')->count();
        
        // Monthly trends data
        $monthlyData = $this->getMonthlyTrendsData($assessmentQuery);
        
        // Reading level trends
        $readingLevelTrends = $this->getReadingLevelTrends($assessmentQuery);
        
        // Recent assessments (5 most recent)
        $recentAssessments = (clone $assessmentQuery)
            ->with(['library', 'teacher'])
            ->orderBy('completed_at', 'desc')
            ->take(5)
            ->get();
        
        // Calculate score improvement data
        $preTestAvgScore = (clone $assessmentQuery)
            ->where('test_type', 'pre-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        $postTestAvgScore = (clone $assessmentQuery)
            ->where('test_type', 'post-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        // Calculate improvement percentage
        $improvementPercentage = 0;
        if ($preTestAvgScore > 0) {
            $improvementPercentage = (($postTestAvgScore - $preTestAvgScore) / $preTestAvgScore) * 100;
        }
        
        // Calculate Grade 11 and Grade 12 specific data
        $grade11Data = $this->getGradeSpecificData($assessmentQuery, '11');
        $grade12Data = $this->getGradeSpecificData($assessmentQuery, '12');
        $overallData = [
            'preTestAvg' => round($preTestAvgScore, 2),
            'postTestAvg' => round($postTestAvgScore, 2),
            'improvement' => round($improvementPercentage, 2)
        ];
        
        return view('coordinators.division-dashboard', compact(
            'division', 'districts', 'schools', 'totalTeachers', 'totalStudents', 'totalClasses', 'totalAssessments',
            'independentCount', 'instructionalCount', 'frustrationCount', 'selectedDistrictId', 'selectedSchoolId',
            'preTestIndependentCount', 'preTestInstructionalCount', 'preTestFrustrationCount',
            'postTestIndependentCount', 'postTestInstructionalCount', 'postTestFrustrationCount',
            'wordLevelCount', 'phraseLevelCount', 'sentenceLevelCount', 'paragraphLevelCount',
            'monthlyData', 'readingLevelTrends', 'recentAssessments',
            'preTestAvgScore', 'postTestAvgScore', 'improvementPercentage',
            'grade11Data', 'grade12Data', 'overallData'
        ));
    }

    private function clmdCoordinatorDashboard(Request $request = null)
    {
        $coordinator = auth()->user();
        
        // Get filter parameters
        $selectedDivisionId = $request ? $request->get('division_id') : null;
        $selectedDistrictId = $request ? $request->get('district_id') : null;
        $selectedSchoolId = $request ? $request->get('school_id') : null;
        
        // Get Region 1 data only
        $regions = \App\Models\Region::where('id', 1)->get();
        $divisions = \App\Models\Division::where('region_id', 1)->get();
        $districts = \App\Models\District::whereHas('division', function($query) {
            $query->where('region_id', 1);
        })->get();
        $schools = \App\Models\School::whereHas('district.division', function($query) {
            $query->where('region_id', 1);
        })->get();
        
        // Build query based on filters (Region 1 only)
        $teacherQuery = \App\Models\User::where('role', 'teacher')
            ->whereHas('division', function($query) {
                $query->where('region_id', 1);
            });
        $studentQuery = \App\Models\Student::whereHas('school.district.division', function($query) {
            $query->where('region_id', 1);
        });
        $assessmentQuery = \App\Models\ReadingAssessment::whereHas('teacher.division', function($query) {
            $query->where('region_id', 1);
        });
        
        // Apply filters
        if ($selectedDivisionId) {
            $teacherQuery->where('division_id', $selectedDivisionId);
            $studentQuery->whereHas('school.district', function($query) use ($selectedDivisionId) {
                $query->where('division_id', $selectedDivisionId);
            });
            $assessmentQuery->whereHas('teacher', function($query) use ($selectedDivisionId) {
                $query->where('division_id', $selectedDivisionId);
            });
        }
        
        if ($selectedDistrictId) {
            $teacherQuery->where('district_id', $selectedDistrictId);
            $studentQuery->whereHas('school', function($query) use ($selectedDistrictId) {
                $query->where('district_id', $selectedDistrictId);
            });
            $assessmentQuery->whereHas('teacher', function($query) use ($selectedDistrictId) {
                $query->where('district_id', $selectedDistrictId);
            });
        }
        
        if ($selectedSchoolId) {
            $teacherQuery->where('school_id', $selectedSchoolId);
            $studentQuery->where('school_id', $selectedSchoolId);
            $assessmentQuery->whereHas('teacher', function($query) use ($selectedSchoolId) {
                $query->where('school_id', $selectedSchoolId);
            });
        }
        
        $totalTeachers = $teacherQuery->count();
        $totalStudents = $studentQuery->count();
        $totalClasses = \App\Models\Student::whereIn('school_id', $schools->pluck('id'))
            ->distinct('class_room_id')->count('class_room_id');
        $totalAssessments = $assessmentQuery->count();
        
        // Get Pre-Test assessment statistics
        $preTestQuery = (clone $assessmentQuery)->where('test_type', 'pre-test');
        $preTestIndependentCount = (clone $preTestQuery)->where('assessment_level', 'Independent')->count();
        $preTestInstructionalCount = (clone $preTestQuery)->where('assessment_level', 'Instructional')->count();
        $preTestFrustrationCount = (clone $preTestQuery)->where('assessment_level', 'Frustration')->count();
        
        // Get Post-Test assessment statistics
        $postTestQuery = (clone $assessmentQuery)->where('test_type', 'post-test');
        $postTestIndependentCount = (clone $postTestQuery)->where('assessment_level', 'Independent')->count();
        $postTestInstructionalCount = (clone $postTestQuery)->where('assessment_level', 'Instructional')->count();
        $postTestFrustrationCount = (clone $postTestQuery)->where('assessment_level', 'Frustration')->count();
        
        // Keep original combined counts for backward compatibility
        $independentCount = (clone $assessmentQuery)->where('assessment_level', 'Independent')->count();
        $instructionalCount = (clone $assessmentQuery)->where('assessment_level', 'Instructional')->count();
        $frustrationCount = (clone $assessmentQuery)->where('assessment_level', 'Frustration')->count();
        
        // Reading level statistics
        $wordLevelCount = (clone $assessmentQuery)->where('level', 'word')->count();
        $phraseLevelCount = (clone $assessmentQuery)->where('level', 'phrase')->count();
        $sentenceLevelCount = (clone $assessmentQuery)->where('level', 'sentence')->count();
        $paragraphLevelCount = (clone $assessmentQuery)->where('level', 'paragraph')->count();
        
        // Monthly trends data
        $monthlyData = $this->getMonthlyTrendsData($assessmentQuery);
        
        // Reading level trends
        $readingLevelTrends = $this->getReadingLevelTrends($assessmentQuery);
        
        // Recent assessments (5 most recent)
        $recentAssessments = (clone $assessmentQuery)
            ->with(['library', 'teacher'])
            ->orderBy('completed_at', 'desc')
            ->take(5)
            ->get();
        
        // Calculate score improvement data
        $preTestAvgScore = (clone $assessmentQuery)
            ->where('test_type', 'pre-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        $postTestAvgScore = (clone $assessmentQuery)
            ->where('test_type', 'post-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        // Calculate improvement percentage
        $improvementPercentage = 0;
        if ($preTestAvgScore > 0) {
            $improvementPercentage = (($postTestAvgScore - $preTestAvgScore) / $preTestAvgScore) * 100;
        }
        
        // Calculate Grade 11 and Grade 12 specific data
        $grade11Data = $this->getGradeSpecificData($assessmentQuery, '11');
        $grade12Data = $this->getGradeSpecificData($assessmentQuery, '12');
        $overallData = [
            'preTestAvg' => round($preTestAvgScore, 2),
            'postTestAvg' => round($postTestAvgScore, 2),
            'improvement' => round($improvementPercentage, 2)
        ];
        
        return view('coordinators.clmd-dashboard', compact(
            'regions', 'divisions', 'districts', 'schools', 'totalTeachers', 'totalStudents', 'totalClasses', 'totalAssessments',
            'independentCount', 'instructionalCount', 'frustrationCount', 'selectedDivisionId', 'selectedDistrictId', 'selectedSchoolId',
            'preTestIndependentCount', 'preTestInstructionalCount', 'preTestFrustrationCount',
            'postTestIndependentCount', 'postTestInstructionalCount', 'postTestFrustrationCount',
            'wordLevelCount', 'phraseLevelCount', 'sentenceLevelCount', 'paragraphLevelCount',
            'monthlyData', 'readingLevelTrends', 'recentAssessments',
            'preTestAvgScore', 'postTestAvgScore', 'improvementPercentage',
            'grade11Data', 'grade12Data', 'overallData'
        ));
    }

    public function locationData(Request $request)
    {
        $data = [];
        
        if ($request->has('region_id')) {
            // Only return Region 1 divisions
            $data['divisions'] = \App\Models\Division::where('region_id', 1)
                ->select('id', 'name')
                ->get();
        }
        
        if ($request->has('division_id')) {
            // Only return districts from Region 1
            $data['districts'] = \App\Models\District::where('division_id', $request->division_id)
                ->whereHas('division', function($query) {
                    $query->where('region_id', 1);
                })
                ->select('id', 'name')
                ->get();
        }
        
        if ($request->has('district_id')) {
            // Only return schools from Region 1
            $data['schools'] = \App\Models\School::where('district_id', $request->district_id)
                ->whereHas('district.division', function($query) {
                    $query->where('region_id', 1);
                })
                ->select('id', 'name')
                ->get();
        }
        
        return response()->json($data);
    }

    private function getMonthlyTrendsData($assessmentQuery)
    {
        $monthlyData = (clone $assessmentQuery)
            ->selectRaw('DATE_FORMAT(completed_at, "%Y-%m") as month, AVG(percentage) as avg_score')
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyLabels = [];
        $monthlyAverages = [];

        foreach ($monthlyData as $data) {
            $monthlyLabels[] = date('M Y', strtotime($data->month . '-01'));
            $monthlyAverages[] = round($data->avg_score, 1);
        }

        return [
            'labels' => $monthlyLabels,
            'averages' => $monthlyAverages
        ];
    }

    private function getReadingLevelTrends($assessmentQuery)
    {
        $levels = ['word', 'phrase', 'sentence', 'paragraph'];
        $trends = [];

        foreach ($levels as $level) {
            $levelData = (clone $assessmentQuery)
                ->where('level', $level)
                ->selectRaw('AVG(percentage) as avg_score, COUNT(*) as count')
                ->first();

            $trends[$level] = [
                'average' => $levelData ? round($levelData->avg_score, 1) : 0,
                'count' => $levelData ? $levelData->count : 0,
                'trend' => 'stable' // Simplified for now
            ];
        }

        return $trends;
    }

    private function getGradeSpecificData($assessmentQuery, $gradeLevel)
    {
        $gradeQuery = (clone $assessmentQuery)->where('grade_level', $gradeLevel);
        
        // Get Pre-Test average score
        $preTestAvg = (clone $gradeQuery)
            ->where('test_type', 'pre-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        // Get Post-Test average score
        $postTestAvg = (clone $gradeQuery)
            ->where('test_type', 'post-test')
            ->whereNotNull('score')
            ->avg('score') ?? 0;
        
        // Calculate improvement percentage
        $improvement = 0;
        if ($preTestAvg > 0) {
            $improvement = (($postTestAvg - $preTestAvg) / $preTestAvg) * 100;
        }
        
        return [
            'preTestAvg' => round($preTestAvg, 2),
            'postTestAvg' => round($postTestAvg, 2),
            'improvement' => round($improvement, 2)
        ];
    }
}
