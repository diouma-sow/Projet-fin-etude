<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        return Paiement::with('reservation')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'montant' => 'required|numeric',
            'methode' => 'required|in:espèces,mobile_money,carte',
            'date_paiement' => 'required|date',
        ]);

        $paiement = Paiement::create($validated);
        return response()->json($paiement, 201);
    }

    public function show(Paiement $paiement)
    {
        return $paiement->load('reservation');
    }

    public function update(Request $request, Paiement $paiement)
    {
        $validated = $request->validate([
            'reservation_id' => 'sometimes|required|exists:reservations,id',
            'montant' => 'sometimes|required|numeric',
            'methode' => 'sometimes|required|in:espèces,mobile_money,carte',
            'date_paiement' => 'sometimes|required|date',
        ]);

        $paiement->update($validated);
        return response()->json($paiement);
    }

    public function destroy(Paiement $paiement)
    {
        $paiement->delete();
        return response()->json(null, 204);
    }
}
