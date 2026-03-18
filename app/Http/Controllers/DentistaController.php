<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DentistaController extends Controller
{
    // public function index(Request $request): View
    // {
    //     $user = $request->user();

    //     abort_unless($user && $user->isDentista(), 403);
    //     return view('admin.usuarios.dentista.dashboard');
    // }

    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless($user && $user->isDentista(), 403, 'Acesso não autorizado.');

        return view('admin.usuarios.dentista.dashboard');
    }
}
