<?php

namespace App\Livewire\Api;

use App\Models\ApiKey;
use Illuminate\Support\Str;
use Livewire\Component;

class Dashboard extends Component
{
    public $user;

    public $keyName = '';

    public $rateLimit = 100;

    public function mount()
    {
        $this->user = auth()->user();
    }

    public function generateKey()
    {
        $this->validate([
            'keyName' => ['required', 'min:3', 'max:50'],
            'rateLimit' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        $randomToken = 'token-'.Str::random(40);

        ApiKey::create([
            'user_id' => $this->user->id,
            'name' => $this->keyName,
            'key' => $randomToken,
            'rate_limit' => $this->rateLimit,
        ]);

        $this->keyName = '';
        $this->rateLimit = 100;

        session()->flash('message', 'New API Key Generated Successfully!');
    }

    public function deleteKey($keyId)
    {
        ApiKey::where('id', $keyId)->where('user_id', $this->user->id)->delete();
    }

    public function render()
    {
        return view('livewire.api.dashboard', [
            'apiKeys' => $this->user->apiKeys()->latest()->get(),

            'recentLogs' => $this->user->apiLogs()
                ->with('apiKey')
                ->latest()
                ->take(10)
                ->get(),
        ]);
    }
}
