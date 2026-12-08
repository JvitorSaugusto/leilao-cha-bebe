<?php

namespace App\Services;

use App\Models\Prize;
use App\Models\Setting;

class AuctionTimerService
{
    public function __construct(
        private readonly SettingService $settingService
    ) {}

    public function getAuctionState(): array
    {
        $activePrize = Prize::with(['bids.user'])->where('status', 'active')->first();
        $endsAt = (int) Setting::getValue('round_ends_at', 0);
        $remaining = $endsAt > 0 ? max(0, $endsAt - now()->timestamp) : 0;

        if ($activePrize && $endsAt > 0 && $remaining === 0) {
            $this->settingService->finishRound($activePrize);
            $activePrize = null;
        }

        $user = auth()->user()?->fresh();
        $realBalance = (float) ($user?->balance ?? 0);

        $allPrizes = Prize::orderBy('display_order')->orderBy('id')->get()->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'status' => $p->status,
            'winner' => $p->winner?->name,
        ])->values();

        if ($activePrize) {
            $bids = $activePrize->bids->sortByDesc('amount')->values();
            $highest = $bids->first();

            $isLeading = $highest && $user && (int) $highest->user_id === (int) $user->id;
            $reservedBid = $isLeading ? (float) $highest->amount : 0.0;
            $availableBalance = max(0.0, $realBalance - $reservedBid);

            return [
                'status' => 'aberta',
                'is_running' => true,
                'remaining' => $remaining,
                'prize' => [
                    'id' => $activePrize->id,
                    'name' => $activePrize->name,
                    'photo_path' => $activePrize->photo_path ? asset('storage/' . $activePrize->photo_path) : null,
                    'initial_value' => (float) $activePrize->initial_value,
                ],
                'topBid' => $highest ? (float) $highest->amount : (float) $activePrize->initial_value,
                'topBidder' => $highest?->user?->name,
                'bids' => $bids->map(fn ($b) => [
                    'user' => $b->user?->name ?? 'Convidado',
                    'amount' => (float) $b->amount,
                ])->values(),
                'balance' => $realBalance,
                'reservedBid' => $reservedBid,
                'availableBalance' => $availableBalance,
                'isLeading' => $isLeading,
                'prizes' => $allPrizes,
            ];
        }

        $nextPrize = Prize::where('status', 'pending')->orderBy('display_order')->orderBy('id')->first();
        $lastFinished = Prize::where('status', 'finished')->orderByDesc('updated_at')->first();
        $displayPrize = $nextPrize ?? $lastFinished;
        $defaultSeconds = (int) Setting::getValue('timer_seconds', 60);

        return [
            'status' => (!$nextPrize && $lastFinished) ? 'encerrada' : 'aguardando',
            'is_running' => false,
            'remaining' => $defaultSeconds,
            'prize' => $displayPrize ? [
                'id' => $displayPrize->id,
                'name' => $displayPrize->name,
                'photo_path' => $displayPrize->photo_path ? asset('storage/' . $displayPrize->photo_path) : null,
                'initial_value' => (float) $displayPrize->initial_value,
            ] : null,
            'topBid' => $displayPrize ? (float) $displayPrize->initial_value : 0,
            'topBidder' => $lastFinished && !$nextPrize ? $lastFinished->winner?->name : null,
            'bids' => [],
            'balance' => $realBalance,
            'reservedBid' => 0.0,
            'availableBalance' => $realBalance,
            'isLeading' => false,
            'prizes' => $allPrizes,
        ];
    }
}