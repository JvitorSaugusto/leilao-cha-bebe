<?php

namespace App\Http\Controllers;

use App\Services\AuctionTimerService;

class AuctionController extends Controller
{
    public function __construct(
        private AuctionTimerService $timerService
    ) {}

    public function index()
    {
        $auctionState = $this->timerService->getAuctionState();
        return view('auction.index', $auctionState);
    }

    public function status()
    {
        return response()->json($this->timerService->getAuctionState());
    }
}