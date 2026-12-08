<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prize;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StorePrizeRequest;
use App\Http\Requests\UpdatePrizeRequest;
use Illuminate\Http\JsonResponse;

class AdminPrizeApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $prizes = Prize::with('winner')
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return response()->json($prizes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePrizeRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo_path')) {
            $data['photo_path'] = $request->file('photo_path')->store('prizes', 'public');
        }

        $prize = Prize::create($data);

        return response()->json($prize, 201);
    }
    /**
     * Display the specified resource.
     */
    public function show(Prize $prize): JsonResponse
    {
        return response()->json($prize->load('winner:id,name,email'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePrizeRequest $request, Prize $prize): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo_path')) {
           
            if ($prize->photo_path) {
                Storage::disk('public')->delete($prize->photo_path);
            }
            $data['photo_path'] = $request->file('photo_path')->store('prizes', 'public');
        }

        $prize->update($data);

        return response()->json([
            'message' => 'Prêmio atualizado com sucesso.',
            'prize' => $prize->fresh(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prize $prize): JsonResponse
    {
        if ($prize->photo_path) {
            Storage::disk('public')->delete($prize->photo_path);
        }
        $prize->delete();

        return response()->json(['message' => 'Prêmio deletado com sucesso.']);
    }
}
