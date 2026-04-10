<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommandeRequest;
use App\Http\Requests\UpdateCommandeRequest;
use App\Models\Commande;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommandeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();
        $query = Commande::with(['user', 'transporteur']);

        if ($user->role === 'client') {
            $query->where('user_id', $user->id);
        }

        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        $commandes = $query->get();

        return response()->json([
            'message' => 'Commandes récupérées avec succès.',
            'data' => $commandes,
        ]);
    }

    public function store(StoreCommandeRequest $request): JsonResponse
    {
        $user = Auth::user();

        if ($user->role !== 'client') {
            return response()->json([
                'message' => 'Seuls les clients peuvent créer des commandes.',
            ], 403);
        }

        $commande = Commande::create([
            'user_id' => $user->id,
            'transporteur_id' => $request->transporteur_id,
            'destination' => $request->destination,
            'poids' => $request->poids,
            'description' => $request->description,
            'statut' => 'en_attente',
        ]);

        $commande->load(['user', 'transporteur']);

        return response()->json([
            'message' => 'Commande créée avec succès.',
            'data' => $commande,
        ], 201);
    }

    public function show(Commande $commande): JsonResponse
    {
        $user = Auth::user();

        if ($user->role === 'client' && $commande->user_id !== $user->id) {
            return response()->json([
                'message' => 'Vous n\'avez pas accès à cette commande.',
            ], 403);
        }

        $commande->load(['user', 'transporteur']);

        return response()->json([
            'message' => 'Commande récupérée avec succès.',
            'data' => $commande,
        ]);
    }

    public function update(UpdateCommandeRequest $request, Commande $commande): JsonResponse
    {
        $user = Auth::user();

        if ($user->role === 'client' && $commande->user_id !== $user->id) {
            return response()->json([
                'message' => 'Vous n\'avez pas accès à cette commande.',
            ], 403);
        }

        // Seul un transporteur peut modifier le statut
        if ($request->has('statut') && $user->role !== 'transporteur') {
            return response()->json([
                'message' => 'Seuls les transporteurs peuvent modifier le statut.',
            ], 403);
        }

        $commande->update($request->validated());
        $commande->load(['user', 'transporteur']);

        return response()->json([
            'message' => 'Commande mise à jour avec succès.',
            'data' => $commande,
        ]);
    }

    public function destroy(Commande $commande): JsonResponse
    {
        $user = Auth::user();

        if ($user->role === 'client' && $commande->user_id !== $user->id) {
            return response()->json([
                'message' => 'Vous n\'avez pas accès à cette commande.',
            ], 403);
        }

        $commande->delete();

        return response()->json([
            'message' => 'Commande supprimée avec succès.',
        ]);
    }
}
