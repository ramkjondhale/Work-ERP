@extends('layouts.app')
@section('title', 'Tasks | Work ERP')
@section('page-title', 'Tasks')
@section('breadcrumb', 'Tasks')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Task List</h3>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Task</th>
                        <th>Project</th>
                        <th>Developer</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                        <tr>
                            <td>{{ $task['id'] }}</td>
                            <td>{{ $task['title'] }}</td>
                            <td>{{ $task['project'] }}</td>
                            <td>{{ $task['developer'] }}</td>
                            <td>
                                <x-status-badge :status="$task['status']" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No tasks available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
