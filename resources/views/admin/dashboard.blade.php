@extends('layouts.app')

@section('title', 'TALAS - Reading Assessment Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-book-reader text-primary me-2"></i>Reading Assessment Dashboard
                </h2>
            </div>

            <!-- Reading Assessment Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                            <h4>{{ $totalAssessments }}</h4>
                            <p class="mb-0">Total Assessments</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-day fa-2x mb-2"></i>
                            <h4>{{ $todayAssessments }}</h4>
                            <p class="mb-0">Today's Assessments</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-week fa-2x mb-2"></i>
                            <h4>{{ $thisWeekAssessments }}</h4>
                            <p class="mb-0">This Week</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-chart-line fa-2x mb-2"></i>
                            <h4>{{ number_format($averageScore, 1) }}%</h4>
                            <p class="mb-0">Average Score</p>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Recent Assessments Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Recent Reading Assessments
                    </h5>
                </div>
                <div class="card-body">
                    @if($recentAssessments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Grade</th>
                                        <th>Assessment Type</th>
                                        <th>Score</th>
                                        <th>Level</th>
                                        <th>Date</th>
                                        <th>Assessor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentAssessments as $assessment)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-2">
                                                    {{ strtoupper(substr($assessment->student_name, 0, 1)) }}
                                                </div>
                                                {{ $assessment->student_name }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $assessment->grade_level }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ ucfirst($assessment->assessment_type) }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $assessment->score }}/{{ $assessment->max_score }}</strong>
                                            <br>
                                            <small class="text-muted">{{ number_format($assessment->percentage, 1) }}%</small>
                                        </td>
                                        <td>
                                            @if($assessment->level === 'advanced')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-star me-1"></i>Advanced
                                                </span>
                                            @elseif($assessment->level === 'intermediate')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-chart-line me-1"></i>Intermediate
                                                </span>
                                            @else
                                                <span class="badge bg-info">
                                                    <i class="fas fa-seedling me-1"></i>Beginner
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $assessment->assessment_date->format('M d, Y') }}</td>
                                        <td>
                                            <small>{{ $assessment->user->name }}</small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No assessments found</h5>
                            <p class="text-muted">Reading assessments will appear here once they are added to the system.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}
</style>
@endsection
