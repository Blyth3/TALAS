@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chart-bar text-primary me-2"></i>Assessment Results
        </h2>
        <a href="{{ route('teacher.materials') }}" class="btn btn-outline-primary btn-custom">
            <i class="fas fa-book-open me-2"></i>View Materials
        </a>
    </div>

    @if($assessments->count() > 0)
        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                        <h4>{{ $assessments->total() }}</h4>
                        <p class="mb-0">Total Assessments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-star fa-2x mb-2"></i>
                        <h4>{{ $assessments->where('level', 'advanced')->count() }}</h4>
                        <p class="mb-0">Advanced Level</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-2x mb-2"></i>
                        <h4>{{ $assessments->where('level', 'intermediate')->count() }}</h4>
                        <p class="mb-0">Intermediate Level</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-seedling fa-2x mb-2"></i>
                        <h4>{{ $assessments->where('level', 'beginner')->count() }}</h4>
                        <p class="mb-0">Beginner Level</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Student</th>
                            <th>Grade</th>
                            <th>Assessment Type</th>
                            <th>Score</th>
                            <th>Percentage</th>
                            <th>Level</th>
                            <th>Date</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assessments as $assessment)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-2">
                                        {{ strtoupper(substr($assessment->student_name, 0, 1)) }}
                                    </div>
                                    <strong>{{ $assessment->student_name }}</strong>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">Grade {{ $assessment->grade_level }}</span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst($assessment->assessment_type) }}</span>
                            </td>
                            <td>
                                <strong>{{ $assessment->score }}/{{ $assessment->max_score }}</strong>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress me-2" style="width: 60px; height: 20px;">
                                        <div class="progress-bar 
                                            @if($assessment->percentage >= 80) bg-success
                                            @elseif($assessment->percentage >= 60) bg-warning
                                            @else bg-danger
                                            @endif" 
                                            style="width: {{ $assessment->percentage }}%">
                                        </div>
                                    </div>
                                    <span class="fw-bold">{{ number_format($assessment->percentage, 1) }}%</span>
                                </div>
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
                            <td>
                                <small>{{ $assessment->assessment_date->format('M d, Y') }}</small>
                                <br>
                                <small class="text-muted">{{ $assessment->assessment_date->format('h:i A') }}</small>
                            </td>
                            <td>
                                @if($assessment->notes)
                                    <small class="text-muted">{{ $assessment->notes }}</small>
                                @else
                                    <small class="text-muted">-</small>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $assessments->links() }}
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No Assessment Results Found</h4>
            <p class="text-muted">Assessment results will appear here once students complete reading assessments.</p>
            <a href="{{ route('teacher.materials') }}" class="btn btn-primary btn-custom">
                <i class="fas fa-book-open me-2"></i>View Reading Materials
            </a>
        </div>
    @endif
</div>

<style>
.avatar-circle {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 14px;
}

.progress {
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    transition: width 0.6s ease;
}
</style>
@endsection
