@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        @foreach ($stats as $stat)
            <div class="col-md-3 col-sm-6">
                <div class="card text-bg-{{ $stat['color'] }} mb-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $stat['value'] }}</h3>
                            <small>{{ $stat['label'] }}</small>
                        </div>
                        <i class="fa-solid {{ $stat['icon'] }} fa-2x"></i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
