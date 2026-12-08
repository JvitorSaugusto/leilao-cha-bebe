<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GiftItem;
use App\Models\UserGift;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreUserGiftRequest;

class UserGiftApiController extends Controller
{
    public function index(): JsonResponse
    {
        $giftItems = GiftItem::all();

        $userGifts = auth()->user()->userGifts()->pluck('quantity', 'gift_item_id')->toArray();

        return response()->json([
            'giftItems' => $giftItems,
            'userGifts' => $userGifts,
            'balance' => auth()->user()->balance,
        ]);
    }

    public function saveGifts(StoreUserGiftRequest $request): JsonResponse
    {
        $user = auth()->user();
        $giftsInput = $request->validated()['gifts'];
        $addedBalance = 0;

        DB::transaction(function () use ($user, $giftsInput, &$addedBalance) {
            foreach ($giftsInput as $giftItemId => $quantity) {
                $quantity = (int) $quantity;

                $giftItem = GiftItem::find($giftItemId);
                if (!$giftItem) {
                    continue; // Ignora itens de presente inválidos
                }

                $existingGift = UserGift::where('user_id', $user->id)->where('gift_item_id', $giftItem->id)->first();

                $previusQuantity = $existingGift ? $existingGift->quantity : 0;

                if ($quantity <= $previusQuantity) {
                    continue; // Ignora se a quantidade enviada for menor ou igual à quantidade existente
                }

                $difference = $quantity - $previusQuantity;

                UserGift::updateOrCreate(
                    ['user_id' => $user->id, 'gift_item_id' => $giftItem->id],
                    ['quantity' => $quantity]
                );

                $addedBalance += $difference * $giftItem->virtual_value;
            }
            if ($addedBalance > 0) {
                $user->increment('balance', $addedBalance);
            }
        });

        return response()->json(['message' => 'Presentes salvos com sucesso!', 'added_balance' => $addedBalance], 201);
    }
}
