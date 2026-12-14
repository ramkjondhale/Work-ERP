@extends('layouts.app')

@section('title', 'UI Test')
@section('page_title', 'UI Test')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">AdminLTE card</h3>
        </div>
        <div class="card-body">
            <button class="btn btn-primary">
                <i class="fas fa-check"></i> Bootstrap button
            </button>

            {{-- Tailwind only for small extras --}}
            <div class="flex gap-2 mt-4 text-sm text-gray-600">
                <span>Tailwind flex</span>
                <span>Tailwind gap</span>
            </div>
        </div>
    </div>
@endsection
