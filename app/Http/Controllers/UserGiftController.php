<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserGiftRequest;
use App\Models\GiftItem;
use App\Models\Prize;
use App\Models\UserGift;

class UserGiftController extends Controller
{
    public function showGiftsForm()
    {
        $user = auth()->user();
        $giftItems = GiftItem::orderBy('id')->get();
        $userGifts = UserGift::where('user_id', $user->id)->pluck('quantity', 'gift_item_id');

        $gastos = $this->calcularGastos($user->id);

        $itens = $giftItems->map(function ($item) use ($userGifts) {
            return [
                'id' => $item->id,
                'icone' => $this->iconeDoItem($item->name),
                'nome' => $item->name,
                'preco' => (float) $item->virtual_value,
                'qtd' => (int) ($userGifts[$item->id] ?? 0),
            ];
        })->all();

        return view('itens', [
            'itens' => $itens,
            'gastos' => $gastos,
        ]);
    }

    public function saveGifts(StoreUserGiftRequest $request)
    {
        $user = auth()->user();
        $dados = $request->validated();

        foreach ($dados['itens'] as $item) {
            $qtd = (int) $item['qtd'];
            if ($qtd > 0) {
                UserGift::updateOrCreate(
                    ['user_id' => $user->id, 'gift_item_id' => $item['id']],
                    ['quantity' => $qtd]
                );
            } else {
                UserGift::where('user_id', $user->id)
                    ->where('gift_item_id', $item['id'])
                    ->delete();
            }
        }

        $totalItens = UserGift::with('giftItem')
            ->where('user_id', $user->id)
            ->get()
            ->sum(fn ($ug) => $ug->quantity * (float) $ug->giftItem->virtual_value);

        $gastos = $this->calcularGastos($user->id);
        $user->balance = max(0, $totalItens - $gastos);
        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'balance' => (float) $user->balance,
            ]);
        }

        return redirect()->route('leilao')->with('success', 'Itens salvos na sua carteira!');
    }

    private function calcularGastos(int $userId): float
    {
        $premiosVencidos = Prize::where('winner_id', $userId)
            ->where('status', 'finished')
            ->get();

        $total = 0;
        foreach ($premiosVencidos as $premio) {
            $lanceVencedor = $premio->bids()->where('user_id', $userId)->max('amount');
            $total += (float) ($lanceVencedor ?? $premio->initial_value);
        }

        return $total;
    }

    private function iconeDoItem(string $nome): string
    {
        $n = mb_strtolower($nome);
        if (str_contains($n, 'fralda')) return '🧷';
        if (str_contains($n, 'lenço') || str_contains($n, 'lenco')) return '🧻';
        if (str_contains($n, 'pomada')) return '🍼';
        if (str_contains($n, 'roupa') || str_contains($n, 'body')) return '👕';
        return '🎁';
    }
}