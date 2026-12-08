<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrizeRequest;
use App\Http\Requests\UpdatePrizeRequest;
use App\Models\Prize;
use Illuminate\Support\Facades\Storage;

class AdminPrizeController extends Controller
{
    public function index()
    {
        $prizes = Prize::with('winner')
            ->orderBy('display_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.prizes.index', compact('prizes'));
    }

    public function create()
    {
        return view('admin.prizes.create');
    }

    public function store(StorePrizeRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo_path')) {
            $data['photo_path'] = $request->file('photo_path')->store('prizes', 'public');
        }

        Prize::create($data);

        return redirect()->route('admin.prizes.index')->with('success', 'Prêmio cadastrado com sucesso!');
    }

    public function edit(Prize $prize)
    {
        return view('admin.prizes.edit', compact('prize'));
    }

    public function update(UpdatePrizeRequest $request, Prize $prize)
    {
        $data = $request->validated();

        if ($request->hasFile('photo_path')) {
            if ($prize->photo_path && Storage::disk('public')->exists($prize->photo_path)) {
                Storage::disk('public')->delete($prize->photo_path);
            }
            $data['photo_path'] = $request->file('photo_path')->store('prizes', 'public');
        } else {
            unset($data['photo_path']);
        }

        $prize->update($data);

        return redirect()->route('admin.prizes.index')->with('success', 'Prêmio atualizado com sucesso!');
    }

    public function destroy(Prize $prize)
    {
        if ($prize->photo_path && Storage::disk('public')->exists($prize->photo_path)) {
            Storage::disk('public')->delete($prize->photo_path);
        }

        $prize->delete();

        return redirect()->route('admin.prizes.index')->with('success', 'Prêmio excluído com sucesso!');
    }
}