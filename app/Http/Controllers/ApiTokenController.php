<?php

namespace App\Http\Controllers;

use App\Models\ApiToken;
use Illuminate\Http\Request;

class ApiTokenController extends Controller
{
    public function index(Request $request)
    {
        return view('tokens.index', [
            'tokens' => $request->user()->apiTokens()->latest()->get(),
            'mcpUrl' => url('/mcp/farmledger'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80']]);

        // keep the number of tokens per farmer small
        if ($request->user()->apiTokens()->count() >= 10) {
            return back()->withErrors(['name' => 'You can have at most 10 tokens. Delete one first.'])->withInput();
        }

        [, $plain] = ApiToken::issue($request->user(), $data['name']);

        // flashed: the plain token is shown once on the next page and never stored
        return redirect()->route('tokens.index')->with('new_token', $plain);
    }

    public function destroy(Request $request, int $token)
    {
        // scoped to the owner, so other farmers' tokens are a 404
        $request->user()->apiTokens()->findOrFail($token)->delete();

        return redirect()->route('tokens.index')->with('success', 'Token revoked.');
    }
}
