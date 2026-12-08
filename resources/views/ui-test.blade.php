@extends('layouts.app')

@section('title', 'UI Test')
@section('page_title', 'UI Test')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Bootstrap card (AdminLTE)</h3>
        </div>
        <div class="card-body">
            <button class="btn btn-primary">Bootstrap button</button>
            <i class="fa-solid fa-circle-check text-success ms-2"></i> Font Awesome icon

            <div class="tw:mt-4 tw:rounded-lg tw:bg-emerald-100 tw:p-4 tw:text-emerald-800">
                This box is styled by Tailwind (tw: prefix)
            </div>
        </div>
    </div>
@endsection
