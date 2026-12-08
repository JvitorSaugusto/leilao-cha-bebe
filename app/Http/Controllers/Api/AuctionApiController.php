<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\AuctionController;
use App\Http\Controllers\Controller;
use App\Http\Requests\PlaceBidRequest;

class AuctionApiController extends Controller
{
    public function status()
    {
        return app(AuctionController::class)->status();
    }

    public function placeBid(PlaceBidRequest $request)
    {
        return app(AuctionController::class)->placeBid($request);
    }
}