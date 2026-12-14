@extends('layouts.app')

@section('title', 'Approval History')

@section('content')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Approval History</h5>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Level</th>
                        <th>By</th>
                        <th>Result</th>
                        <th>Comment</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($approvals as $row)
                        <tr>
                            <td>{{ $row['task'] }}</td>
                            <td>{{ $row['level'] }}</td>
                            <td>{{ $row['by'] }}</td>
                            <td>@include('partials.status-badge', ['status' => $row['result']])</td>
                            <td>{{ $row['comment'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
