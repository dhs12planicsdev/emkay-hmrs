<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('User View'), only: ['index', 'fetchUsers']),
            new Middleware(PermissionMiddleware::using('User Add'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('User Edit'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('User Delete'), only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $users = $this->buildUserQuery($request)->paginate($perPage)->appends($request->query());

        $roles = Role::all();

        $totalUsers = User::where('id', '!=', auth()->id())->count();
        $activeUsers = User::where('id', '!=', auth()->id())->where('status', 1)->count();
        $inactiveUsers = User::where('id', '!=', auth()->id())->where('status', 0)->count();
        $pendingUsers = User::where('id', '!=', auth()->id())->where('status', 0)->count();

        return view('users.index', compact('users', 'roles', 'totalUsers', 'activeUsers', 'inactiveUsers', 'pendingUsers'));
    }

    /**
     * Fetch users via AJAX for filtering
     */
    /**
     * Build the user query with filters
     */
    private function buildUserQuery(Request $request)
    {
        $query = User::with('roles')->where('id', '!=', auth()->id());

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status !== 'all') {
                $query->where('status', $status == 'active' ? 1 : 0);
            }
        }

        if ($request->filled('role')) {
            $roleName = $request->input('role');
            if ($roleName !== 'all') {
                $query->whereHas('roles', function ($q) use ($roleName) {
                    $q->where('name', $roleName);
                });
            }
        }

        return $query;
    }

    public function fetchUsers(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $users = $this->buildUserQuery($request)->paginate($perPage)->appends($request->query());

        $html = view('users.list', compact('users'))->render();

        return response()->json([
            'status' => 'success',
            'html' => $html,
            'users' => $users,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::where('status', 1)->get();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = $image->getClientOriginalName();
            $imagePath = $image->storeAs('users', $imageName, 'public');
            $data['image'] = $imagePath;
        }

        $data['status'] = (int) $request->input('status', 0);

        $roleName = $data['role'];
        unset($data['role']);

        $user = User::create($data);

        if ($roleName) {
            $user->assignRole($roleName);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load('roles');
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $user->load('roles');
        $roles = Role::where('status', 1)->get();
        return view('users.create', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        if ($request->hasFile('image')) {
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }
            
            $image = $request->file('image');
            $imageName = $image->getClientOriginalName();
            $imagePath = $image->storeAs('users', $imageName, 'public');
            $data['image'] = $imagePath;
        } elseif ($request->input('remove_image') == '1') {
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }
            $data['image'] = null;
        } else {
            unset($data['image']);
        }

        $data['status'] = (int) $request->input('status', 0);

        $roleName = $data['role'] ?? null;
        unset($data['role']);

        $user->update($data);

        if ($roleName) {
            $user->syncRoles([$roleName]);
        }
        
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->image && Storage::disk('public')->exists($user->image)) {
            Storage::disk('public')->delete($user->image);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
