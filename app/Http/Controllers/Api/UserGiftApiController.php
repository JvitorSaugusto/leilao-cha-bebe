<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UserGiftController;
use App\Http\Requests\StoreUserGiftRequest;
use App\Models\GiftItem;
use App\Models\UserGift;

class UserGiftApiController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $items = GiftItem::orderBy('id')->get();
        $selected = UserGift::where('user_id', $user->id)->pluck('quantity', 'gift_item_id');

        return response()->json([
            'items' => $items,
            'selected' => $selected,
            'balance' => (float) $user->balance,
        ]);
    }

    public function store(StoreUserGiftRequest $request)
    {
        return app(UserGiftController::class)->saveGifts($request);
    }
}