<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    // Liste tous les clients
    public function index()
    {
        return Client::all();
    }

    // Crée un client
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'telephone' => 'required|string|unique:clients',
            'email' => 'nullable|email|unique:clients',
        ]);

        $client = Client::create($validated);
        return response()->json($client, 201);
    }

    // Affiche un client
    public function show(Client $client)
    {
        return $client;
    }

    // Met à jour un client
    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'nom' => 'sometimes|required|string',
            'prenom' => 'sometimes|required|string',
            'telephone' => 'sometimes|required|string|unique:clients,telephone,' . $client->id,
            'email' => 'nullable|email|unique:clients,email,' . $client->id,
        ]);

        $client->update($validated);
        return response()->json($client);
    }

    // Supprime un client
    public function destroy(Client $client)
    {
        $client->delete();
        return response()->json(null, 204);
    }
}
