@extends('layouts.app')

@section('title', 'Kanban Board')

@section('content')

    <div class="row">

        <div class="col-md-4">
            <div class="card card-secondary">
                <div class="card-header">
                    <h3 class="card-title">To Do</h3>
                </div>

                <div class="card-body">
                    <div class="card card-outline card-secondary">
                        <div class="card-body">
                            Create Login Page
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">In Progress</h3>
                </div>

                <div class="card-body">
                    <div class="card card-outline card-primary">
                        <div class="card-body">
                            Develop Dashboard
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-success">
                <div class="card-header">
                    <h3 class="card-title">Completed</h3>
                </div>

                <div class="card-body">
                    <div class="card card-outline card-success">
                        <div class="card-body">
                            Configure Laravel
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
