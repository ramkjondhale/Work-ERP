@extends('layouts.app')
@section('title', 'Kanban Board | Work ERP')
@section('page-title', 'Kanban Board')
@section('breadcrumb', 'Kanban Board')

@section('content')
    @php
        $columns = ['Pending', 'In Progress', 'Completed'];
    @endphp
    <div class="row">
        @foreach ($columns as $column)
            <div class="col-md-4">
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title">{{ $column }}</h3>
                    </div>
                    <div class="card-body">
                        @forelse ($tasks->where('status', $column) as $task)
                            <div class="card mb-2">
                                <div class="card-body">
                                    <h6>{{ $task['title'] }}</h6>
                                    <small class="text-muted">
                                        Developer:
                                        {{ $task['developer'] }}
                                    </small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">
                                No tasks available.
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
