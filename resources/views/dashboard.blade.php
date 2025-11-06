@extends('layouts.app')

@section('content')
<style>
    body {
        background: #f5f6fa;
        font-family: Arial, sans-serif;
    }

    .dashboard-container {
        width: 90%;
        max-width: 1100px;
        margin: 20px auto;
    }

    .section-title {
        font-size: 20px;
        font-weight: bold;
        margin: 20px 0 10px;
    }

    .profile-box, .stats-box, .lesson-card {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .profile-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .profile-info h2 {
        margin: 0;
        font-size: 22px;
    }

    .level-tag {
        background: #e5f6ff;
        color: #0077cc;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 14px;
        margin-top: 5px;
        display: inline-block;
    }

    .stats-box {
        margin-left: 20px;
        text-align: center;
    }

    .row {
        display: flex;
        gap: 20px;
    }

    .lesson-card img {
        width: 50px;
    }

    .lesson-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .lesson-details {
        font-size: 16px;
    }

    .btn-primary {
        background: #0066ff;
        border: none;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-secondary {
        background: #eee;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
    }
    footer {
            text-align: center;
            padding: 30px 0;
            font-size: 14px;
            transition: background 0.4s ease, color 0.4s ease;
            margin-top: 230px;
        }

        body.light footer {
            background: var(--bg-card-light);
            color: var(--text-muted-light);
            border-top: 1px solid #e2e8f0;
        }

        body.dark footer {
            background: var(--bg-card-dark);
            color: var(--text-muted-dark);
            border-top: 1px solid #334155;
        }
</style>

<div class="dashboard-container">

    {{-- Profile Section --}}
    <div class="section-title">My Profile</div>
    <div class="profile-box">
        <div class="profile-info">
            <h2>{{ Auth::user()->name }}</h2>
            <div class="level-tag">HSK Level: Beginner</div>
        </div>
        <div>
            <button class="btn-secondary">Edit</button>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="section-title">Study Statistics</div>
    <div class="stats-box">
        <p>No statistics yet...</p>
    </div>

    {{-- Pathways --}}
    <div class="section-title">My Pathway</div>
    <div class="lesson-card">
        <div class="lesson-details">
            <strong>Lesson 1</strong><br>
            Welcome to Chinese Learning<br>
            <small>1 Minute Video</small>
        </div>
        <button class="btn-primary">Go to Lesson</button>
    </div>

</div>

@endsection
