<x-app-layout>
    <x-slot name="header">
        <div class="page-header-inner">
            <h2 class="page-title text-center">
                Gestão de Pacientes
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="user-management-container">

                @if (session('success'))
                    <div class="alert alert-success mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="table-header flex items-center justify-between gap-3 flex-wrap">
                    <div class="flex-1 max-w-md w-full">
                        <div class="relative">
                            <input type="text" class="search-input w-full"
                                placeholder="Buscar por nome, CPF ou e-mail">
                            <span class="search-icon">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                        </div>
                    </div>

                    <div class="flex-shrink-0">
                        <a href="{{ route('pacientes.create') }}"
                            class="btn-primary inline-flex items-center gap-2 justify-center">
                            <i class="fa-solid fa-user-plus"></i>
                            <span>Cadastrar novo paciente</span>
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="user-table">
                        <thead>
                            <tr>
                                <th>Nome</th>
                                <th>CPF</th>
                                <th>Data de Nascimento</th>
                                <th>Telefone</th>
                                <th>E-mail</th>
                                <th>Convênio</th>
                                <th class="actions-col-header">Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($pacientes as $paciente)
                                <tr>
                                    <td>{{ $paciente->nome }}</td>
                                    <td>{{ $paciente->cpf_formatado ?? '—' }}</td>
                                    <td>{{ $paciente->nascimento ? $paciente->nascimento->format('d/m/Y') : '—' }}</td>
                                    <td>{{ $paciente->telefone_formatado ?? '—' }}</td>
                                    <td>{{ $paciente->email ?? '—' }}</td>
                                    <td>
                                        @if ($paciente->convenios->isNotEmpty())
                                            {{ $paciente->convenios->pluck('nome')->join(', ') }}
                                        @else
                                            Particular
                                        @endif
                                    </td>
                                    <td class="actions-col d-flex gap-3">
                                        <a href="{{ route('pacientes.edit', $paciente->id) }}" class="btn-icon btn-edit"
                                            title="Editar paciente">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <a href=""
                                            class="btn-icon btn-view" title="Ver Prontuário">
                                            <i class="fa-solid fa-file-medical"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-6 text-gray-500">
                                        Nenhum paciente cadastrado.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if (method_exists($pacientes, 'links'))
                    <div class="px-4 sm:px-6 py-3 border-t border-gray-100 bg-gray-50">
                        {{ $pacientes->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
