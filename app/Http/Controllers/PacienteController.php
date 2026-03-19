<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePacienteRequest;
use App\Http\Requests\UpdatePacienteRequest;
use App\Services\PacienteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PacienteController extends Controller
{
    public function __construct(
        private readonly PacienteService $pacienteService
    ) {}

    public function index(): View
    {
        //  dd('entrou no index');
        $pacientes = $this->pacienteService->listarPaginado(10);

        return view('admin.usuarios.pacientes.index', compact('pacientes'));
    }

    public function create(): View
    {
        $dadosFormulario = $this->pacienteService->obterDadosFormulario();

        return view('admin.usuarios.pacientes.create', [
            'dentistas' => $dadosFormulario['dentistas'],
            'convenios' => $dadosFormulario['convenios'],
        ]);
    }

    public function store(StorePacienteRequest $request): RedirectResponse
    {
        $this->pacienteService->criar($request->validated());

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente cadastrado com sucesso.');
    }

    public function edit(int $id): View
    {
        $paciente = $this->pacienteService->obterPorId($id);

        if (! $paciente) {
            abort(404);
        }

        $dadosFormulario = $this->pacienteService->obterDadosFormulario();

        return view('admin.usuarios.pacientes.edit', [
            'paciente'  => $paciente,
            'dentistas' => $dadosFormulario['dentistas'],
            'convenios' => $dadosFormulario['convenios'],
        ]);
    }

    public function update(UpdatePacienteRequest $request, int $id): RedirectResponse
    {
        $this->pacienteService->atualizar($id, $request->validated());

        return redirect()
            ->route('pacientes.index')
            ->with('success', 'Paciente atualizado com sucesso.');
    }
}
