<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlaceBidRequest;
use App\Models\Bid;
use App\Models\Prize;
use App\Services\AuctionTimerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AuctionApiController extends Controller
{
    public function __construct(protected AuctionTimerService $TimerService)
    {

    }

    public function status(): JsonResponse
    {
        $prize = Prize::with(['bids.user'])->where('status', 'active')
        ->with(['bids' => function ($query) {
            $query->orderBy('amount', 'desc')->with('user:id,name,avatar_seed');
        }])->first();

        if (! $prize) {
            return response()->json([
                'active' => false,
                'prize' => null,
                'highest_bid' => 0,
                'leader' => null,
                'remaining_seconds' => 0,
            ]);
        }

        $highestBid = $prize->bids->first();

        return response()->json([
            'active' => true,
            'prize' => $prize,
            'highest_bid' => $highestBid ? $highestBid->amount : $prize->initial_value,
            'leader' => $highestBid?->user,
            'remaining_seconds' => $this->TimerService->getAuctionState(),
        ]);
    }

    public function placeBid(PlaceBidRequest $request, Prize $prize): JsonResponse
    {
        $user = auth()->user();
        $amount = (float) $request->validated()['amount'];

        $prize = Prize::where('status', 'active')->first();

        if (! $prize) {
            return response()->json(['message' => 'Nenhum prêmio ativo no momento.'], 400);
        }

        if ($this->TimerService->getAuctionState() <=0) {
            return response()->json(['message' => 'O leilão já terminou.'], 400);
        }
    
    }
}
