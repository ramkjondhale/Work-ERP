@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    {{-- Stat cards --}}
    <div class="row">
        <div class="col-md-4">
            <div class="card text-bg-primary">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">12</h3>
                        <p class="mb-0">Active Projects</p>
                    </div>
                    <i class="fa-solid fa-diagram-project fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-success">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">48</h3>
                        <p class="mb-0">Completed Tasks</p>
                    </div>
                    <i class="fa-solid fa-circle-check fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-warning">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">7</h3>
                        <p class="mb-0">Waiting for Approval</p>
                    </div>
                    <i class="fa-solid fa-hourglass-half fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent tasks table --}}
    <div class="card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="fa-solid fa-list-check me-1"></i> Recent Tasks
            </h5>
            <a href="#" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-plus me-1"></i> New Task
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Prepare monthly report</td>
                        <td>
                            <span class="badge text-bg-warning">
                                <i class="fa-solid fa-clock me-1"></i> Pending
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-info" title="View"><i class="fa-solid fa-eye"></i></a>
                            <a href="#" class="btn btn-sm btn-primary" title="Edit"><i
                                    class="fa-solid fa-pen-to-square"></i></a>
                            <a href="#" class="btn btn-sm btn-danger" title="Delete"><i
                                    class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Review vendor contract</td>
                        <td>
                            <span class="badge text-bg-success">
                                <i class="fa-solid fa-check me-1"></i> Approved
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-info" title="View"><i class="fa-solid fa-eye"></i></a>
                            <a href="#" class="btn btn-sm btn-primary" title="Edit"><i
                                    class="fa-solid fa-pen-to-square"></i></a>
                            <a href="#" class="btn btn-sm btn-danger" title="Delete"><i
                                    class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                    <tr>
                        <td>Update stock list</td>
                        <td>
                            <span class="badge text-bg-danger">
                                <i class="fa-solid fa-xmark me-1"></i> Rejected
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="#" class="btn btn-sm btn-info" title="View"><i class="fa-solid fa-eye"></i></a>
                            <a href="#" class="btn btn-sm btn-primary" title="Edit"><i
                                    class="fa-solid fa-pen-to-square"></i></a>
                            <a href="#" class="btn btn-sm btn-danger" title="Delete"><i
                                    class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
