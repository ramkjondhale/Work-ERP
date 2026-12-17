@extends('layouts.app')

@section('title', 'Dashboard')

@section('content_header')
    <div class="row">
        <div class="col-sm-6">
            <h3 class="mb-0">Dashboard</h3>
        </div>

        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
                <li class="breadcrumb-item">Home</li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>12</h3>
                    <p>Total Projects</p>
                </div>
                <i class="fas fa-project-diagram small-box-icon"></i>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-success">
                <div class="inner">
                    <h3>8</h3>
                    <p>Tasks In Progress</p>
                </div>
                <i class="fas fa-tasks small-box-icon"></i>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>5</h3>
                    <p>Pending Approvals</p>
                </div>
                <i class="fas fa-clock small-box-icon"></i>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>2</h3>
                    <p>Rejected Tasks</p>
                </div>
                <i class="fas fa-times-circle small-box-icon"></i>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Welcome to Work ERP</h3>
        </div>
        <div class="card-body">
            Your project management dashboard is ready.
        </div>
    </div>
@endsection
