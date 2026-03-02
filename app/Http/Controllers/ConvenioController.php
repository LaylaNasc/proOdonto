<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Convenio\StoreConvenioRequest;
use App\Http\Requests\Auth\Convenio\UpdateConvenioRequest;
use App\Models\Convenio;
use App\Services\ConvenioService;
use Illuminate\Http\Request;

class ConvenioController extends Controller
{
    public function __construct(
        private readonly ConvenioService $service
    ) {}

    public function index(Request $request)
    {
        $q       = $request->string('q')->toString();
        $status  = $request->string('status')->toString();
        $perPage = (int) ($request->get('per_page', 15));

        $convenios = $this->service->listar($q ?: null, $status ?: null, $perPage);

        if ($request->wantsJson()) {
            return response()->json($convenios);
        }

        return view('admin.convenios.index', compact('convenios', 'q', 'status'));
    }

    public function create(Request $request)
    {
        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return view('admin.convenios.create');
    }

    public function store(StoreConvenioRequest $request)
    {
        $convenio = $this->service->criar($request->validated());

        if ($request->wantsJson()) {
            return response()->json(['data' => $convenio], 201);
        }

        return redirect()
            ->route('convenios.index')
            ->with('success', 'Convênio criado com sucesso!');
    }

    public function edit(Request $request, Convenio $convenio)
    {
        if ($request->wantsJson()) {
            return response()->json(['data' => $convenio]);
        }

        return view('admin.convenios.edit', compact('convenio'));
    }

    public function update(UpdateConvenioRequest $request, Convenio $convenio)
    {
        $convenio = $this->service->atualizar($convenio, $request->validated());

        if ($request->wantsJson()) {
            return response()->json(['data' => $convenio]);
        }

        return redirect()
            ->route('convenios.index')
            ->with('success', 'Convênio atualizado com sucesso!');
    }

    public function ativar(Request $request, Convenio $convenio)
    {
        $convenio = $this->service->ativar($convenio);

        if ($request->wantsJson()) {
            return response()->json(['data' => $convenio, 'message' => 'Convênio ativado.']);
        }

        return back()->with('success', 'Convênio ativado com sucesso!');
    }

    public function inativar(Request $request, Convenio $convenio)
    {
        $convenio = $this->service->inativar($convenio);

        if ($request->wantsJson()) {
            return response()->json(['data' => $convenio, 'message' => 'Convênio inativado.']);
        }

        return back()->with('success', 'Convênio inativado com sucesso!');
    }
}
