<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Partenariat;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Rôles et permissions
        $roles = $user->getRoleNames();
        $permissions = $user->getAllPermissions()->pluck('name');

        // Charger tous les partenariats
        $partenariats = Partenariat::all();

        return view('dashboards.index', compact('roles', 'permissions', 'partenariats'));
    }

    public function create()
    {
        return view('dashboards.components.gestion_partenariat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Partenariat::create($request->all());

        return redirect()->route('dashboard')
                         ->with('success', 'Partenariat créé avec succès');
    }

    public function edit(Partenariat $partenariat)
    {
        return view('dashboards.components.gestion_partenariat.edit', compact('partenariat'));
    }

    public function update(Request $request, Partenariat $partenariat)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $partenariat->update($request->all());

        return redirect()->route('dashboard')
                         ->with('success', 'Partenariat mis à jour avec succès');
    }

    public function destroy(Partenariat $partenariat)
    {
        $partenariat->delete();

        return redirect()->route('dashboard')
                         ->with('success', 'Partenariat supprimé avec succès');
    }
}
