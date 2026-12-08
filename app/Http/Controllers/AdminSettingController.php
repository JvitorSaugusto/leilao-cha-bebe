<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Prize;
use App\Models\Setting;
use App\Models\GiftItem;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Http\Request;
use App\Http\Requests\StoreGiftItemRequest;
use App\Http\Requests\UpdateSettingRequest;
use DomainException;
use App\Http\Controllers\Controller;

class AdminSettingController extends Controller
{
    public function __construct(
        private readonly SettingService $settingService
    ) {}

    // Funções que tratam especificamente Itens do chá (GiftItem).

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Busca dados iniciais para a tela de configurações e itens do chá
        $giftItems = GiftItem::all();

        return view('meus-itens.index', compact('giftItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('meus-itens.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGiftItemRequest $request)
    {
        GiftItem::create($request->validated());

        return redirect()
            ->route('meus-itens.index')
            ->with('success', 'Item cadastrado com sucesso.');
    }

    //Funções que tratam especificamente de Configurações (Apenas Admin).

    /**
     * Exibe a pagina de configurações.
     */
    public function showSettings()
    {
        $settings = Setting::all();

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function editSetting(Setting $setting)
    {
        return view('admin.settings.edit', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateSetting(UpdateSettingRequest $request, Setting $setting)
    {
        $setting->update($request->validated());

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Configuração atualizada com sucesso');
    }

    // Inicia a rodada.
    public function start(Prize $prize)
    {
        try {
            $this->settingService->startRound($prize);

            return back()->with('success', 'Rodada iniciada com sucesso.');
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }

    // Finaliza a rodada.
    public function finish(Request $request, Prize $prize)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'bid_id' => ['required', 'integer', 'exists:bids,id'],
        ]);

        $user = User::findOrFail($validated['user_id']);
        $bid = Bid::findOrFail($validated['bid_id']);
        try {
            $this->settingService->finishRound($prize, $user, $bid);

            return back()->with('success', 'Rodada finalizada com sucesso.');
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }
    }
}


    // Pra implementar no roteamento
    /**
     * Verifica se o usuário é Admin(User::when('is_admin') == true
     * if (Auth::user()?->isAdmin())
     * {
     *  //
     * }
     */
