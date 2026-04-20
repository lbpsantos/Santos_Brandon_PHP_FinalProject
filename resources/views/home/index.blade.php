@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="row mt-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h1 class="card-title">Welcome, {{ auth()->user()->username }}!</h1>
                <p class="card-text text-muted">Account Type: <strong>{{ ucfirst(auth()->user()->account_type) }}</strong></p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <h5 class="card-title">📚 Programs</h5>
                        <p class="card-text">View and manage programs</p>
                        <a href="{{ route('programs.index') }}" class="btn btn-primary">View Programs</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <h5 class="card-title">📖 Subjects</h5>
                        <p class="card-text">View and manage subjects</p>
                        <a href="{{ route('subjects.index') }}" class="btn btn-primary">View Subjects</a>
                    </div>
                </div>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="col-md-6 mb-3">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <h5 class="card-title">👥 Users</h5>
                            <p class="card-text">Manage user accounts</p>
                            <a href="{{ route('users.index') }}" class="btn btn-primary">Manage Users</a>
                        </div>
                    </div>
                </div>
            @endif

            <div class="col-md-6 mb-3">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <h5 class="card-title">🔐 Password</h5>
                        <p class="card-text">Change your password</p>
                        <a href="{{ route('password.change') }}" class="btn btn-primary">Change Password</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Account Information</h5>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Username:</dt>
                    <dd class="col-sm-8"><code>{{ auth()->user()->username }}</code></dd>

                    <dt class="col-sm-4">Account Type:</dt>
                    <dd class="col-sm-8">{{ ucfirst(auth()->user()->account_type) }}</dd>

                    <dt class="col-sm-4">Created:</dt>
                    <dd class="col-sm-8">{{ auth()->user()->created_on->format('M d, Y H:i') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
