<?php

namespace App\Livewire;

use App\Services\OpenFinance\PluggyService;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.dashboard');
    }

    public function connectPluggy(PluggyService $pluggy)
    {
        $userId = auth()->user()?->id ?? 'guest-' . uniqid();

        $data = $pluggy->createConnectToken($userId);

        // Envia o token para o JS via evento de navegador
        $this->dispatch('open-pluggy', $data['accessToken']);
    }
}
