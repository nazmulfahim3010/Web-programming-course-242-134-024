<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /** FR-ADM-02: searchable user table. */
    public function index(Request $request)
    {
        $term = trim((string) $request->query('q'));
        $role = $request->query('role');

        $users = User::query()
            ->when($term !== '', function ($q) use ($term) {
                $like = '%'.addcslashes($term, '%_\\').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like));
            })
            ->when(in_array($role, [User::ROLE_FARMER, User::ROLE_BUYER, User::ROLE_ADMIN], true), fn ($q) => $q->where('role', $role))
            ->orderBy('role')->orderBy('name')
            ->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'term', 'role'));
    }

    public function toggle(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->name.' has been '.($user->is_active ? 'activated.' : 'deactivated.'));
    }
}
