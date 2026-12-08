<?php

namespace App\Services;

use App\Models\Bid;
use App\Models\Prize;
use App\Models\Setting;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class SettingService
{
    public function startRound(Prize $prize): Prize
    {
        return DB::transaction(function () use ($prize) {
            $lockedPrize = Prize::where('id', $prize->id)->lockForUpdate()->first();

            if (!$lockedPrize) {
                throw new DomainException('Prêmio não encontrado.');
            }

            if ($lockedPrize->status === 'active') {
                throw new DomainException('Esta rodada já está em andamento.');
            }

            // Pausa qualquer outra rodada ativa antes de abrir a escolhida
            Prize::where('status', 'active')
                ->where('id', '!=', $lockedPrize->id)
                ->update(['status' => 'pending']);

            $lockedPrize->status = 'active';
            $lockedPrize->save();

            $duration = (int) Setting::getValue('timer_seconds', 60);
            Setting::setValue('round_ends_at', (string) (now()->timestamp + $duration));

            return $lockedPrize->fresh();
        });
    }

    public function finishRound(Prize $prize, ?User $user = null, ?Bid $bid = null): Prize
    {
        return DB::transaction(function () use ($prize, $user, $bid) {
            $lockedPrize = Prize::where('id', $prize->id)->lockForUpdate()->first();

            if (!$lockedPrize) {
                throw new DomainException('Prêmio não encontrado.');
            }

            if ($lockedPrize->status !== 'active') {
                throw new DomainException('Esta rodada ainda não foi iniciada ou já foi finalizada.');
            }

            $winningBid = $bid ?? $lockedPrize->bids()
                ->orderByDesc('amount')
                ->orderBy('id')
                ->first();

            if ($winningBid) {
                $winnerId = $user?->id ?? $winningBid->user_id;
                $lockedUser = User::where('id', $winnerId)->lockForUpdate()->first();

                if (!$lockedUser) {
                    throw new DomainException('Usuário vencedor não encontrado.');
                }

                $amountToDebit = (float) $winningBid->amount;

                if ((float) $lockedUser->balance < $amountToDebit) {
                    throw new DomainException('Valor do lance acima do saldo do usuário.');
                }

                $lockedUser->balance = max(0, (float) $lockedUser->balance - $amountToDebit);
                $lockedUser->save();

                $lockedPrize->winner_id = $lockedUser->id;
            }

            $lockedPrize->status = 'finished';
            $lockedPrize->save();
            Setting::setValue('round_ends_at', null);

            return $lockedPrize->fresh();
        });
    }
}