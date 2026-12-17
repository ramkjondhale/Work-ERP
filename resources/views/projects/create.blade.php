@extends('layouts.app')
@section('title', 'Projects')
@section('content')
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Project List</h3>
            <div class="card-tools">
                <button class="btn btn-primary btn-sm">
                    Add Project
                </button>
            </div>
        </div>

        <div class="card-body table-responsive">
            <form action="{{ route('projects.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Project Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Create Project</button>
            </form>
        </div>
    </div>
@endsection
