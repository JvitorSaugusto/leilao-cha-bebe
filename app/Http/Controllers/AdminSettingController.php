<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGiftItemRequest;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\GiftItem;
use App\Models\Prize;
use App\Models\Setting;
use App\Models\User;
use App\Services\SettingService;
use DomainException;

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
        GiftItem::create($request->validated());

        return redirect()->route('admin.settings.index')->with('success', 'Item do chá adicionado com sucesso!');
    }

    public function destroyGiftItem(GiftItem $giftItem)
    {
        $giftItem->delete();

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
}