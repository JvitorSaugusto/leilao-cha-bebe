<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGiftItemRequest;
use App\Http\Requests\UpdateGiftItemRequest;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\GiftItem;
use App\Models\Prize;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserGift;
use App\Services\SettingService;
use DomainException;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function __construct(
        private readonly SettingService $settingService
    ) {}

    public function index()
    {
        $timerSeconds = (int) Setting::getValue('timer_seconds', 60);
        $roundEndsAt = (int) Setting::getValue('round_ends_at', 0);
        $prizes = Prize::with('winner')->orderBy('display_order')->orderBy('id')->get();
        $giftItems = GiftItem::orderBy('id')->get();
        $admins = User::where('is_admin', true)->get();

        return view('admin.settings.index', compact(
            'timerSeconds',
            'roundEndsAt',
            'prizes',
            'giftItems',
            'admins'
        ));
    }

    public function update(UpdateSettingRequest $request)
    {
        Setting::setValue('timer_seconds', (string) $request->validated('timer_seconds'));

        return redirect()->route('admin.settings.index')->with('success', 'Tempo padrão da rodada atualizado!');
    }

    public function storeGiftItem(StoreGiftItemRequest $request)
    {
        $item = GiftItem::create($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Item do chá adicionado com sucesso!',
                'item' => [
                    'id' => $item->id,
                    'name' => $item->name,
                    'virtual_value' => (float) $item->virtual_value,
                    'update_url' => route('admin.gift-items.update', $item->id),
                    'delete_url' => route('admin.gift-items.destroy', $item->id),
                ],
            ], 201);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Item do chá adicionado com sucesso!');
    }

    public function updateGiftItem(UpdateGiftItemRequest $request, GiftItem $giftItem)
    {
        $giftItem->update($request->validated());
        $this->recalcularSaldosPorItem($giftItem->id);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Item atualizado com sucesso!',
                'item' => [
                    'id' => $giftItem->id,
                    'name' => $giftItem->name,
                    'virtual_value' => (float) $giftItem->virtual_value,
                    'update_url' => route('admin.gift-items.update', $giftItem->id),
                    'delete_url' => route('admin.gift-items.destroy', $giftItem->id),
                ],
            ]);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Item atualizado com sucesso!');
    }

    public function destroyGiftItem(Request $request, GiftItem $giftItem)
    {
        $affectedUserIds = UserGift::where('gift_item_id', $giftItem->id)->pluck('user_id')->unique()->all();
        $id = $giftItem->id;
        $giftItem->delete();

        foreach ($affectedUserIds as $userId) {
            $this->recalcularSaldoUsuario((int) $userId);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Item removido da tabela!',
                'id' => $id,
            ]);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Item removido da tabela!');
    }

    public function startRound($prizeId)
    {
        $prize = Prize::findOrFail($prizeId);

        try {
            $this->settingService->startRound($prize);
            return redirect()->route('admin.settings.index')->with('success', "Rodada iniciada para: {$prize->name}!");
        } catch (DomainException $e) {
            return redirect()->route('admin.settings.index')->withErrors(['round' => $e->getMessage()]);
        }
    }

    public function finishRound($prizeId)
    {
        $prize = Prize::findOrFail($prizeId);

        try {
            $this->settingService->finishRound($prize);
            return redirect()->route('admin.settings.index')->with('success', "Rodada encerrada para: {$prize->name}!");
        } catch (DomainException $e) {
            return redirect()->route('admin.settings.index')->withErrors(['round' => $e->getMessage()]);
        }
    }

    private function recalcularSaldosPorItem(int $giftItemId): void
    {
        $userIds = UserGift::where('gift_item_id', $giftItemId)->pluck('user_id')->unique();
        foreach ($userIds as $userId) {
            $this->recalcularSaldoUsuario((int) $userId);
        }
    }

    private function recalcularSaldoUsuario(int $userId): void
    {
        $user = User::find($userId);
        if (!$user || $user->is_admin) {
            return;
        }

        $totalItens = UserGift::with('giftItem')
            ->where('user_id', $userId)
            ->get()
            ->sum(fn ($ug) => $ug->giftItem ? $ug->quantity * (float) $ug->giftItem->virtual_value : 0);

        $gastos = 0.0;
        $premiosVencidos = Prize::where('winner_id', $userId)->where('status', 'finished')->get();
        foreach ($premiosVencidos as $premio) {
            $lanceVencedor = $premio->bids()->where('user_id', $userId)->max('amount');
            $gastos += (float) ($lanceVencedor ?? $premio->initial_value);
        }

        $user->balance = max(0, $totalItens - $gastos);
        $user->save();
    }
}