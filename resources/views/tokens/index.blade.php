@extends('layouts.app')
@section('title', 'API tokens')

@section('content')
<h1 class="h3 mb-3">API tokens</h1>
<p class="text-muted">A token lets an AI assistant (for example Claude) use your FarmLedger records through the MCP server.
    It can read and change <strong>your own</strong> data only. Treat it like a password.</p>

@if (session('new_token'))
    <div class="alert alert-warning">
        <div class="fw-semibold mb-1">Copy your new token now &mdash; it will not be shown again.</div>
        <div class="input-group">
            <input type="text" class="form-control font-monospace" id="newToken" value="{{ session('new_token') }}" readonly>
            <button class="btn btn-outline-dark" type="button" data-copy="#newToken">Copy</button>
        </div>
    </div>
@endif

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Your tokens</div>
            <ul class="list-group list-group-flush">
                @forelse ($tokens as $token)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">{{ $token->name }}</div>
                            <div class="small text-muted">Created {{ $token->created_at->format('d M Y') }} &middot;
                                {{ $token->last_used_at ? 'last used '.$token->last_used_at->diffForHumans() : 'never used' }}</div>
                        </div>
                        <form method="POST" action="{{ route('tokens.destroy', $token->id) }}" data-confirm="Revoke this token? Assistants using it will stop working.">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit">Revoke</button>
                        </form>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No tokens yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold">Create a token</div>
            <div class="card-body">
                <form method="POST" action="{{ route('tokens.store') }}" data-once>
                    @csrf
                    <label for="name" class="form-label">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Claude Desktop" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <button class="btn btn-primary mt-3 w-100" type="submit">Create token</button>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-white fw-semibold">MCP server URL</div>
            <div class="card-body">
                <code>{{ $mcpUrl }}</code>
                <p class="small text-muted mt-2 mb-0">Send the token as <code>Authorization: Bearer &lt;token&gt;</code>.</p>
            </div>
        </div>
    </div>
</div>
@endsection
