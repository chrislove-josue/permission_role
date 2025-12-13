<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Détecter le rôle principal
        if ($user->hasRole('superadmin')) {
            return view('dashboards.superadmin', [
                'roles' => $user->getRoleNames(),
                'permissions' => $user->getAllPermissions()->pluck('name')
            ]);
        }

        if ($user->hasRole('admin')) {
            return view('dashboards.admin', [
                'roles' => $user->getRoleNames(),
                'permissions' => $user->getAllPermissions()->pluck('name')
            ]);
        }

        if ($user->hasRole('client')) {
            return view('dashboards.client', [
                'roles' => $user->getRoleNames(),
                'permissions' => $user->getAllPermissions()->pluck('name')
            ]);
        }

        // fallback
        abort(403, "Accès non autorisé");
    }
}
