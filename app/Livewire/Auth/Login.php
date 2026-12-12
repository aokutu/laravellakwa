<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

//#[Layout('components.layouts.app')]
#[Layout('components.layouts.guest')]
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
            'zoneId' => ['required', 'integer', 'exists:zones,id'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($this->username).'|'.request()->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $this->errorMessage = "Too many login attempts. Try again in {$seconds} seconds.";
            return;
        }

        $user = User::where('username', $this->username)->first();

        if (! $user || ! Hash::check($this->password, (string) $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            $this->errorMessage = 'Invalid username or password.';
            return;
        }

        if ($user->status !== 'active') {
            $this->errorMessage = 'Account is not active.';
            return;
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user);
        session()->regenerate();
        session(['selected_zone_id' => (int) $this->zoneId]);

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