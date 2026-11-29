@extends('layouts.app')

@section('title', 'New Project')
@section('page_title', 'New Project')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('projects.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="3"
                        class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="manager_id" class="form-label">Manager (temporary, Phase 6 uses the logged-in user)</label>
                    <select id="manager_id" name="manager_id" class="form-select @error('manager_id') is-invalid @enderror">
                        <option value="">Select manager</option>
                        @foreach ($managers as $manager)
                            <option value="{{ $manager->id }}" @selected(old('manager_id') == $manager->id)>
                                {{ $manager->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('manager_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deadline" class="form-label">Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="{{ old('deadline') }}"
                        class="form-control @error('deadline') is-invalid @enderror">
                    @error('deadline')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Developers (only the selected Manager's developers are
                        allowed)</label>
                    @foreach ($developers as $developer)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="developer_ids[]"
                                id="dev_{{ $developer->id }}" value="{{ $developer->id }}" @checked(in_array($developer->id, old('developer_ids', [])))>
                            <label class="form-check-label" for="dev_{{ $developer->id }}">
                                {{ $developer->name }} ({{ $developer->manager?->name ?? 'no manager' }})
                            </label>
                        </div>
                    @endforeach
                    @error('developer_ids.*')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection
