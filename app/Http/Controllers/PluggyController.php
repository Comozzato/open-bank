<?php

namespace App\Http\Controllers;

use App\Services\OpenFinance\PluggyService;
use Illuminate\Http\Request;

class PluggyController extends Controller
{
    public function __construct(
        protected PluggyService $pluggy
    ) {}

    public function index()
    {
        return view('pluggy.index');
    }

    public function token()
    {
        $userId = auth()->id() ?? 'guest-' . uniqid();

        try {
            $data = $this->pluggy->createConnectToken($userId);

            return response()->json([
                'token' => $data['accessToken'], // <- ESSENCIAL
            ]);
        } catch (\Throwable $e) {
            \Log::error('Erro ao gerar connect token Pluggy', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'Erro ao gerar connect token',
                'detail' => $e->getMessage(),
            ], 500);
        }
    }

    public function accounts($itemId)
    {
        return $this->pluggy->getAccounts($itemId);
    }
}
