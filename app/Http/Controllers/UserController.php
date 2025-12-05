<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        \Log::info('User created: ' . $request->email . ' by ' . auth()->user()->email);
        return redirect()->route('users.index')->with('success', 'Usuario creado exitosamente');
    }

    public function edit(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            \Log::warning('Unauthorized edit attempt by user: ' . auth()->user()->email . ' on user: ' . $user->email);
            abort(403, 'Acceso denegado');
        }
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if (auth()->user()->role !== 'admin') {
            \Log::warning('Unauthorized update attempt by user: ' . auth()->user()->email . ' on user: ' . $user->email);
            abort(403, 'Acceso denegado');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,user',
        ]);

        $user->update($request->only(['name', 'email', 'role']));

        \Log::info('User updated: ' . $user->email . ' by ' . auth()->user()->email);
        return redirect()->route('users.index')->with('success', 'Usuario actualizado exitosamente');
    }

    public function destroy(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            \Log::warning('Unauthorized delete attempt by user: ' . auth()->user()->email . ' on user: ' . $user->email);
            abort(403, 'Acceso denegado');
        }

        if ($user->id === auth()->id()) {
            \Log::warning('User tried to delete themselves: ' . $user->email);
            return redirect()->route('users.index')->with('error', 'No puedes eliminar tu propia cuenta');
        }

        $user->delete();
        \Log::info('User deleted: ' . $user->email . ' by ' . auth()->user()->email);
        return redirect()->route('users.index')->with('success', 'Usuario eliminado exitosamente');
    }
}
