<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        $users = DB::table('users')
            ->select('id', 'name', 'email', 'created_at')
            ->where('role', 'customer')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }
    public function employees()
    {
        $employees = DB::table('users')
        ->select('id', 'name', 'email', 'created_at')
        ->where('role', 'user')
        ->orderByDesc('id')
        ->paginate(10);

    return view('admin.users.employees', [
        'employees' => $employees,
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::defaults()],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Employee account created successfully.');
    }
}