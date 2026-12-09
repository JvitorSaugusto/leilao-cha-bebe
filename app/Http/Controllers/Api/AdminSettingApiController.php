<?php

namespace App\Http\Controllers\Api;

use App\Models\Bid;
use App\Models\Prize;
use App\Models\Setting;
use App\Models\GiftItem;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Http\Request;
use App\Http\Requests\StoreGiftItemRequest;
use App\Http\Requests\UpdateSettingRequest;
use DomainException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class AdminSettingApiController extends Controller
{
    public function __construct(
        private readonly SettingService $settingService
    ) {}

    // Funções que tratam especificamente Itens do chá (GiftItem).

    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        // Busca dados iniciais para a tela de configurações e itens do chá
        $giftItems = GiftItem::all();

        return response()->json($giftItems);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGiftItemRequest $request): JsonResponse
    {
        $gift = GiftItem::create($request->validated());

        return response()->json($gift, 201);
    }

    //Funções que tratam especificamente de Configurações (Apenas Admin).

    /**
     * Exibe a pagina de configurações.
     */
    public function showSettings(): JsonResponse
    {
        $settings = Setting::all();

        return response()->json($settings);
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateSetting(UpdateSettingRequest $request, Setting $setting): JsonResponse
    {
        $setting->update($request->validated());

        return response()->json($setting);
    }

    // Inicia a rodada.
    public function start(Prize $prize): JsonResponse
    {
        try {
            $updatedPrize = $this->settingService->startRound($prize);

            return response()->json([
                'message' => 'Rodada iniciada com sucesso.',
                'data' => $updatedPrize,
            ], 200);
        } catch (DomainException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    // Finaliza a rodada.
    public function finish(Request $request, Prize $prize): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'bid_id' => ['required', 'integer', 'exists:bids,id'],
        ]);

        $user = User::findOrFail($validated['user_id']);
        $bid = Bid::findOrFail($validated['bid_id']);
        try {
            $this->settingService->finishRound($prize, $user, $bid);

            return response()->json([
                'message' => 'Rodada finalizada com sucesso.',
                'data' => $prize->fresh(),
            ], 200);
        } catch (DomainException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }
}
