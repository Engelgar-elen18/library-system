<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Librarian;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // ===== АВТОМАТИЧЕСКОЕ НАЧАЛО СМЕНЫ =====
        $librarian = Librarian::where('user_id', auth()->id())->first();
        if ($librarian) {
            $existingShift = Shift::where('librarian_id', $librarian->id)
                ->where('дата', Carbon::today())
                ->first();
            
            if (!$existingShift) {
                Shift::create([
                    'librarian_id' => $librarian->id,
                    'дата' => Carbon::today(),
                    'начало' => Carbon::now()->format('H:i:s'),
                    'конец' => null,
                    'обслужено_читателей' => 0,
                    'выдано_книг' => 0,
                    'принято_книг' => 0
                ]);
            }
        }
        // ===== КОНЕЦ АВТОМАТИЧЕСКОГО НАЧАЛА СМЕНЫ =====

        return redirect()->intended('/books');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
