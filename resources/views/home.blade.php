@extends('layouts.app')
@section('title', 'Home')

@section('content')
<section class="hero text-center py-5 px-3 rounded-4 mb-4">
    <h1 class="display-5 fw-bold">Your farm's notebook, <span class="text-warning">ready for AI</span></h1>
    <p class="lead mb-4">Track plots, crops, expenses and harvest sales &mdash; see your profit at a glance &mdash; and let an AI assistant help through MCP.</p>
    <div class="d-flex flex-wrap justify-content-center gap-2">
        @auth
            <a class="btn btn-amber btn-lg" href="{{ route('dashboard') }}">Open dashboard</a>
        @else
            <a class="btn btn-amber btn-lg" href="{{ route('register') }}">Start free</a>
            <a class="btn btn-outline-light btn-lg" href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</section>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100 feature-card"><div class="card-body">
            <div class="feature-icon"><i class="bi bi-diagram-3"></i></div>
            <h2 class="h5">Plots &amp; crops</h2>
            <p class="text-muted mb-0">Keep every field and every season in one place, with planting and harvest dates.</p>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 feature-card"><div class="card-body">
            <div class="feature-icon"><i class="bi bi-cash-coin"></i></div>
            <h2 class="h5">Costs &amp; profit</h2>
            <p class="text-muted mb-0">Record seed, fertiliser, labour and sales. Charts and reports show what each crop really earned.</p>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 feature-card"><div class="card-body">
            <div class="feature-icon"><i class="bi bi-chat-dots"></i></div>
            <h2 class="h5">AI assistant (MCP)</h2>
            <p class="text-muted mb-0">Connect Claude with a personal token: ask about your costs or say "record 40 kg sold today" and it updates your book.</p>
        </div></div>
    </div>
</div>
@endsection
