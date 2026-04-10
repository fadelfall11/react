<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransporteurRequest;
use App\Http\Requests\UpdateTransporteurRequest;
use App\Models\Transporteur;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransporteurController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Transporteur::query();

        if ($request->has('destination')) {
            $query->where('destination', 'like', '%' . $request->destination . '%');
        }

        $transporteurs = $query->get();

        return response()->json([
            'message' => 'Transporteurs récupérés avec succès.',
            'data' => $transporteurs,
        ]);
    }

    public function store(StoreTransporteurRequest $request): JsonResponse
    {
        $transporteur = Transporteur::create($request->validated());

        return response()->json([
            'message' => 'Transporteur créé avec succès.',
            'data' => $transporteur,
        ], 201);
    }

    public function show(Transporteur $transporteur): JsonResponse
    {
        return response()->json([
            'message' => 'Transporteur récupéré avec succès.',
            'data' => $transporteur,
        ]);
    }

    public function update(UpdateTransporteurRequest $request, Transporteur $transporteur): JsonResponse
    {
        $transporteur->update($request->validated());

        return response()->json([
            'message' => 'Transporteur mis à jour avec succès.',
            'data' => $transporteur,
        ]);
    }

    public function destroy(Transporteur $transporteur): JsonResponse
    {
        $transporteur->delete();

        return response()->json([
            'message' => 'Transporteur supprimé avec succès.',
        ]);
    }
}
