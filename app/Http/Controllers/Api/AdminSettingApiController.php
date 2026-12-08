<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\GiftItem;
use App\Models\Prize;
use App\Models\Setting;
use App\Services\SettingService;
use DomainException;

class AdminSettingApiController extends Controller
{
    public function __construct(
        private readonly SettingService $settingService
    ) {}

    public function index()
    {
        return response()->json([
            'timer_seconds' => (int) Setting::getValue('timer_seconds', 60),
            'round_ends_at' => Setting::getValue('round_ends_at'),
            'gift_items' => GiftItem::orderBy('id')->get(),
        ]);
    }

    public function update(UpdateSettingRequest $request)
    {
        Setting::setValue('timer_seconds', (string) $request->validated('timer_seconds'));
        return response()->json(['ok' => true]);
    }

    public function startRound($prizeId)
    {
        $prize = Prize::findOrFail($prizeId);
        try {
            $updated = $this->settingService->startRound($prize);
            return response()->json(['ok' => true, 'prize' => $updated]);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function finishRound($prizeId)
    {
        $prize = Prize::findOrFail($prizeId);
        try {
            $updated = $this->settingService->finishRound($prize);
            return response()->json(['ok' => true, 'prize' => $updated]);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}