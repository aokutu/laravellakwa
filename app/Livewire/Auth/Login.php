<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class Login extends Component
{
    public string $username = '';
    public string $password = '';
    public string $zoneId = '';
    public string $errorMessage = '';

    public function authenticate()
    {
        $this->errorMessage = '';

        $this->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'zoneId' => ['required', 'exists:zones,id'],
        ]);

        $user = User::where('username', $this->username)->first();

        if (! $user) {
            $this->errorMessage = 'Invalid username or password.';
            return;
        } else if (! Hash::check($this->password, $user->password)) {
            $this->errorMessage = 'Invalid username or password.';
            return;
        } else if ($user->status !== 'active') {
            $this->errorMessage = 'Account is not active.';
            return;
        }

        Auth::login($user);
        session()->regenerate();
        session(['selected_zone_id' => $this->zoneId]);

        return $this->redirect('/dashboard', navigate: false);
        
    }

    public function render()
    {
        $zones = DB::table('zones')->orderBy('number')->get();

        return view('livewire.auth.login', [
            'zones' => $zones,
        ]);
    }
}
