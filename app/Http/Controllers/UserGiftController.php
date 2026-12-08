<?php

namespace App\Http\Controllers;

use App\Models\Gift;
use Illuminate\Http\Request;
Use Illuminate\Support\Facades\DB;

class UserGiftController extends Controller
{
    /**
     * MOSTRA A TABELA DE ITENS DO CHÁ DEPOIS DO CADASTRO-LOGIN DO USER
     */

    public function showGiftsForm()
    {

        $gifts = Gift::query()
        ->orderBy('name')
        ->get();

        // ITENS JÁ REGISTRADOS PELO USER

        $registeredGifts = $user->gifts()
            ->withPivot(['quantity', 'unit_value', 'total_value', 'created_at'])
            ->latest('user_gifts.created_at')
            ->get();

        return view('gifts.form', [
            'user' => $user,
            'gifts' => $gifts,
            'registeredGifts' => $registeredGifts,
        ]);
    }

    public function saveGifts(Request $request)
    {

        $validatedData = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.gift_id' => ['required', 'integer', 'exists:gifts,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        // AGRUPA QUANTIDADE CASO O GIFT(ID) VENHA REPETIDO NO REQUEST

        $addedTotal = DB::transaction(function () use ($user, $validatedData) {
            $quantitiesByGiftId = [];
            foreach ($validated['items'] as $row) {
                $giftId = (int) $row['gift_id'];
                $qty = (int) $row['quantity'];
                $quantitiesByGiftId[$giftId] = ($quantitiesByGiftId[$giftId] ?? 0) + $qty;
            }

            $gifts = Gift::whereIn('id', array_keys($quantitiesByGiftId))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $totaltoAdd = 0;

            foreach ($quantitiesByGiftId as $giftId => $quantity) {
                $gift = $gifts->get($giftId);
                if (!$gift) {
                    continue;
                }

            $unitValue = (float) $gift->unit_value;
            $lineTotal = round($unitValue * $quantity, 2);
            $totaltoAdd += $lineTotal;

            // SALVA EM TABELA PIVO E REGISTRO DE PRESENTE DO USER

            $user->gifts()->attach($gift->id, [
                'quantity' => $quantity,
                'unit_value' => $unitValue,
                'total_value' => $lineTotal,
            ]);

        }

            $totaltoAdd = round($totaltoAdd, 2);

            // SOMA AUTOMATICA NA CARTEIRA DO USER 

            $user->increment('wallet_balance', $totaltoAdd);

            return $totaltoAdd;
    
    });

        return redirect()->route('gifts.form')->with('sucess',
            'Itens registrados com sucesso! R$ %s adicionados à sua carteira'
        );

        

    }
}
