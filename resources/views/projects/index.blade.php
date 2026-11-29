@extends('layouts.app')

@section('title', 'Projects')
@section('page_title', 'Projects')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <form method="GET" action="{{ route('projects.index') }}" class="d-flex gap-2">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($selected === $status)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
        </form>

        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> New Project
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Manager</th>
                        <th>Status</th>
                        <th>Developers</th>
                        <th>Tasks</th>
                        <th>Deadline</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td>{{ $project->id }}</td>
                            <td>{{ $project->name }}</td>
                            <td>{{ $project->manager->name }}</td>
                            <td>
                                <x-badge :color="$project->status->color()">{{ $project->status->label() }}</x-badge>
                            </td>
                            <td>{{ $project->developers_count }}</td>
                            <td>{{ $project->tasks_count }}</td>
                            <td>{{ $project->deadline?->format('d M Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-body-secondary">No projects found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($projects->hasPages())
            <div class="card-footer">{{ $projects->links() }}</div>
        @endif
    </div>
@endsection
