<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalUsers = User::count();
        $totalRoles = Role::count();
        return view('admin.dashboard', compact('totalUsers', 'totalRoles'));
    }
}
