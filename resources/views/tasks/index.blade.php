@extends('layouts.app')
@section('title', 'Tasks')
@section('content')
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Task Management</h3>
        </div>

        <div class="card-body">
            <form method="POST" action="#">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Task Name</label>
                    <input type="text" name="task_name" class="form-control" placeholder="Enter task name">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    Save Task
                </button>
            </form>
        </div>

    </div>
@endsection
