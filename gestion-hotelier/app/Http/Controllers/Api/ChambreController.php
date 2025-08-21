<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chambre;
use Illuminate\Http\Request;

class ChambreController extends Controller
{
    // Affiche toutes les chambres
    public function index()
    {
        return Chambre::all();
    }

    // Crée une nouvelle chambre
    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => 'required|string|unique:chambres',
            'type' => 'required|string',
            'prix' => 'required|numeric',
            'statut' => 'required|in:libre,occupée',
            'description' => 'nullable|string',
        ]);

        $chambre = Chambre::create($validated);
        return response()->json($chambre, 201);
    }

    // Affiche une chambre spécifique
    public function show(Chambre $chambre)
    {
        return $chambre;
    }

    // Met à jour une chambre
    public function update(Request $request, Chambre $chambre)
    {
        $validated = $request->validate([
            'numero' => 'sometimes|required|string|unique:chambres,numero,' . $chambre->id,
            'type' => 'sometimes|required|string',
            'prix' => 'sometimes|required|numeric',
            'statut' => 'sometimes|required|in:libre,occupée',
            'description' => 'nullable|string',
        ]);

        $chambre->update($validated);
        return response()->json($chambre);
    }

    // Supprime une chambre
    public function destroy(Chambre $chambre)
    {
        $chambre->delete();
        return response()->json(null, 204);
    }
}
