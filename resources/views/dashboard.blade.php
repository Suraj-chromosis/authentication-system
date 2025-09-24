@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: "Space Grotesk", "Noto Sans", sans-serif;
        background-color: #f8fafc;
        min-height: 100vh;
    }

    .dashboard-container {
        position: relative;
        display: flex;
        width: 100%;
        min-height: 100vh;
        flex-direction: column;
        background-color: #f8fafc;
    }

    .header {
        background-color: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 1rem 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .header-content {
        display: flex;
        justify-content: between;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
    }

    .header-title {
        color: #121416;
        font-size: 1.5rem;
        font-weight: 700;
    }

    .header-nav {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-left: auto;
    }

    .user-email {
        color: #6a7581;
        font-size: 0.875rem;
    }

    .logout-button {
        background-color: #ef4444;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        border: none;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.15s ease-in-out;
    }

    .logout-button:hover {
        background-color: #dc2626;
    }

    .main-content {
        flex: 1;
        padding: 2rem;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
    }

    .welcome-card {
        background-color: white;
        border-radius: 0.5rem;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        margin-bottom: 2rem;
    }

    .welcome-title {
        color: #121416;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .welcome-subtitle {
        color: #6a7581;
        font-size: 1.125rem;
        line-height: 1.6;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background-color: white;
        border-radius: 0.5rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border-left: 4px solid #3b82f6;
    }

    .stat-title {
        color: #6a7581;
        font-size: 0.875rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
    }

    .stat-value {
        color: #121416;
        font-size: 2rem;
        font-weight: 700;
        line-height: 1;
    }

    .activity-card {
        background-color: white;
        border-radius: 0.5rem;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .activity-title {
        color: #121416;
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .activity-item {
        display: flex;
        justify-content: between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-text {
        color: #374151;
        font-size: 0.875rem;
    }

    .activity-time {
        color: #6b7280;
        font-size: 0.75rem;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .status-verified {
        background-color: #dcfce7;
        color: #166534;
    }

    .status-pending {
        background-color: #fef3c7;
        color: #92400e;
    }
</style>
@endpush

@section('content')
<div class="dashboard-container">
    <!-- Header -->
    {{-- <div class="header">
        <div class="header-content">
            <h1 class="header-title">Dashboard</h1>
            <div class="header-nav">
                <span class="user-email">{{ Auth::user()->email }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-button">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div> --}}

    <!-- Main Content -->
    <div class="main-content">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h2 class="welcome-title">Welcome to your Dashboard!</h2>
            <p class="welcome-subtitle">
                Your account is successfully verified and ready to use.
                Explore the features and manage your account settings from here.
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-title">Account Status</div>
                <div class="stat-value">
                    <span class="status-badge status-verified">✓ Verified</span>
                </div>
            </div>

            <div class="stat-card" style="border-left-color: #10b981;">
                <div class="stat-title">Total Number of Users</div>
                <div class="stat-value" style="font-size: 1.25rem;">
                    {{ Auth::user()->all()->count() }}
                </div>
            </div>

            <div class="stat-card" style="border-left-color: #f59e0b;">
                <div class="stat-title">Total Users Registered today</div>
                <div class="stat-value" style="font-size: 1.25rem;">
                    {{ \App\Models\User::whereDate('created_at', \Carbon\Carbon::today())->count() ?: 'No users registered today' }}
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="activity-card">
            <h3 class="activity-title">Recent Activity</h3>

            <div class="activity-item">
                <div>
                    <div class="activity-text">Email address verification status</div>
                    <div class="activity-time">
                        @if(Auth::user()->email_verified_at)
                            {{ Auth::user()->email_verified_at->diffForHumans() }}
                        @else
                            Not verified
                        @endif
                    </div>
                </div>
                <span class="status-badge {{ Auth::user()->email_verified_at ? 'status-verified' : 'status-not-verified' }}">
                    {{ Auth::user()->email_verified_at ? 'Completed' : 'Not Verified' }}
                </span>
            </div>


            <div class="activity-item">
                <div>
                    <div class="activity-text">Account created</div>
                    <div class="activity-time">{{ Auth::user()->created_at->diffForHumans() }}</div>
                </div>
                <span class="status-badge status-verified">Completed</span>
            </div>

            <div class="activity-item">
                <div>
                    <div class="activity-text">Logged in to dashboard</div>
                    <div class="activity-time">Just now</div>
                </div>
                <span class="status-badge status-verified">Active</span>
            </div>
        </div>
    </div>
</div>
@endsection
