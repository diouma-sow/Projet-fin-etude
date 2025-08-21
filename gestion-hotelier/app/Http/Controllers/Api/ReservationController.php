<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        return Reservation::with(['client', 'chambre', 'paiement'])->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'chambre_id' => 'required|exists:chambres,id',
            'date_debut' => 'required|date|before_or_equal:date_fin',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'statut' => 'sometimes|in:en_attente,confirmée,annulée',
        ]);

        $reservation = Reservation::create($validated);
        return response()->json($reservation, 201);
    }

    public function show(Reservation $reservation)
    {
        return $reservation->load(['client', 'chambre', 'paiement']);
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'client_id' => 'sometimes|required|exists:clients,id',
            'chambre_id' => 'sometimes|required|exists:chambres,id',
            'date_debut' => 'sometimes|required|date|before_or_equal:date_fin',
            'date_fin' => 'sometimes|required|date|after_or_equal:date_debut',
            'statut' => 'sometimes|in:en_attente,confirmée,annulée',
        ]);

        $reservation->update($validated);
        return response()->json($reservation);
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return response()->json(null, 204);
    }
}
