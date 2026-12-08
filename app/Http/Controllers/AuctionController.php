<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaceBidRequest;
use App\Models\Bid;
use App\Models\Prize;
use App\Models\Setting;
use App\Services\AuctionTimerService;
use App\Services\SettingService;

class AuctionController extends Controller
{
    public function __construct(
        private readonly AuctionTimerService $timerService,
        private readonly SettingService $settingService
    ) {}

    public function index()
    {
        $prizes = Prize::orderBy('display_order')->orderBy('id')->get();
        $activePrize = $prizes->firstWhere('status', 'active')
            ?? $prizes->firstWhere('status', 'pending')
            ?? $prizes->first();

        $premios = $prizes->map(function ($p) {
            return [
                'id' => $p->id,
                'icone' => '🎁',
                'nome' => $p->name,
                'status' => $p->status,
                'photo_path' => $p->photo_path,
                'initial_value' => (float) $p->initial_value,
            ];
        })->all();

        return view('leilao', [
            'premios' => $premios,
            'premioAtual' => $activePrize,
        ]);
    }

    public function status()
    {
        return response()->json($this->timerService->getAuctionState());
    }

    public function placeBid(PlaceBidRequest $request)
    {
        $prize = Prize::where('status', 'active')->first();
        if (!$prize) {
            return response()->json(['message' => 'Nenhuma rodada ativa no momento.'], 422);
        }

        $endsAt = (int) Setting::getValue('round_ends_at', 0);
        if ($endsAt > 0 && now()->timestamp >= $endsAt) {
            $this->settingService->finishRound($prize);
            return response()->json(['message' => 'O tempo desta rodada já encerrou.'], 422);
        }

        $amount = (float) $request->validated('amount');
        $user = auth()->user()->fresh();
        $highestBid = $prize->bids()->max('amount');

        if ($highestBid === null) {
            if ($amount < (float) $prize->initial_value) {
                return response()->json([
                    'message' => 'O primeiro lance deve ser de pelo menos ' . number_format((float) $prize->initial_value, 0, ',', '.') . ' Coins.',
                ], 422);
            }
        } elseif ($amount <= (float) $highestBid) {
            return response()->json([
                'message' => 'Seu lance precisa superar ' . number_format((float) $highestBid, 0, ',', '.') . ' Coins.',
            ], 422);
        }

        if ((float) $user->balance < $amount) {
            return response()->json(['message' => 'Saldo insuficiente na carteira.'], 422);
        }

        Bid::create([
            'prize_id' => $prize->id,
            'user_id' => $user->id,
            'amount' => $amount,
        ]);

        return $this->status();
    }
}