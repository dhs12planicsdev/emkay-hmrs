<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware(PermissionMiddleware::using('Role View'), only: ['index', 'fetchRoles']),
            new Middleware(PermissionMiddleware::using('Role Add'), only: ['create', 'store']),
            new Middleware(PermissionMiddleware::using('Role Edit'), only: ['edit', 'update']),
            new Middleware(PermissionMiddleware::using('Role Delete'), only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $roles = $this->buildRoleQuery($request)->paginate($perPage)->appends($request->query());

        $totalRoles = Role::count();
        $activeRoles = Role::where('status', 1)->count();
        $inactiveRoles = Role::where('status', 0)->count();

        return view('roles.index', compact('roles', 'totalRoles', 'activeRoles', 'inactiveRoles'));
    }

    /**
     * Fetch roles via AJAX for filtering
     */
    public function fetchRoles(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $roles = $this->buildRoleQuery($request)->paginate($perPage)->appends($request->query());

        $html = view('roles.list', compact('roles'))->render();

        return response()->json([
            'status' => 'success',
            'html' => $html,
            'roles' => $roles,
        ]);
    }

    /**
     * Build the role query with filters
     */
    private function buildRoleQuery(Request $request)
    {
        $query = Role::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status !== 'all') {
                $query->where('status', $status == 'active' ? 1 : 0);
            }
        }

        return $query;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode(' ', $permission->name);
            return $parts[0];
        });
        
        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleRequest $request)
    {
        $data = $request->validated();
        
        $data['status'] = (int) $request->input('status', 0);
        
        $role = Role::create($data);
        
        if ($request->has('permissions')) {
            $permissionIds = $request->input('permissions', []);
            $validPermissionIds = Permission::whereIn('id', $permissionIds)->pluck('id')->toArray();
            $role->syncPermissions($validPermissionIds);
        }
        
        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all()->groupBy(function($permission) {
            $parts = explode(' ', $permission->name);
            return $parts[0];
        });
        
        $role->load('permissions');
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        
        return view('roles.create', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleRequest $request, Role $role)
    {
        $data = $request->validated();
        
        $data['status'] = (int) $request->input('status', 0);
        
        $role->update($data);
        
        if ($request->has('permissions')) {
            $permissionIds = $request->input('permissions', []);
            $validPermissionIds = Permission::whereIn('id', $permissionIds)->pluck('id')->toArray();
            $role->syncPermissions($validPermissionIds);
        } else {
            $role->syncPermissions([]);
        }
        
        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();
        
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }
}
