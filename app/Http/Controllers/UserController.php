<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function getUsers()
    {
        return datatables()->of(User::query())
            ->addColumn('role_display', function ($user) {
                $colors = ['admin' => 'danger', 'librarian' => 'info', 'staff' => 'success'];
                $color = $colors[$user->role] ?? 'secondary';
                return "<span class='badge badge-sm bg-gradient-{$color}'>" . ucfirst($user->role) . "</span>";
            })
            ->addColumn('hourly_rate_display', fn($user) => '$' . number_format($user->hourly_rate, 2))
            ->addColumn('actions', function ($user) {
                $buttons = '
                    <button class="btn btn-sm btn-warning edit-btn" data-id="'.$user->id.'">
                        <i class="fas fa-edit"></i> Edit
                    </button>';
                if (auth()->id() !== $user->id) {
                    $buttons .= '
                        <button class="btn btn-sm btn-danger delete-btn" data-id="'.$user->id.'" data-name="'.$user->name.'">
                            <i class="fas fa-trash"></i> Delete
                        </button>';
                }
                return $buttons;
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:8',
                'role' => 'required|in:admin,librarian,staff',
                'hourly_rate' => 'required|numeric|min:0'
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'hourly_rate' => $request->hourly_rate
            ]);

            $user->assignRole($request->role);

            return response()->json(['success' => true, 'message' => 'User created successfully!']);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        }
    }

    public function edit(User $user)
    {
        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'hourly_rate' => 'required|numeric|min:0',
            ]);

            // Prevent user from changing their own role
            if (Auth::id() !== $user->id) {
                $request->validate(['role' => 'required|in:admin,librarian,staff']);
                $user->role = $request->role;
                $user->syncRoles([$request->role]);
            }

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'hourly_rate' => $request->hourly_rate,
            ]);

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
                $user->save();
            }

            return response()->json(['success' => true, 'message' => 'User updated successfully!']);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors()], 422);
        }
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return response()->json(['success' => false, 'message' => 'You cannot delete your own account.'], 403);
        }

        $user->delete();
        return response()->json(['success' => true, 'message' => 'User deleted successfully!']);
    }
}