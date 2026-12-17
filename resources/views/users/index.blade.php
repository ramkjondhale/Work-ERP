@extends('layouts.app')

@section('title', 'Users')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">User Management</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>john@example.com</td>
                        <td>Manager</td>
                    </tr>
                    <tr>
                        <td>David Miller</td>
                        <td>david@example.com</td>
                        <td>Developer</td>
                    </tr>
                    <tr>
                        <td>Robert Wilson</td>
                        <td>robert@example.com</td>
                        <td>TL</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
