<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\GiftItem;
use App\Models\UserGift;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreUserGiftRequest;

class UserGiftController extends Controller
{
    public function index(): View
    {
        $gifitItems = GiftItem::all();

        $userGifts = auth()->user()->userGifts()->pluck('quantity', 'gift_item_id')->toArray();

        return view('gifts.index', compact('gifitItems', 'userGifts'));
    }

   // Registra os itens trazidos e soma ao saldo virtual.

   public function saveGifts(StoreUserGiftRequest $request)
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

    return redirect()->route('auction.index')->with('success', 'Itens de presente registrados com sucesso! Saldo virtual atualizado.');
   }
}
