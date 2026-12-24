@extends('layouts.app')
@section('title', 'Projects | Work ERP')
@section('page-title', 'Projects')
@section('breadcrumb', 'Projects')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Project List</h3>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Project Name</th>
                        <th>Manager</th>
                        <th>Status</th>
                        <th>Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td>{{ $project['id'] }}</td>
                            <td>{{ $project['name'] }}</td>
                            <td>{{ $project['manager'] }}</td>
                            <td>
                                <x-status-badge :status="$project['status']" />
                            </td>
                            <td>
                                {{ $project['progress'] }}%
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No projects found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
