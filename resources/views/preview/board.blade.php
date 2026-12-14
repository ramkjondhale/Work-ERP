@extends('layouts.app')

@section('title', 'Task Board')

@section('content')
    <div class="row">
        @foreach ($columns as $columnName => $tasks)
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header fw-bold">
                        {{ $columnName }}
                        <span class="badge text-bg-light float-end">{{ count($tasks) }}</span>
                    </div>
                    <div class="card-body">
                        @forelse ($tasks as $task)
                            <div class="border rounded p-2 mb-2">
                                <div>{{ $task['title'] }}</div>
                                <small class="text-muted">
                                    <i class="fa-solid fa-user"></i> {{ $task['assignee'] }}
                                </small>
                            </div>
                        @empty
                            <p class="text-muted mb-0">No tasks here.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
