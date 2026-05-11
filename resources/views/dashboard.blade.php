{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-header">
        <div class="welcome-text">
            Welcome, <strong>{{ auth()->user()->username }}</strong>!
        </div>
        <form class="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
    
    <div style="text-align: center; padding: 2rem 0;">
        <h3>You have successfully logged in!</h3>
        <p style="margin-top: 1rem; color: #666;">This is your dashboard page. You can add more content here.</p>
    </div>
@endsection