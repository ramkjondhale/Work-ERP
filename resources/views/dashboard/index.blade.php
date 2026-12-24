@extends('layouts.app')
@section('title', 'Dashboard | Work ERP')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                    <div class="inner">
                        <h3>{{ $totalProjects }}</h3>
                        <p>Total Projects</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="fas fa-folder"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-success">
                    <div class="inner">
                        <h3>{{ $tasksInProgress }}</h3>
                        <p>Tasks In Progress</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-warning">
                    <div class="inner">
                        <h3>{{ $pendingApprovals }}</h3>
                        <p>Pending Approvals</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-danger">
                    <div class="inner">
                        <h3>{{ $rejectedTasks }}</h3>
                        <p>Rejected Tasks</p>
                    </div>
                    <div class="small-box-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    Welcome to Work ERP
                </h3>
            </div>
            <div class="card-body">
                <p>
                    Work ERP helps teams manage projects,
                    tasks and multi-level approvals.
                </p>
            </div>
        </div>
    </div>
@endsection
