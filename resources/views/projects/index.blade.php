@extends('layouts.app')
@section('title', 'Projects')
@section('content')
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Project List</h3>
            <div class="card-tools">
                <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">
                    Add Project
                </a>
            </div>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Project Name</th>
                        <th>Manager</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $index => $project)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $project['name'] }}</td>
                            <td>{{ $project['manager'] }}</td>
                            <td>
                                <x-status-badge :status="$project['status']" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                No projects found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
