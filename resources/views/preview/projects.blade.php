@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Projects</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Project</th>
                        <th>Manager</th>
                        <th>Tasks</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $project['name'] }}</td>
                            <td>{{ $project['manager'] }}</td>
                            <td>{{ $project['tasks'] }}</td>
                            <td>@include('partials.status-badge', ['status' => $project['status']])</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No projects yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
