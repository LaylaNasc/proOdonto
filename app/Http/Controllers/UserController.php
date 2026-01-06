<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StoreUserRequest;
use App\Http\Requests\Auth\UpdateUserRequest;
use App\Services\UserService;
use App\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private readonly UserService $userService
    ) {
        // $this->middleware('auth');
        // se quiser, middleware customizado de admin aqui
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = $this->userService->listarPaginado(10);

        return view('admin.usuarios.admin.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::orderBy('nome')->get();

        return view('admin.usuarios.admin.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $this->userService->criar($request->validated());

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuário criado com sucesso.');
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
    public function edit(string $id)
    {
        $roles   = Role::orderBy('nome')->get();
        $usuario = $this->userService->obterPorId($id);

        if (! $usuario) {
            abort(404);
        }

        $isAdminEditado = $usuario->isAdmin();
        return view('admin.usuarios.admin.edit', compact('usuario', 'roles', 'isAdminEditado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, string $id)
    {
        $this->userService->atualizar($id, $request->validated());

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuário atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function ativar(string $id)
    {
        $this->userService->ativar($id);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuário ativado com sucesso.');
    }

    public function inativar(string $id)
    {
        $this->userService->inativar($id);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuário inativado com sucesso.');
    }
}
