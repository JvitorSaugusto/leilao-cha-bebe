<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrizeRequest;
use App\Http\Requests\UpdatePrizeRequest;
use App\Models\Prize;
use Illuminate\Support\Facades\Storage;

class AdminPrizeApiController extends Controller
{
    public function index()
    {
        return response()->json(Prize::with('winner')->orderBy('display_order')->get());
    }

    public function show(Prize $prize)
    {
        return response()->json($prize->load('winner'));
    }

    public function store(StorePrizeRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('photo_path')) {
            $data['photo_path'] = $request->file('photo_path')->store('prizes', 'public');
        }
        $prize = Prize::create($data);

        return response()->json($prize, 201);
    }

    public function update(UpdatePrizeRequest $request, Prize $prize)
    {
        $data = $request->validated();
        if ($request->hasFile('photo_path')) {
            if ($prize->photo_path) {
                Storage::disk('public')->delete($prize->photo_path);
            }
            $data['photo_path'] = $request->file('photo_path')->store('prizes', 'public');
        } else {
            unset($data['photo_path']);
        }
        $prize->update($data);

        return response()->json($prize);
    }

    public function destroy(Prize $prize)
    {
        if ($prize->photo_path) {
            Storage::disk('public')->delete($prize->photo_path);
        }
        $prize->delete();

        return response()->json(['deleted' => true]);
    }
}