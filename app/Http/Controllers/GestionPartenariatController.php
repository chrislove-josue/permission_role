<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Partenariat; // ton modèle

class GestionPartenariatController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:gestion partenariat'); // autorisation basée sur la permission
    }

   public function index()
{
    $user = Auth::user();
    $roles = $user->getRoleNames();
    $permissions = $user->getAllPermissions()->pluck('name');

    $partenariats = Partenariat::all(); // ← charger les partenariats ici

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

        return redirect()->route('gestion-partenariat.index')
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

        return redirect()->route('gestion-partenariat.index')
                         ->with('success', 'Partenariat mis à jour avec succès');
    }

    public function destroy(Partenariat $partenariat)
    {
        $partenariat->delete();

        return redirect()->route('gestion-partenariat.index')
                         ->with('success', 'Partenariat supprimé avec succès');
    }
}
