<?php

namespace App\Services;

use App\Models\Prize;
use App\Models\Setting;
use Carbon\Carbon;

class AuctionTimerService
{
    public function startTimer(?int $customDuration = null): Carbon
    {
        $duration = $customDuration ?? (int) Setting::where('key', 'round_duration_seconds')->value('value') ?? 360;
        $endAt = Carbon::now()->addSeconds($duration);
        
        Setting::updateOrCreate(
            ['key' => 'auction_end_time'],
            ['value' => $endAt->toDateTimeString()]
        );
        
        return $endAt;
    }

    public function getAuctionState(): array
    {
        $activePrize = Prize::with(['bids.user'])->where('status', 'active')->first();

        $endsAtSetting = Setting::where('key', 'auction_end_time')->value('value');

        if (!$activePrize || !$endsAtSetting) {
            return [
                'is_running' => false,
                'prize' => null,
                'remaining_time' => null,
                'ends_at_iso' => null,
            ];
        }

        $endAt = Carbon::parse($endsAtSetting);
    $remainingTime = (int) Carbon::now()->diffInSeconds($endAt, false);

    return [
        'is_running' => $remainingTime > 0,
        'prize' => $activePrize,
        'remaining_time' => max(0, $remainingTime),
        'ends_at_iso' => $endAt->toIso8601String(),
    ];

    }

}
    