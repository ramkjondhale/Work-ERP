@extends('layouts.app')
@section('title', 'Tasks | Work ERP')
@section('page-title', 'Tasks')
@section('breadcrumb', 'Tasks')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h3 class="card-title">Task Management</h3>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                Create Task
            </a>
        </div>
        <div class="card-body table-responsive">
            @session('success')
                <div class="alert alert-success">
                    {{ $value }}
                </div>
            @endsession
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Task</th>
                        <th>Project</th>
                        <th>Developer</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Deadline</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td>{{ $task->id }}</td>
                            <td>{{ $task->title }}</td>
                            <td>{{ $task->project->name }}</td>
                            <td>{{ $task->developer->name }}</td>
                            <td>{{ $task->status->name }}</td>
                            <td>
                                {{ $task->due_date?->format('d M Y') ?? '-' }}
                            </td>
                            <td>
                                @if ($task->is_overdue)
                                    <span class="badge bg-danger">Overdue</span>
                                @else
                                    <span class="badge bg-success">On Track</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                No tasks found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            {{ $tasks->links() }}
        </div>
    </div>
@endsection
