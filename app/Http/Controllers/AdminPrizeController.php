<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StorePrizeRequest;
use App\Http\Controllers\updatePrizeRequest;
use Illuminate\Support\Facades\Storage;
use App\Models\Prize;
use App\Models\User;


class AdminPrizeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prizes = Prize::with('winner')
        ->orderBy('display_order', 'asc')
        ->orderBy('id', 'asc')->get();

        return view('admin.prizes.index', compact('prizes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.prizes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePrizeRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo_path')) {
            $data['photo_path'] = $request->file('photo_path')->store('prizes', 'public');
        }

        Prize::create($data);

        return redirect()->route('admib.prizes.index')->with('sucess', 'Prêmio cadastrado com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Prize $prize)
    {
        return view('admin.prizes.edit', compact('prize'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePrizeRequest $request, Prize $prize)
    {
        $data = $request->validated();

        if ($request->hasFile('photo_path')) {
            if ($prize->photo_path) {
                Storage::disk('public')->delete($prize->photo_path);
            }

            $data['photo_path'] = $request->file('photo_path')->store('prizes', 'public');
        }

        $prize->update($data);

        return redirect()->route('admin.prizes.index')->with('sucess', 'Prêmio atualizado com sucesso!');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prize $prize)
    {
        if ($prize->photo_path && Storage::disk('public')->exists($prize->photo_path)) {
            Storage::disk('public')->delete($prize->photo_path);
        }

        $prize->delete();

        return redirect()->route('admin.prizes.index')->with('sucess', 'Prêmio excluido com sucesso!');
    }
}
