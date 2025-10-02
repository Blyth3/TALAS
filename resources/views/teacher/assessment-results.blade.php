@extends('layouts.app')

@section('title', 'Assessment Results - ' . $assessment->library->title)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chart-line text-primary me-2"></i>Assessment Results
        </h2>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('teacher.materials') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Materials
            </a>
            <a href="{{ route('teacher.results') }}" class="btn btn-outline-primary">
                <i class="fas fa-list me-2"></i>All Results
            </a>
        </div>
    </div>

    <!-- Assessment Summary -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Assessment Summary
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Student</h6>
                            <p class="mb-0"><strong>{{ $assessment->student->full_name }}</strong></p>
                            <small class="text-muted">ID: {{ $assessment->student->student_id }}</small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Material</h6>
                            <p class="mb-0"><strong>{{ $assessment->library->title }}</strong></p>
                            <small class="text-muted">{{ ucfirst($assessment->library->test_type) }}</small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Reading Level</h6>
                            <p class="mb-0">
                                <span class="badge bg-info text-capitalize">{{ $assessment->level ?? 'N/A' }}</span>
                            </p>
                            <small class="text-muted">Evaluated Level</small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Assessment Level</h6>
                            <p class="mb-0">
                                @if($assessment->assessment_level === 'Independent')
                                    <span class="badge bg-success">Independent</span>
                                @elseif($assessment->assessment_level === 'Instructional')
                                    <span class="badge bg-warning">Instructional</span>
                                @else
                                    <span class="badge bg-danger">Frustration</span>
                                @endif
                            </p>
                            <small class="text-muted">Final Assessment</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Score Details -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Score Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center">
                                <h3 class="text-primary mb-0">{{ $assessment->score ?? 0 }}</h3>
                                <p class="text-muted mb-0">Correct Answers</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h3 class="text-info mb-0">{{ $assessment->max_score ?? 0 }}</h3>
                                <p class="text-muted mb-0">Total Questions</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h3 class="text-success mb-0">{{ number_format($assessment->percentage ?? 0, 1) }}%</h3>
                                <p class="text-muted mb-0">Percentage</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Overall Performance</span>
                            <span class="text-muted">{{ number_format($assessment->percentage ?? 0, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar 
                                @if($assessment->assessment_level === 'Independent') bg-success
                                @elseif($assessment->assessment_level === 'Instructional') bg-warning
                                @else bg-danger
                                @endif" 
                                role="progressbar" 
                                style="width: {{ $assessment->percentage ?? 0 }}%"
                                aria-valuenow="{{ $assessment->percentage ?? 0 }}" 
                                aria-valuemin="0" 
                                aria-valuemax="100">
                                {{ number_format($assessment->percentage ?? 0, 1) }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Assessment Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-muted mb-1">Assessment Date</h6>
                        <p class="mb-0"><strong>{{ $assessment->completed_at ? $assessment->completed_at->format('M d, Y H:i') : 'N/A' }}</strong></p>
                    </div>
                    <div class="mb-3">
                        <h6 class="text-muted mb-1">Teacher</h6>
                        <p class="mb-0"><strong>{{ $assessment->teacher->name ?? 'N/A' }}</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assessment Level Explanation -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Assessment Level Explanation
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center p-3 border rounded {{ $assessment->assessment_level === 'Independent' ? 'bg-light-success' : '' }}">
                                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                <h6 class="text-success">Independent</h6>
                                <p class="small text-muted mb-0">8-10 score (Grade Ready)</p>
                                <p class="small mb-0">Student can read and comprehend independently at grade level.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 border rounded {{ $assessment->assessment_level === 'Instructional' ? 'bg-light-warning' : '' }}">
                                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                                <h6 class="text-warning">Instructional</h6>
                                <p class="small text-muted mb-0">5-7 score (Needs Intervention)</p>
                                <p class="small mb-0">Student needs teacher support and intervention strategies.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 border rounded {{ $assessment->assessment_level === 'Frustration' ? 'bg-light-danger' : '' }}">
                                <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                                <h6 class="text-danger">Frustration</h6>
                                <p class="small text-muted mb-0">1-4 score (Needs Remediation)</p>
                                <p class="small mb-0">Student requires intensive remediation and support.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Evaluation Notes -->
    @if($assessment->evaluation_notes)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-sticky-note me-2"></i>Evaluation Notes
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $assessment->evaluation_notes }}</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Recommendations -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-lightbulb me-2"></i>Recommendations
                    </h5>
                </div>
                <div class="card-body">
                    @if($assessment->assessment_level === 'Independent')
                        <div class="alert alert-success">
                            <h6><i class="fas fa-check-circle me-2"></i>Excellent Performance!</h6>
                            <ul class="mb-0">
                                <li>Student is reading at grade level independently</li>
                                <li>Continue with current reading materials and strategies</li>
                                <li>Consider introducing more challenging texts</li>
                                <li>Encourage independent reading and exploration</li>
                            </ul>
                        </div>
                    @elseif($assessment->assessment_level === 'Instructional')
                        <div class="alert alert-warning">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Needs Intervention</h6>
                            <ul class="mb-0">
                                <li>Provide additional support during reading activities</li>
                                <li>Use guided reading strategies</li>
                                <li>Focus on comprehension strategies and vocabulary</li>
                                <li>Consider small group instruction</li>
                                <li>Monitor progress regularly</li>
                            </ul>
                        </div>
                    @else
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-times-circle me-2"></i>Needs Remediation</h6>
                            <ul class="mb-0">
                                <li>Intensive one-on-one or small group instruction required</li>
                                <li>Focus on basic reading skills and phonics</li>
                                <li>Use materials at student's instructional level</li>
                                <li>Consider additional support services</li>
                                <li>Frequent progress monitoring and assessment</li>
                                <li>Work with reading specialist if available</li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-light-success {
    background-color: #d4edda !important;
    border-color: #c3e6cb !important;
}

.bg-light-warning {
    background-color: #fff3cd !important;
    border-color: #ffeaa7 !important;
}

.bg-light-danger {
    background-color: #f8d7da !important;
    border-color: #f5c6cb !important;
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
