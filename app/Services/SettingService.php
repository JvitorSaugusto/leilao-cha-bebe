<?php

namespace App\Services;

use App\Models\Prize;
use App\Models\Bid;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class SettingService
{
    // Busca a fila dos itens
    private function getNextPrize(): ?Prize
    {
        return Prize::where('status', 'Pendente')
            ->orderBy('display_order')
            ->lockForUpdate()
            ->first();
    }

    private function validateWinningBid(Prize $prize, User $user, Bid $bid): float
    {
        if ($bid->user_id == $user->id && $bid->prize_id == $prize->id) {

            $highestValue = 0.00;
            $currentValue = $prize->initial_value;
            $currentBid = $bid->amount;
            if ($currentValue < $currentBid) {
                    $currentValue = $currentBid;
                }

            if ($highestValue < $currentValue) {
                $highestValue = $currentValue;
            }

            return $highestValue;
        }

        throw new DomainException('Erro de Relacionamento');
    }

    // A rodada só pode iniciar se o prêmio for o proximo da ordem e se ainda ainda não tiver sido iniciada
    public function startRound(Prize $prize): ?Prize
    {
        try {

            DB::beginTransaction();

            $nextPrize = $this->getNextPrize();

            // Verifica se o prêmio é o proximo da ordem
            if (!$nextPrize || $nextPrize->id !== $prize->id) {
                throw new DomainException('Este prêmio não é o próximo da fila.');
            }

            // Verifica se a rodada já foi iniciada ou finalizada
            if ($nextPrize->status !== 'Pendente') {
                throw new DomainException('Esta rodada já foi iniciada ou finalizada.');
            }

            Prize::where('id', $prize->id)->update([
                'status' => 'Em andamento'
            ]);

            DB::commit();

            return $nextPrize->fresh();

        } catch (\Throwable $exception) {

            DB::rollback();

            throw $exception;
        }
    }

    public function finishRound(Prize $prize, User $user, Bid $bid): void
    {
        try {

            DB::beginTransaction();

            $lockedUser = User::where('id', $user->id)
                ->lockForUpdate()->first();
            $lockedPrize = Prize::where('id', $prize->id)
                ->lockForUpdate()->first();

            if (!$lockedUser || !$lockedPrize) {
                throw new DomainException('Usuário ou prêmio não encontrado.');
            }

            if ($lockedPrize->status !== 'Em andamento') {
                throw new DomainException('Esta rodada ainda não foi iniciada ou já foi finalizada.');
            }

            $highestValue = $this->validateWinningBid($lockedPrize, $lockedUser, $bid);

            if ($lockedUser->balance >= $highestValue) {
                    $userBalance = $lockedUser->balance - $highestValue;
            } else {
                throw new DomainException('Valor acima do saldo do usuário.');
            }

            $lockedUser->update([
                'balance' => $userBalance
            ]);

            $lockedPrize->update([
                'status' => 'Finalizada',
                'winner_id' => $lockedUser->id
            ]);

            DB::commit();

        } catch (\Throwable $exception) {

            DB::rollback();

            throw $exception;
        }

    }
}
