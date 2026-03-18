<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        abort_unless($user, 403, 'Usuário não autenticado.');

        if ($user->isDentista()) {
            return redirect()->route('dentista.dashboard');
        }

        if ($user->isRecepcao()) {
            return view('dashboard'); // depois  troca para a view da recepção
        }

        if ($user->isAdmin()) {
            return view('dashboard');
        }

        return view('dashboard');
    }
}
